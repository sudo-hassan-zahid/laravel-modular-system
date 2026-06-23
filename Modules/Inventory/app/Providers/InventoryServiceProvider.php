<?php

namespace Modules\Inventory\Providers;

use Illuminate\Support\ServiceProvider;

class InventoryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Inventory', 'resources/views'), 'inventory');
        $this->mergeConfigFrom(module_path('Inventory', 'config/config.php'), 'inventory');
    }

    public function register(): void
    {
    }
}
