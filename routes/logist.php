<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Logist\DashboardController;
use App\Http\Controllers\Logist\MapController;

Route::middleware(['auth', 'logist.check'])->prefix('logist')->name('logist.')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('map', [MapController::class, 'index'])->name('map');
    Route::get('map/data', [MapController::class, 'data'])->name('map.data');
});
