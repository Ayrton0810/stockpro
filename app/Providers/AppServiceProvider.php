<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Compartir $lowStockCount únicamente con la vista de navegación cuando el usuario sea admin
        View::composer('layouts.navigation', function ($view) {
            if (Auth::check() && Auth::user()->role === 'admin') {
                $lowStockCount = Product::where('is_active', true)
                    ->whereColumn('current_stock', '<=', 'min_stock')
                    ->count();

                $view->with('lowStockCount', $lowStockCount);
            } else {
                $view->with('lowStockCount', 0);
            }
        });
    }
}