<?php

use Illuminate\Support\Facades\Route;

Route::get('/orders', fn () => ['module' => 'Orders', 'status' => 'ok']);
