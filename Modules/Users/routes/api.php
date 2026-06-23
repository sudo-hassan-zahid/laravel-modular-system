<?php

use Illuminate\Support\Facades\Route;

Route::get('/users', fn () => ['module' => 'Users', 'status' => 'ok']);
