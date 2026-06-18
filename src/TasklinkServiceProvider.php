<?php

namespace Tasklink;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Tasklink\Contracts\TaskProvider;
use Tasklink\Contracts\TokenStore;
use Tasklink\Providers\ClickUpProvider;
use Tasklink\Stores\EloquentTokenStore;

class TasklinkServiceProvider extends ServiceProvider
{
    /** @var array<string, class-string<TaskProvider>> */
    protected array $drivers = [
        'clickup' => ClickUpProvider::class,
    ];

    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/tasklink.php', 'tasklink');

        $this->app->singleton(TokenStore::class, EloquentTokenStore::class);

        $this->app->singleton(TaskProvider::class, function () {
            $name = config('tasklink.provider', 'clickup');

            return $this->app->make($this->drivers[$name] ?? $name);
        });

        $this->app->singleton(Tasklink::class, fn ($app) => new Tasklink(
            $app->make(TaskProvider::class),
            $app->make(TokenStore::class),
        ));
        $this->app->alias(Tasklink::class, 'tasklink');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if (config('tasklink.callback.enabled')) {
            Route::group([
                'prefix' => config('tasklink.callback.prefix', 'tasklink'),
                'middleware' => config('tasklink.callback.middleware', ['web']),
            ], fn () => $this->loadRoutesFrom(__DIR__.'/../routes/callbacks.php'));
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__.'/../config/tasklink.php' => config_path('tasklink.php')], 'tasklink-config');
            $this->publishes([__DIR__.'/../database/migrations' => database_path('migrations')], 'tasklink-migrations');
        }
    }
}
