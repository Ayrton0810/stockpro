<?php

namespace App\Providers;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // En producción o detrás de un proxy/túnel HTTPS (ej. Cloudflare),
        // todo el tráfico y los enlaces generados deben ir por HTTPS.
        if ($this->app->environment('production') || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        // Fuera de producción, fallar con un error claro si se intenta asignar
        // en masa un campo que no está en $fillable (antes se ignoraba en silencio).
        Model::preventSilentlyDiscardingAttributes(! $this->app->isProduction());

        // Compartir $lowStockCount únicamente con la vista de navegación cuando el usuario administra un negocio
        View::composer('layouts.navigation', function ($view) {
            if (Auth::check() && Auth::user()->isBusinessAdmin()) {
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