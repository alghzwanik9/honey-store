<?php

namespace App\Providers;

use App\Mail\Transports\BrevoTransport;
use App\Models\User;
use App\Services\CatalogService;
use App\Services\StoreSettingsService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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

        Password::defaults(function () {
            return Password::min(10)->mixedCase()->numbers();
        });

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

        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('password-reset', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        Event::listen(Failed::class, function (Failed $event): void {
            Log::warning('Authentication failed', [
                'guard' => $event->guard,
                'email' => $event->credentials['email'] ?? null,
                'ip' => request()->ip(),
            ]);
        });

        Event::listen(Lockout::class, function (Lockout $event): void {
            Log::warning('Authentication lockout triggered', [
                'email' => $event->request->input('email'),
                'ip' => $event->request->ip(),
            ]);
        });

        Event::listen(Login::class, function (Login $event): void {
            if ($event->user instanceof User && $event->user->is_admin) {
                Log::info('Admin login succeeded', [
                    'user_id' => $event->user->id,
                    'email' => $event->user->email,
                    'ip' => request()->ip(),
                ]);
            }
        });

        Mail::extend('brevo', function (array $config = []) {
            return new BrevoTransport(
                apiKey: (string) ($config['key'] ?? config('services.brevo.key', '')),
                endpoint: (string) ($config['endpoint'] ?? config('services.brevo.endpoint', 'https://api.brevo.com/v3/smtp/email')),
            );
        });

        View::composer(['components.layout', 'layouts.navigation', 'privacy-policy'], function ($view) {
            $view->with('honeyCategories', app(CatalogService::class)->getNavigationCategories());
            $view->with('storeSettings', app(StoreSettingsService::class));
        });
    }
}
