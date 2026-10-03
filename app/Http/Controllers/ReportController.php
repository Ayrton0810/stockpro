<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\InventoryMovement;
use App\Exports\ProductsExport;
use App\Exports\InventoryMovementsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function exportProductsExcel()
    {
        return Excel::download(new ProductsExport, 'productos_stockpro_' . now()->format('Y_m_d') . '.xlsx');
    }

    public function exportProductsPdf()
    {
        $products = Product::with(['category', 'suppliers'])->get();
        $pdf = Pdf::loadView('reports.pdf.products', compact('products'));
        
        // Muestra el PDF directamente en el navegador
        return $pdf->stream('reporte_productos_' . now()->format('Y_m_d') . '.pdf');
    }

    public function exportMovementsExcel()
    {
        return Excel::download(new InventoryMovementsExport, 'movimientos_stockpro_' . now()->format('Y_m_d') . '.xlsx');
    }

    public function exportMovementsPdf()
    {
        $movements = InventoryMovement::with('product', 'user')->latest()->get();
        $pdf = Pdf::loadView('reports.pdf.movements', compact('movements'));
        
        // Muestra el PDF directamente en el navegador
        return $pdf->stream('reporte_movimientos_' . now()->format('Y_m_d') . '.pdf');
    }
}