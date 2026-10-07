<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    /**
     * Muestra el historial de ventas con filtros.
     */
    public function index(Request $request)
    {
        $query = Sale::with(['user', 'items'])->latest();

        // Filtro por número de factura
        if ($request->filled('invoice')) {
            $query->where('invoice_number', 'like', '%' . trim($request->invoice) . '%');
        }

        // Filtro por método de pago
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filtro por cajero / usuario
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filtro por fecha específica (Enlace desde "Ventas de Hoy" en Dashboard)
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filtro por rango de fechas
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->paginate(15)->withQueryString();
        $cashiers = User::orderBy('name')->get();

        return view('sales.index', compact('sales', 'cashiers'));
    }

    /**
     * Muestra el detalle de una venta específica.
     */
    public function show($id)
    {
        $sale = Sale::with(['user', 'items.product'])->findOrFail($id);
        return view('sales.show', compact('sale'));
    }
}