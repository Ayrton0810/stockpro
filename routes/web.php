<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryMovementController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;

// 1. RUTA PÚBLICA (Landing Page Comercial)
Route::get('/', [LandingController::class, 'index'])->name('landing');


// 2. RUTAS PROTEGIDAS (Requieren inicio de sesión)
Route::middleware(['auth', 'verified'])->group(function () {

    // Onboarding / Setup Wizard de Bienvenida
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    // Descarga de comprobante de pago en PDF
    Route::get('/subscription/receipt/{paymentReport}', [SubscriptionController::class, 'downloadReceipt'])->name('subscription.receipt');
    
    // Rutas de Suscripción y Renovación (Clientes / Suscriptores)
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

    // Rutas para Administradores
    // Gestión de Suscripciones y Pagos (SuperAdmin)
    Route::get('/admin/payments', [SubscriptionController::class, 'adminIndex'])->name('admin.payments.index');
    Route::post('/admin/payments/{paymentReport}/approve', [SubscriptionController::class, 'approve'])->name('admin.payments.approve');
    Route::post('/admin/payments/{paymentReport}/reject', [SubscriptionController::class, 'reject'])->name('admin.payments.reject');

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

require __DIR__.'/auth.php';