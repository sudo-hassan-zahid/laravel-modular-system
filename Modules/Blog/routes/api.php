<?php

use Illuminate\Support\Facades\Route;

Route::get('/blog', fn () => ['module' => 'Blog', 'status' => 'ok']);
