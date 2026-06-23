<?php

namespace Modules\Billing\Providers;

use Illuminate\Support\ServiceProvider;

class BillingServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Billing', 'resources/views'), 'billing');
        $this->mergeConfigFrom(module_path('Billing', 'config/config.php'), 'billing');
    }

    public function register(): void
    {
    }
}
