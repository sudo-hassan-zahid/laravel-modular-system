<?php

namespace Modules\Blog\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Blog\Services\PublishesPosts;
use Modules\Notifications\Contracts\Notifier;
use Modules\Users\Contracts\UserDirectory;

class BlogServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(module_path('Blog', 'resources/views'), 'blog');
        $this->mergeConfigFrom(module_path('Blog', 'config/config.php'), 'blog');
    }

    public function register(): void
    {
        $this->app->bind(PublishesPosts::class, function ($app) {
            return new PublishesPosts(
                $app->make(UserDirectory::class),
                $app->make(Notifier::class),
            );
        });
    }
}
