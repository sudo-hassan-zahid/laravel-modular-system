<?php

use Illuminate\Support\Facades\Route;
use Modules\Billing\Http\Controllers\BillingController;

Route::name('billing.')->group(function () {
    Route::get('/billing', BillingController::class)->name('index');
});
