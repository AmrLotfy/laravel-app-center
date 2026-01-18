<?php

namespace AmrLotfy\AppCenter;

use Illuminate\Support\ServiceProvider;

class AppCenterServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/app-center.php',
            'app-center'
        );

        $this->app->singleton('app-center', function ($app) {
            return new AppCenterManager($app);
        });

        $this->app->alias('app-center', AppCenterManager::class);
    }

    /**
     * Bootstrap the application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/app-center.php' => config_path('app-center.php'),
            ], 'app-center-config');
        }
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return ['app-center', AppCenterManager::class];
    }
}
