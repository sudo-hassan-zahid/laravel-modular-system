<?php

namespace Modules\Orders\Providers;

use Illuminate\Support\ServiceProvider;

class OrdersServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Orders', 'resources/views'), 'orders');
        $this->mergeConfigFrom(module_path('Orders', 'config/config.php'), 'orders');
    }

    public function register(): void
    {
    }
}
