<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'gis',
    'as' => 'gis.',
    'middleware' => ['auth:api'],
], function () {
    // Gis
    Route::get('/warehouses', [App\Http\Controllers\Api\V1\Gis\GisController::class, 'warehouses'])->name('warehouses');
    // Show Detail
    Route::get('/warehouses/{warehouse}', [App\Http\Controllers\Api\V1\Gis\GisController::class, 'show'])->name('warehouses.show');
});
