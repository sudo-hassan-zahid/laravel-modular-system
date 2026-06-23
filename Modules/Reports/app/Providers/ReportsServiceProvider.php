<?php

namespace Modules\Reports\Providers;

use Illuminate\Support\ServiceProvider;

class ReportsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Reports', 'resources/views'), 'reports');
        $this->mergeConfigFrom(module_path('Reports', 'config/config.php'), 'reports');
    }

    public function register(): void
    {
    }
}
