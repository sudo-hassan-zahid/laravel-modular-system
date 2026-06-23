<?php

use Illuminate\Support\Facades\Route;
use Modules\Reports\Http\Controllers\ReportsController;

Route::name('reports.')->group(function () {
    Route::get('/reports', ReportsController::class)->name('index');
});
