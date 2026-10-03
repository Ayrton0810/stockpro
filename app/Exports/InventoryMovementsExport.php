<?php

namespace App\Exports;

use App\Models\InventoryMovement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoryMovementsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return InventoryMovement::with('product', 'user')->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Fecha / Hora',
            'Producto',
            'SKU',
            'Tipo de Movimiento',
            'Cantidad',
            'Stock Anterior',
            'Stock Nuevo',
            'Referencia',
            'Usuario',
        ];
    }

    public function map($movement): array
    {
        return [
            $movement->id,
            $movement->created_at->format('d/m/Y H:i'),
            $movement->product ? $movement->product->name : 'N/A',
            $movement->product ? $movement->product->sku : 'N/A',
            strtoupper($movement->type),
            $movement->quantity,
            $movement->previous_stock,
            $movement->new_stock,
            $movement->reference ?? '-',
            $movement->user ? $movement->user->name : 'N/A',
        ];
    }
}