<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubscriptionController;
// 1. RUTA PÚBLICA (Landing Page Comercial) - Fuera de auth para que cualquiera la vea
Route::get('/', [LandingController::class, 'index'])->name('landing');

// 2. RUTAS PROTEGIDAS (Requieren inicio de sesión)
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/subscription/renew', [SubscriptionController::class, 'renew'])->name('subscription.renew');
    Route::post('/subscription/report', [SubscriptionController::class, 'report'])->name('subscription.report');

    // Rutas del Perfil (requeridas por Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Configuración del Negocio
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Rutas para Módulo POS (Accesible por Cajeros y Administradores)
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
    Route::get('/pos/receipt/{id}', [PosController::class, 'receipt'])->name('pos.receipt');

    // Descarga del Manual de Usuario en PDF
    Route::get('/manual-usuario-pdf', function () {
        $pdf = Pdf::loadView('reports.user-manual');
        return $pdf->download('Manual_de_Usuario_StockPro.pdf');
    })->name('manual.pdf');

    // Rutas protegidas solo para Administradores
    Route::middleware(['role:admin'])->group(function () {

        // Dashboard dinámico
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Historial de Ventas
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/{id}', [SaleController::class, 'show'])->name('sales.show');

        // Recursos de administración
        Route::resource('categories', CategoryController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('products', ProductController::class);
        Route::resource('users', UserController::class);

        // Movimientos de Inventario
        Route::get('/inventory', [InventoryMovementController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/create', [InventoryMovementController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [InventoryMovementController::class, 'store'])->name('inventory.store');

        // Reportes y Exportación
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/products/excel', [ReportController::class, 'exportProductsExcel'])->name('reports.products.excel');
        Route::get('/reports/products/pdf', [ReportController::class, 'exportProductsPdf'])->name('reports.products.pdf');
        Route::get('/reports/movements/excel', [ReportController::class, 'exportMovementsExcel'])->name('reports.movements.excel');
        Route::get('/reports/movements/pdf', [ReportController::class, 'exportMovementsPdf'])->name('reports.movements.pdf');
    });

});

require __DIR__.'/auth.php';