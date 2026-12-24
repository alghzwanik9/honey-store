<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
            $this->app['request']->server->set('HTTPS', 'on');
        }

        Model::shouldBeStrict(!app()->isProduction());

        View::composer([
            'components.layout',
            'home',
            'layouts.app',
            'layouts.guest',
            'checkout.index',
            'checkout.success',
            'privacy-policy',
        ], function ($view) {
            try {
                $honeyCategories = Cache::remember('nav_honey_categories', 300, function () {
                    return Category::where('slug', '!=', 'honey')->get();
                });

                $settings = Cache::remember('store_public_settings', 300, function () {
                    return Setting::whereIn('key', [
                        'announcement_active',
                        'announcement_text',
                    ])->pluck('value', 'key')->all();
                });

                $whatsappNumber = Order::storeWhatsappNumber();

                $view->with([
                    'honeyCategories' => $honeyCategories,
                    'announcementActive' => ($settings['announcement_active'] ?? '0') == '1',
                    'announcementText' => $settings['announcement_text'] ?? '',
                    'storeWhatsappNumber' => $whatsappNumber,
                    'storeWhatsappDisplay' => Order::formatDisplayPhone($whatsappNumber),
                ]);
            } catch (\Throwable) {
                $fallback = Order::storeWhatsappNumber();
                $view->with([
                    'honeyCategories' => collect(),
                    'announcementActive' => false,
                    'announcementText' => '',
                    'storeWhatsappNumber' => $fallback,
                    'storeWhatsappDisplay' => Order::formatDisplayPhone($fallback),
                ]);
            }
        });
    }
}
