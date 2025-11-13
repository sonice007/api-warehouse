<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'dashboard',
    'as' => 'dashboard.',
    'middleware' => ['auth:api'],
], function () {
    // Dashboard
    Route::get('/header', [App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'header'])->name('header');
    Route::get('/monthly-purchase-order', [App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'monthlyPurchaseOrder'])->name('monthly_purchase_order');
    Route::get('/monthly-sales-order', [App\Http\Controllers\Api\V1\Dashboard\DashboardController::class, 'monthlySalesOrder'])->name('monthly_sales_order');
});
