<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
            $this->app['request']->server->set('HTTPS', 'on');
        }

        \Illuminate\Database\Eloquent\Model::shouldBeStrict(!app()->isProduction());

        \Illuminate\Support\Facades\View::composer(['components.layout', 'layouts.navigation', 'privacy-policy'], function ($view) {
            $view->with('honeyCategories', app(\App\Services\CatalogService::class)->getNavigationCategories());
            $view->with('storeSettings', app(\App\Services\StoreSettingsService::class));
        });
    }
}
