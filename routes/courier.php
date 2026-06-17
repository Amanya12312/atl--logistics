<?php

use App\Http\Controllers\Courier\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'courier.check'])->group(function () {
    Route::prefix('courier')->name('courier.')->group(function () {
        Route::get('dashboard', [OrderController::class, 'dashboard'])->name('dashboard');
        
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('exchange', [OrderController::class, 'exchange'])->name('exchange');
            Route::post('take/{order}', [OrderController::class, 'take'])->name('take');
            Route::get('my', [OrderController::class, 'myOrders'])->name('my');
            Route::put('{order}/status', [OrderController::class, 'updateStatus'])->name('updateStatus');
        });
    });
});
