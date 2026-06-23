<?php

namespace Modules\Users\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Users\Contracts\UserDirectory;
use Modules\Users\Services\InMemoryUserDirectory;

class UsersServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Users', 'resources/views'), 'users');
        $this->mergeConfigFrom(module_path('Users', 'config/config.php'), 'users');
    }

    public function register(): void
    {
        $this->app->singleton(UserDirectory::class, InMemoryUserDirectory::class);
    }
}
