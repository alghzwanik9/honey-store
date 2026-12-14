<?php

namespace App\Providers;

use App\Services\CatalogService;
use App\Services\StoreSettingsService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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

        RateLimiter::for('chat', function (Request $request) {
            return Limit::perMinute(10)
                ->by($request->ip())
                ->response(function () {
                    return response()->json([
                        'reply' => 'عذراً، أرسلت رسائل كثيرة في وقت قصير. يرجى الانتظار دقيقة ثم المحاولة.',
                    ], 429);
                });
        });

        RateLimiter::for('checkout', function (Request $request) {
            return Limit::perMinute(5)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('cart', function (Request $request) {
            return Limit::perMinute(30)->by($request->user()?->id ?: $request->ip());
        });

        View::composer(['components.layout', 'layouts.navigation', 'privacy-policy'], function ($view) {
            $view->with('honeyCategories', app(CatalogService::class)->getNavigationCategories());
            $view->with('storeSettings', app(StoreSettingsService::class));
        });
    }
}
