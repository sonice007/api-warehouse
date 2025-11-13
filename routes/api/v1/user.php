<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'user',
    'as' => 'user.',
    'middleware' => ['auth:api'],
], function () {
    // User
    Route::get('/', [App\Http\Controllers\Api\V1\User\UserController::class, 'index'])->name('index');
    Route::get('/{model}', [App\Http\Controllers\Api\V1\User\UserController::class, 'show'])->name('show');
    Route::post('/', [App\Http\Controllers\Api\V1\User\UserController::class, 'store'])->name('store');
    Route::put('/{model}', [App\Http\Controllers\Api\V1\User\UserController::class, 'update'])->name('update');
    Route::put('/{model}/password', [App\Http\Controllers\Api\V1\User\UserController::class, 'updatePassword'])->name('update.password');
    Route::put('/{model}/verified-email', [App\Http\Controllers\Api\V1\User\UserController::class, 'verifiedEmail'])->name('verified.email');
    Route::delete('/{model}', [App\Http\Controllers\Api\V1\User\UserController::class, 'destroy'])->name('destroy');
});
