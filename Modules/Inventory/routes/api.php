<?php

use Illuminate\Support\Facades\Route;

Route::get('/inventory', fn () => ['module' => 'Inventory', 'status' => 'ok']);
