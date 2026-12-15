<?php

use App\Http\Middleware\AdminRedirect;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Contracts\Auth\Middleware\AuthenticatesRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // 1. الوثوق في البروكسي (حل مشكلة HTTPS وعلامة الاستفهام ?)
        $middleware->trustProxies(at: '*', headers: Request::HEADER_X_FORWARDED_FOR |
            Request::HEADER_X_FORWARDED_HOST |
            Request::HEADER_X_FORWARDED_PORT |
            Request::HEADER_X_FORWARDED_PROTO |
            Request::HEADER_X_FORWARDED_AWS_ELB
        );

        // 2. توجيه الزوار غير المسجلين لصفحة الدخول
        $middleware->redirectGuestsTo(function (Request $request) {
            // إذا كان الرابط المطلوب يبدأ بـ admin يوجهه لدخول الإدارة، غير كذا يوجهه لصفحة العملاء
            return $request->is('admin*') ? '/admin/login' : '/login';
        });
        $middleware->alias([
            'admin.redirect' => AdminRedirect::class,
        ]);

        $middleware->appendToGroup('web', SecurityHeaders::class);

        $middleware->prependToPriorityList(
            AuthenticatesRequests::class,
            AdminRedirect::class,
        );
    })
    ->booted(function (): void {
        if (config('store.online_payments_enabled')) {
            ValidateCsrfToken::except([
                'checkout/webhook',
                'checkout/callback',
                'tamara/notification',
            ]);
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
