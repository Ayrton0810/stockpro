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

/*
|--------------------------------------------------------------------------
| Roles (ver App\Models\User)
|--------------------------------------------------------------------------
|  superadmin : dueño de la plataforma SaaS (aprueba pagos).
|  owner      : dueño / administrador de un negocio.
|  cashier    : cajero, solo accede al POS.
*/

// 1. RUTA PÚBLICA (Landing Page Comercial)
Route::get('/', [LandingController::class, 'index'])->name('landing');


// 2. RUTAS PROTEGIDAS (Requieren autenticación)
Route::middleware(['auth', 'verified'])->group(function () {

    // Perfil (todos los usuarios autenticados)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Manual de usuario en PDF (todos los usuarios autenticados)
    Route::get('/manual-usuario-pdf', function () {
        $pdf = Pdf::loadView('reports.user-manual');
        return $pdf->download('Manual_de_Usuario_StockPro.pdf');
    })->name('manual.pdf');

    // Onboarding / Setup Wizard (solo el dueño del negocio)
    Route::middleware(['role:owner,superadmin'])->group(function () {
        Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.index');
        Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');
    });

    // Renovación y reporte de pago: accesibles aun con la suscripción vencida,
    // pero solo para el dueño del negocio (el cajero no paga).
    Route::middleware(['role:owner,superadmin'])->group(function () {
        Route::get('/subscription/renew', [SubscriptionController::class, 'renew'])->name('subscription.renew');
        Route::post('/subscription/report', [SubscriptionController::class, 'report'])
            ->middleware('throttle:10,1')
            ->name('subscription.report');
        Route::get('/subscription/receipt/{paymentReport}', [SubscriptionController::class, 'downloadReceipt'])->name('subscription.receipt');
    });

    // Gestión de pagos de suscripción (EXCLUSIVO superadmin)
    Route::middleware(['role:superadmin'])->group(function () {
        Route::get('/admin/payments', [SubscriptionController::class, 'adminIndex'])->name('admin.payments.index');
        Route::post('/admin/payments/{paymentReport}/approve', [SubscriptionController::class, 'approve'])->name('admin.payments.approve');
        Route::post('/admin/payments/{paymentReport}/reject', [SubscriptionController::class, 'reject'])->name('admin.payments.reject');
    });


    // 3. RUTAS OPERATIVAS DEL NEGOCIO (protegidas por estado de suscripción)
    Route::middleware(['subscription'])->group(function () {

        // POS: cajeros, dueños y superadmin
        Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
        Route::post('/pos', [PosController::class, 'store'])->name('pos.store');
        Route::get('/pos/receipt/{id}', [PosController::class, 'receipt'])->name('pos.receipt');

        // Administración del negocio: solo dueño y superadmin
        Route::middleware(['role:owner,superadmin'])->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            // Configuración del negocio
            Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
            Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
            Route::post('/settings/sync-rate', [SettingController::class, 'syncExchangeRate'])->name('settings.sync-rate');

            // Historial de ventas
            Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
            Route::get('/sales/{id}', [SaleController::class, 'show'])->name('sales.show');

            // Recursos de administración
            Route::resource('categories', CategoryController::class);
            Route::resource('suppliers', SupplierController::class);
            Route::resource('products', ProductController::class);
            Route::resource('users', UserController::class);

            // Movimientos de inventario
            Route::get('/inventory', [InventoryMovementController::class, 'index'])->name('inventory.index');
            Route::get('/inventory/create', [InventoryMovementController::class, 'create'])->name('inventory.create');
            Route::post('/inventory', [InventoryMovementController::class, 'store'])->name('inventory.store');

            // Reportes y exportación
            Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/products/excel', [ReportController::class, 'exportProductsExcel'])->name('reports.products.excel');
            Route::get('/reports/products/pdf', [ReportController::class, 'exportProductsPdf'])->name('reports.products.pdf');
            Route::get('/reports/movements/excel', [ReportController::class, 'exportMovementsExcel'])->name('reports.movements.excel');
            Route::get('/reports/movements/pdf', [ReportController::class, 'exportMovementsPdf'])->name('reports.movements.pdf');
        });
    });

});

require __DIR__.'/auth.php';