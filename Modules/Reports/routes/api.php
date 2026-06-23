<?php

use Illuminate\Support\Facades\Route;

Route::get('/reports', fn () => ['module' => 'Reports', 'status' => 'ok']);
