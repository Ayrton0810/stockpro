<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::with(['category', 'suppliers'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'SKU',
            'Nombre',
            'Categoría',
            'Proveedores',
            'Precio Costo ($)',
            'Precio Venta ($)',
            'Stock Actual',
            'Stock Mínimo',
        ];
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->sku,
            $product->name,
            $product->category ? $product->category->name : 'N/A',
            // Une los nombres de los proveedores asociados separados por coma
            $product->suppliers->pluck('name')->implode(', ') ?: 'N/A',
            $product->cost_price,
            $product->sale_price,
            $product->current_stock,
            $product->min_stock,
        ];
    }
}