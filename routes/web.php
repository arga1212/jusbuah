<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Role-based routing
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        return redirect()->route($role . '.dashboard');
    })->name('dashboard');

    // === ADMIN GUDANG ===
    Route::middleware('role:admin_gudang')->prefix('admin')->name('admin_gudang.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\AdminWarehouseController::class, 'index'])->name('dashboard');

        // Shipments
        Route::get('/shipments', [\App\Http\Controllers\AdminWarehouseController::class, 'shipments'])->name('shipments.index');
        Route::get('/shipments/create', [\App\Http\Controllers\AdminWarehouseController::class, 'createShipment'])->name('shipments.create');
        Route::post('/shipments', [\App\Http\Controllers\AdminWarehouseController::class, 'storeShipment'])->name('shipments.store');
        Route::patch('/shipments/{shipment}/complete', [\App\Http\Controllers\AdminWarehouseController::class, 'completeShipment'])->name('shipments.complete');

        // Fruits CRUD
        Route::get('/fruits', [\App\Http\Controllers\AdminWarehouseController::class, 'fruits'])->name('fruits.index');
        Route::post('/fruits', [\App\Http\Controllers\AdminWarehouseController::class, 'storeFruit'])->name('fruits.store');
        Route::put('/fruits/{fruit}', [\App\Http\Controllers\AdminWarehouseController::class, 'updateFruit'])->name('fruits.update');
        Route::delete('/fruits/{fruit}', [\App\Http\Controllers\AdminWarehouseController::class, 'destroyFruit'])->name('fruits.destroy');

        // Tenants CRUD
        Route::get('/tenants', [\App\Http\Controllers\AdminWarehouseController::class, 'tenants'])->name('tenants.index');
        Route::post('/tenants', [\App\Http\Controllers\AdminWarehouseController::class, 'storeTenant'])->name('tenants.store');
        Route::put('/tenants/{tenant}', [\App\Http\Controllers\AdminWarehouseController::class, 'updateTenant'])->name('tenants.update');
        Route::delete('/tenants/{tenant}', [\App\Http\Controllers\AdminWarehouseController::class, 'destroyTenant'])->name('tenants.destroy');

        // Menus CRUD
        Route::get('/menus', [\App\Http\Controllers\AdminWarehouseController::class, 'menus'])->name('menus.index');
        Route::post('/menus', [\App\Http\Controllers\AdminWarehouseController::class, 'storeMenu'])->name('menus.store');
        Route::put('/menus/{menu}', [\App\Http\Controllers\AdminWarehouseController::class, 'updateMenu'])->name('menus.update');
        Route::delete('/menus/{menu}', [\App\Http\Controllers\AdminWarehouseController::class, 'destroyMenu'])->name('menus.destroy');

        // Warehouse Stock
        Route::get('/warehouse-stock', [\App\Http\Controllers\AdminWarehouseController::class, 'warehouseStock'])->name('warehouse-stock.index');
        Route::post('/warehouse-stock', [\App\Http\Controllers\AdminWarehouseController::class, 'updateWarehouseStock'])->name('warehouse-stock.update');

        // Stock Requests
        Route::get('/stock-requests', [\App\Http\Controllers\AdminWarehouseController::class, 'stockRequests'])->name('stock-requests.index');
        Route::patch('/stock-requests/{stockRequest}', [\App\Http\Controllers\AdminWarehouseController::class, 'updateStockRequest'])->name('stock-requests.update');
    });

    // === KURIR ===
    Route::middleware('role:kurir')->prefix('kurir')->name('kurir.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\CourierController::class, 'index'])->name('dashboard');
        Route::get('/shipments/{shipment}/upload', [\App\Http\Controllers\CourierController::class, 'uploadPhoto'])->name('shipments.upload');
        Route::post('/shipments/{shipment}/upload', [\App\Http\Controllers\CourierController::class, 'storePhoto'])->name('shipments.storePhoto');
    });

    // === TENANT ===
    Route::middleware('role:tenant')->prefix('tenant')->name('tenant.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\TenantController::class, 'index'])->name('dashboard');
        Route::post('/shipments/{shipment}/approve', [\App\Http\Controllers\TenantController::class, 'approveShipment'])->name('shipments.approve');
        Route::post('/shipments/{shipment}/reject', [\App\Http\Controllers\TenantController::class, 'rejectShipment'])->name('shipments.reject');

        Route::get('/noon-report', [\App\Http\Controllers\TenantController::class, 'createNoonReport'])->name('noon.create');
        Route::post('/noon-report', [\App\Http\Controllers\TenantController::class, 'storeNoonReport'])->name('noon.store');

        Route::get('/closing', [\App\Http\Controllers\TenantController::class, 'createClosing'])->name('closing.create');
        Route::post('/closing', [\App\Http\Controllers\TenantController::class, 'storeClosing'])->name('closing.store');
        Route::get('/closing/{closing}/alasan', [\App\Http\Controllers\TenantController::class, 'closingAlasan'])->name('closing.alasan');
        Route::post('/closing/{closing}/alasan', [\App\Http\Controllers\TenantController::class, 'storeClosingAlasan'])->name('closing.alasan.store');

        Route::get('/request-stok', [\App\Http\Controllers\TenantController::class, 'createStockRequest'])->name('request.create');
        Route::post('/request-stok', [\App\Http\Controllers\TenantController::class, 'storeStockRequest'])->name('request.store');
    });

    // === OWNER ===
    Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\OwnerController::class, 'index'])->name('dashboard');
    });
});

require __DIR__.'/auth.php';
