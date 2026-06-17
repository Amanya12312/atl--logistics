<?php

use App\Http\Controllers\Storekeeper\DashboardController;
use App\Http\Controllers\Storekeeper\StockController;
use App\Http\Controllers\Storekeeper\OrdersController;
use App\Http\Controllers\Storekeeper\SupplyController;
use App\Http\Controllers\Storekeeper\ShippingController;
use App\Http\Controllers\Storekeeper\InventoryController;
use Illuminate\Support\Facades\Route;

Route::prefix('storekeeper')->middleware(['auth', 'storekeeper.check'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('storekeeper.dashboard.index');

    Route::get('/stock', [StockController::class, 'index'])->name('storekeeper.stock.index');

    Route::get('/orders', [OrdersController::class, 'index'])->name('storekeeper.orders.index');
    Route::get('/orders/{id}', [OrdersController::class, 'show'])->name('storekeeper.orders.show');
    Route::put('/orders/{id}/start', [App\Http\Controllers\Storekeeper\OrdersController::class, 'startPicking'])->name('storekeeper.orders.start');
    Route::put('/orders/{id}/complete', [OrdersController::class, 'complete'])->name('storekeeper.orders.complete');
    Route::post('/orders/{id}/issue', [OrdersController::class, 'reportIssue'])->name('storekeeper.orders.issue');

    Route::get('/supplies', [SupplyController::class, 'index'])->name('storekeeper.supplies.index');
    Route::get('/supplies/{supply}', [SupplyController::class, 'show'])->name('storekeeper.supplies.show');
    Route::patch('/supplies/{supply}/receive', [SupplyController::class, 'receive'])->name('storekeeper.supplies.receive');

    Route::get('/shipping', [ShippingController::class, 'index'])->name('storekeeper.shipping.index');
    Route::put('/shipping/{id}/reset', [ShippingController::class, 'resetCourier'])->name('storekeeper.shipping.reset');

    Route::get('/inventory', [InventoryController::class, 'index'])->name('storekeeper.inventory.index');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('storekeeper.inventory.store');
    Route::get('/inventory/{inventory}', [InventoryController::class, 'show'])->name('storekeeper.inventory.show');
    Route::put('/inventory/{inventory}/update', [InventoryController::class, 'update'])->name('storekeeper.inventory.update');
    Route::put('/inventory/{inventory}/complete', [InventoryController::class, 'complete'])->name('storekeeper.inventory.complete');
    Route::delete('/inventory/{inventory}', [InventoryController::class, 'destroy'])->name('storekeeper.inventory.destroy');

});
