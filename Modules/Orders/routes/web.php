<?php

use Illuminate\Support\Facades\Route;
use Modules\Orders\Http\Controllers\OrdersController;

Route::name('orders.')->group(function () {
    Route::get('/orders', OrdersController::class)->name('index');
});
