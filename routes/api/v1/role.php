<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'role',
    'as' => 'role.',
    'middleware' => ['auth:api'],
], function () {
    // Role
    Route::get('/', [App\Http\Controllers\Api\V1\Role\RoleController::class, 'index'])->name('index');
    Route::get('/{model}', [App\Http\Controllers\Api\V1\Role\RoleController::class, 'show'])->name('show');
    Route::post('/', [App\Http\Controllers\Api\V1\Role\RoleController::class, 'store'])->name('store');
    Route::put('/{model}', [App\Http\Controllers\Api\V1\Role\RoleController::class, 'update'])->name('update');
    Route::delete('/{model}', [App\Http\Controllers\Api\V1\Role\RoleController::class, 'destroy'])->name('destroy');
});
