<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'inventory',
    'as' => 'inventory.',
    'middleware' => ['auth:api'],
], function () {
    // Inventory Routes
    Route::get('/inventories', [App\Http\Controllers\Api\V1\Inventory\InventoryController::class, 'index'])->name('inventories.index');
    Route::get('/inventories/{model}', [App\Http\Controllers\Api\V1\Inventory\InventoryController::class, 'show'])->name('inventories.show');
    Route::post('/inventories', [App\Http\Controllers\Api\V1\Inventory\InventoryController::class, 'store'])->name('inventories.store');
    Route::put('/inventories/{model}', [App\Http\Controllers\Api\V1\Inventory\InventoryController::class, 'update'])->name('inventories.update');
    Route::delete('/inventories/{model}', [App\Http\Controllers\Api\V1\Inventory\InventoryController::class, 'destroy'])->name('inventories.destroy');

    // Purchase Order Routes
    Route::get('/purchase-orders', [App\Http\Controllers\Api\V1\Inventory\PurchaseOrderController::class, 'index'])->name('purchase_orders.index');
    Route::get('/purchase-orders/{model}', [App\Http\Controllers\Api\V1\Inventory\PurchaseOrderController::class, 'show'])->name('purchase_orders.show');
    Route::post('/purchase-orders', [App\Http\Controllers\Api\V1\Inventory\PurchaseOrderController::class, 'store'])->name('purchase_orders.store');
    Route::put('/purchase-orders/{model}', [App\Http\Controllers\Api\V1\Inventory\PurchaseOrderController::class, 'update'])->name('purchase_orders.update');
    Route::delete('/purchase-orders/{model}', [App\Http\Controllers\Api\V1\Inventory\PurchaseOrderController::class, 'destroy'])->name('purchase_orders.destroy');

    // Sales Order Routes
    Route::get('/sales-orders', [App\Http\Controllers\Api\V1\Inventory\SalesOrderController::class, 'index'])->name('sales_orders.index');
    Route::get('/sales-orders/{model}', [App\Http\Controllers\Api\V1\Inventory\SalesOrderController::class, 'show'])->name('sales_orders.show');
    Route::post('/sales-orders', [App\Http\Controllers\Api\V1\Inventory\SalesOrderController::class, 'store'])->name('sales_orders.store');
    Route::put('/sales-orders/{model}', [App\Http\Controllers\Api\V1\Inventory\SalesOrderController::class, 'update'])->name('sales_orders.update');
    Route::delete('/sales-orders/{model}', [App\Http\Controllers\Api\V1\Inventory\SalesOrderController::class, 'destroy'])->name('sales_orders.destroy');

    // Stock Opname Routes
    Route::get('/stock-opnames', [App\Http\Controllers\Api\V1\Inventory\StockOpnameController::class, 'index'])->name('stock_opnames.index');
    Route::get('/stock-opnames/{model}', [App\Http\Controllers\Api\V1\Inventory\StockOpnameController::class, 'show'])->name('stock_opnames.show');
    Route::post('/stock-opnames', [App\Http\Controllers\Api\V1\Inventory\StockOpnameController::class, 'store'])->name('stock_opnames.store');
    Route::put('/stock-opnames/{model}', [App\Http\Controllers\Api\V1\Inventory\StockOpnameController::class, 'update'])->name('stock_opnames.update');
    Route::delete('/stock-opnames/{model}', [App\Http\Controllers\Api\V1\Inventory\StockOpnameController::class, 'destroy'])->name('stock_opnames.destroy');

    // Inventory Stock Routes
    Route::get('/inventory-stocks', [App\Http\Controllers\Api\V1\Inventory\InventoryStockController::class, 'index'])->name('inventory_stocks.index');
    Route::get('/inventory-stocks/{model}', [App\Http\Controllers\Api\V1\Inventory\InventoryStockController::class, 'show'])->name('inventory_stocks.show');
});
