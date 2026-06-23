<?php

namespace Modules\Notifications\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Notifications\Contracts\Notifier;
use Modules\Notifications\Services\LogNotifier;

class NotificationsServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Notifications', 'resources/views'), 'notifications');
        $this->mergeConfigFrom(module_path('Notifications', 'config/config.php'), 'notifications');
    }

    public function register(): void
    {
        $this->app->bind(Notifier::class, LogNotifier::class);
    }
}
