<?php

namespace Modules\Notifications\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected string $moduleName = 'Notifications';

    public function boot(): void
    {
        parent::boot();
    }

    public function map(): void
    {
        Route::middleware('web')->group(module_path($this->moduleName, '/routes/web.php'));

        Route::prefix('api')
            ->middleware('api')
            ->name('api.')
            ->group(module_path($this->moduleName, '/routes/api.php'));
    }
}
