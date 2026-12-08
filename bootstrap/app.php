<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // 1. الوثوق في البروكسي (حل مشكلة HTTPS وعلامة الاستفهام ?)
        $middleware->trustProxies(at: '*', headers: \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO |
            \Illuminate\Http\Request::HEADER_X_FORWARDED_AWS_ELB
        );

        // 2. توجيه الزوار غير المسجلين لصفحة الدخول
$middleware->redirectGuestsTo(function (\Illuminate\Http\Request $request) {
    // إذا كان الرابط المطلوب يبدأ بـ admin يوجهه لدخول الإدارة، غير كذا يوجهه لصفحة العملاء
    return $request->is('admin*') ? '/admin/login' : '/login';
});
        $middleware->alias([
            'admin.redirect' => \App\Http\Middleware\AdminRedirect::class,
        ]);

        $middleware->prependToPriorityList(
            \Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests::class,
            \App\Http\Middleware\AdminRedirect::class,
        );
    })
    ->booted(function (): void {
        if (config('store.online_payments_enabled')) {
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::except([
                'checkout/webhook',
                'checkout/callback',
                'tamara/notification',
            ]);
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();