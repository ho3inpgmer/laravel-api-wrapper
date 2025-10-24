<?php

namespace Ho3inpgmer\ApiWrapper;

use Illuminate\Support\ServiceProvider;

class ApiWrapperServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/api-wrapper.php', 'api-wrapper'
        );
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/api-wrapper.php' => config_path('api-wrapper.php'),
            ], 'api-wrapper-config');
        }
    }
}
