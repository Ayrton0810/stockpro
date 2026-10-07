<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Tarjetas de Métricas (KPIs)
        $totalProducts = Product::where('is_active', true)->count();
        
        // Valor total del inventario en precio de costo y venta
        $inventoryCostValue = Product::where('is_active', true)
            ->selectRaw('SUM(cost_price * current_stock) as total')
            ->value('total') ?? 0;

        $inventorySaleValue = Product::where('is_active', true)
            ->selectRaw('SUM(sale_price * current_stock) as total')
            ->value('total') ?? 0;

        // Ventas acumuladas de hoy
        $todaySalesTotal = Sale::whereDate('created_at', Carbon::today())->sum('total') ?? 0;
        $todaySalesCount = Sale::whereDate('created_at', Carbon::today())->count();

        // 2. Alerta de Productos con Stock Crítico (<= min_stock)
        $lowStockQuery = Product::with('category')
            ->where('is_active', true)
            ->whereColumn('current_stock', '<=', 'min_stock');

        // Clonamos la consulta para no interferir entre el conteo total y el take(5)
        $totalLowStock = (clone $lowStockQuery)->count();

        $lowStockProducts = (clone $lowStockQuery)
            ->orderBy('current_stock', 'asc')
            ->take(5)
            ->get();

        // 3. Datos para Gráfico: Ventas de los últimos 7 días
        $salesLast7Days = Sale::select(
                DB::raw('DATE(created_at) as sales_date'),
                DB::raw('SUM(total) as total')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('sales_date', 'asc')
            ->get()
            ->pluck('total', 'sales_date');

        // Mapear los últimos 7 días asegurando días con 0 ventas
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $dateObj = Carbon::now()->subDays($i);
            $dateKey = $dateObj->format('Y-m-d');
            
            $chartLabels[] = $dateObj->format('d/m');
            $chartData[] = (float) $salesLast7Days->get($dateKey, 0);
        }

        // 4. Datos para Gráfico: Distribución de productos por Categoría
        $categoryDistribution = Category::withCount(['products' => function ($query) {
            $query->where('is_active', true);
        }])->get();

        $catLabels = $categoryDistribution->pluck('name');
        $catData = $categoryDistribution->pluck('products_count');

        return view('dashboard', compact(
            'totalProducts',
            'inventoryCostValue',
            'inventorySaleValue',
            'todaySalesTotal',
            'todaySalesCount',
            'totalLowStock',
            'lowStockProducts',
            'chartLabels',
            'chartData',
            'catLabels',
            'catData'
        ));
    }
}