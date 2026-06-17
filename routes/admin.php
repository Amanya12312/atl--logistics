<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CityZoneController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\CourierController;
use App\Http\Controllers\Admin\WarehouseController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\WarehouseStockController;
use App\Http\Controllers\Admin\SupplyOrderController;
use App\Http\Controllers\Admin\DeliveryController;
use App\Http\Controllers\Admin\DeliveryTrackingController;
use App\Http\Controllers\Admin\StorekeeperController;
use App\Http\Controllers\Admin\LogistController;
use App\Http\Controllers\Admin\InventoryIssueController;
use App\Http\Controllers\Admin\InventoryController;


use App\Models\City;
use App\Models\Region;
use App\Models\Warehouse;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index'); 


Route::resource('products', ProductController::class);
Route::resource('categories', CategoryController::class);
Route::resource('city-zones', CityZoneController::class)->parameters(['city-zones' => 'zone']);
Route::resource('cities', CityController::class);
Route::resource('regions', RegionController::class);
Route::resource('users', UserController::class);
Route::resource('orders', OrderController::class);
Route::resource('couriers', CourierController::class);
Route::resource('warehouses', WarehouseController::class);
Route::resource('suppliers', SupplierController::class);
Route::resource('warehouse-stocks', WarehouseStockController::class);
Route::resource('supply-orders', SupplyOrderController::class);
Route::resource('deliveries', DeliveryController::class);
Route::resource('storekeepers', StorekeeperController::class);
Route::resource('logists', LogistController::class);
Route::resource('warehouse-stocks', WarehouseStockController::class);
Route::resource('supply-orders', SupplyOrderController::class);
Route::resource('delivery-trackings', DeliveryTrackingController::class)->parameters(['delivery-trackings' => 'tracking']);
Route::resource('inventory', InventoryController::class);



// Проблемы с запасами
Route::post('inventory-issues', [InventoryIssueController::class, 'store']);
Route::get('inventory-issues', [InventoryIssueController::class, 'index'])->name('inventory-issues.index');
Route::get('inventory-issues/{issue}', [InventoryIssueController::class, 'show'])->name('inventory-issues.show');
Route::patch('inventory-issues/{issue}', [InventoryIssueController::class, 'update'])->name('inventory-issues.update');
Route::delete('inventory-issues/{issue}/items/{item}', [InventoryIssueController::class, 'removeItem'])->name('inventory-issues.remove-item');
Route::patch('inventory-issues/{issue}/resolve', [InventoryIssueController::class, 'resolve'])->name('inventory-issues.resolve');
Route::patch('inventory-issues/{issue}/items/{item}', [InventoryIssueController::class, 'updateItemQuantity'])->name('inventory-issues.update-item-quantity');

// Полная отмена инцидента (например, если юзер передумал или товара вообще не будет)
Route::patch('inventory-issues/{issue}/cancel', [InventoryIssueController::class, 'cancel'])->name('inventory-issues.cancel');
Route::delete('inventory-issues/{issue}', [InventoryIssueController::class, 'destroy'])->name('inventory-issues.destroy');



// Для динамической фильтрации городов и зон
Route::get('api/cities-by-region/{region}', fn(Region $region) =>
    $region->cities()->orderBy('name')->get(['id', 'name'])
)->name('api.cities-by-region');

Route::get('api/zones-by-city/{city}', fn(City $city) =>
    $city->zones()->orderBy('name')->get(['id', 'name'])
)->name('api.zones-by-city');

Route::get('api/warehouses-by-region/{region}', fn(Region $region) =>
    $region->warehouses()->orderBy('name')->get(['id', 'name'])
)->name('api.warehouses-by-region');
});