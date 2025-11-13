<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'master',
    'as' => 'master.',
    'middleware' => ['auth:api'],
], function () {
    // Warehouse Routes
    Route::get('/warehouses', [App\Http\Controllers\Api\V1\Master\WarehouseController::class, 'index'])->name('warehouses.index');
    Route::get('/warehouses/{model}', [App\Http\Controllers\Api\V1\Master\WarehouseController::class, 'show'])->name('warehouses.show');
    Route::post('/warehouses', [App\Http\Controllers\Api\V1\Master\WarehouseController::class, 'store'])->name('warehouses.store');
    Route::put('/warehouses/{model}', [App\Http\Controllers\Api\V1\Master\WarehouseController::class, 'update'])->name('warehouses.update');
    Route::delete('/warehouses/{model}', [App\Http\Controllers\Api\V1\Master\WarehouseController::class, 'destroy'])->name('warehouses.destroy');

    // Warehouse Storage Routes
    Route::get('/warehouse-storages', [App\Http\Controllers\Api\V1\Master\WarehouseStorageController::class, 'index'])->name('warehouse-storages.index');
    Route::get('/warehouse-storages/{model}', [App\Http\Controllers\Api\V1\Master\WarehouseStorageController::class, 'show'])->name('warehouse-storages.show');
    Route::post('/warehouse-storages', [App\Http\Controllers\Api\V1\Master\WarehouseStorageController::class, 'store'])->name('warehouse-storages.store');
    Route::put('/warehouse-storages/{model}', [App\Http\Controllers\Api\V1\Master\WarehouseStorageController::class, 'update'])->name('warehouse-storages.update');
    Route::delete('/warehouse-storages/{model}', [App\Http\Controllers\Api\V1\Master\WarehouseStorageController::class, 'destroy'])->name('warehouse-storages.destroy');

    // Product Category Routes
    Route::get('/product-categories', [App\Http\Controllers\Api\V1\Master\ProductCategoryController::class, 'index'])->name('product-categories.index');
    Route::get('/product-categories/{model}', [App\Http\Controllers\Api\V1\Master\ProductCategoryController::class, 'show'])->name('product-categories.show');
    Route::post('/product-categories', [App\Http\Controllers\Api\V1\Master\ProductCategoryController::class, 'store'])->name('product-categories.store');
    Route::put('/product-categories/{model}', [App\Http\Controllers\Api\V1\Master\ProductCategoryController::class, 'update'])->name('product-categories.update');
    Route::delete('/product-categories/{model}', [App\Http\Controllers\Api\V1\Master\ProductCategoryController::class, 'destroy'])->name('product-categories.destroy');

    // Product Routes
    Route::get('/products', [App\Http\Controllers\Api\V1\Master\ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{model}', [App\Http\Controllers\Api\V1\Master\ProductController::class, 'show'])->name('products.show');
    Route::post('/products', [App\Http\Controllers\Api\V1\Master\ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{model}', [App\Http\Controllers\Api\V1\Master\ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{model}', [App\Http\Controllers\Api\V1\Master\ProductController::class, 'destroy'])->name('products.destroy');

    // Clasification Routes
    Route::get('/clasifications', [App\Http\Controllers\Api\V1\Master\ClasificationController::class, 'index'])->name('clasifications.index');
    Route::get('/clasifications/{model}', [App\Http\Controllers\Api\V1\Master\ClasificationController::class, 'show'])->name('clasifications.show');
    Route::post('/clasifications', [App\Http\Controllers\Api\V1\Master\ClasificationController::class, 'store'])->name('clasifications.store');
    Route::put('/clasifications/{model}', [App\Http\Controllers\Api\V1\Master\ClasificationController::class, 'update'])->name('clasifications.update');
    Route::delete('/clasifications/{model}', [App\Http\Controllers\Api\V1\Master\ClasificationController::class, 'destroy'])->name('clasifications.destroy');
});
