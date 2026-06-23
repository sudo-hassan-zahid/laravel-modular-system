<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\UsersController;

Route::name('users.')->group(function () {
    Route::get('/users', UsersController::class)->name('index');
});
