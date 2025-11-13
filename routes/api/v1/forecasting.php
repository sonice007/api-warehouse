<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'forecasting',
    'as' => 'forecasting.',
    'middleware' => ['auth:api'],
], function () {
    // Forecasting
    Route::get('/', [App\Http\Controllers\Api\V1\Forecasting\ForecastingController::class, 'index'])->name('index');
});
