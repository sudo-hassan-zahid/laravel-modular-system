<?php

use Illuminate\Support\Facades\Route;

Route::get('/billing', fn () => ['module' => 'Billing', 'status' => 'ok']);
