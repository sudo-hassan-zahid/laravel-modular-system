<?php

use Illuminate\Support\Facades\Route;

Route::get('/notifications', fn () => ['module' => 'Notifications', 'status' => 'ok']);
