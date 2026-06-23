<?php

use Illuminate\Support\Facades\Route;
use Modules\Notifications\Http\Controllers\NotificationsController;

Route::name('notifications.')->group(function () {
    Route::get('/notifications', NotificationsController::class)->name('index');
});
