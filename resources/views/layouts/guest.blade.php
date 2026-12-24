<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="google-site-verification" content="u6I9tBc82GeY02xZ-Bd_KYRrB7-fH1XfOp4P7YYcig4" />

        <title>{{ $title ? $title . ' - متجر رِواء' : 'متجر رِواء' }}</title>
        <meta name="description" content="متجر رِواء.. مصدرك الموثوق للعسل البلدي الطبيعي. جودة مضمونة 100%، ننتقيها بعناية من أجود المناحل لنجعلها بين يديك.">
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <meta property="og:site_name" content="متجر رِواء">
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@type": "WebSite",
          "name": "متجر رِواء",
          "url": "{{ url('/') }}"
        }
        </script>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

        <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
        <link rel="manifest" href="/site.webmanifest">
        <meta name="theme-color" content="#0f172a">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-brand-cream text-brand-navy">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-10 pb-24 sm:pb-12">
            <div class="mb-6">
                <a href="/" class="inline-flex items-center gap-3 bg-brand-navy px-5 py-3 rounded-2xl border border-white/10 shadow-calm">
                    <img src="/images/logo.png" alt="متجر رِواء" class="h-12 w-auto object-contain">
                    <span class="text-white font-bold text-lg">متجر رِواء</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md surface-card p-6 sm:p-8">
                {{ $slot }}
            </div>

            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-sm text-slate-600 hover:text-brand-navy font-medium transition-colors">
                    العودة إلى المتجر
                </a>
            </div>
        </div>
        <x-chat-widget />
    </body>
</html>
