<?php

namespace App\Providers;

use App\Services\CatalogService;
use App\Services\StoreSettingsService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
            URL::forceScheme('https');
            $this->app['request']->server->set('HTTPS', 'on');
        }

        Model::shouldBeStrict(! app()->isProduction());

        View::composer(['components.layout', 'layouts.navigation', 'privacy-policy'], function ($view) {
            $view->with('honeyCategories', app(CatalogService::class)->getNavigationCategories());
            $view->with('storeSettings', app(StoreSettingsService::class));
        });
    }
}
