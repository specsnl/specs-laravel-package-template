<?php

declare(strict_types=1);

namespace [[ .Namespace ]];

use Illuminate\Support\ServiceProvider;

class [[ .ClassName ]]ServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/[[ .ConfigName ]].php', '[[ .ConfigName ]]');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__ . '/../config/[[ .ConfigName ]].php' => $this->app->configPath('[[ .ConfigName ]].php'),
        ], '[[ .ShortName ]]-config');
    }
}
