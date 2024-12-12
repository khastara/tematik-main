<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Foundation\Application;
use App\Contracts\Setting as SettingContract;

class SettingsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(\App\Models\Setting::class, function (Application $app) {
            $settings = new \App\Models\Setting();
            $settings->useCacheKeyPrefix('settings.');
            $settings->setCache(true);
            $settings->cacheDefaultValue(false);
            $settings->enableCache();
            return $settings;
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->app->bind(SettingContract::class, \App\Models\Setting::class);
    }
}
