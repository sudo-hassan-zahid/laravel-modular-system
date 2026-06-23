<?php

use Illuminate\Support\Facades\Route;
use Modules\Blog\Http\Controllers\BlogController;

Route::name('blog.')->group(function () {
    Route::get('/blog', BlogController::class)->name('index');
});
