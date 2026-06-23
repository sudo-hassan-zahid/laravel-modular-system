<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\Http\Controllers\InventoryController;

Route::name('inventory.')->group(function () {
    Route::get('/inventory', InventoryController::class)->name('index');
});
