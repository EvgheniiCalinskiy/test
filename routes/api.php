<?php

use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1', 'middleware' => 'api'], function () {

    Route::prefix('orders')->group(function () {
        Route::post('/', [OrderController::class, 'store']);
        Route::get('/', [OrderController::class, 'list']);
        Route::get('/{order:order_number}', [OrderController::class, 'detailed']);
        Route::patch('/{order:order_number}', [OrderController::class, 'update']);
    });

});
