<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1', 'as' => 'api.v1.'], function () {
    // Welcome Route
    Route::get('/', function () {
        return response()->json([
            'message' => 'V1 API',
        ]);
    })->name('welcome');

    // Authentication Routes
    require 'v1/auth.php';

    // Master Data Routes
    require 'v1/master.php';

    // Inventory Routes
    require 'v1/inventory.php';

    // Role Routes
    require 'v1/role.php';

    // User Routes
    require 'v1/user.php';

    // Dashboard Routes
    require 'v1/dashboard.php';

    // Forecasting Routes
    require 'v1/forecasting.php';

    // GIS Routes
    require 'v1/gis.php';
});
