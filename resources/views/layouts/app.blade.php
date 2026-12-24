<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="u6I9tBc82GeY02xZ-Bd_KYRrB7-fH1XfOp4P7YYcig4" />

    <title>{{ $title ?? 'متجر رِواء' }}</title>
    <meta name="description"
        content="متجر رِواء.. مصدرك الموثوق للعسل البلدي الطبيعي. جودة مضمونة 100%، ننتقيها بعناية من أجود المناحل لنجعلها بين يديك.">

    <link rel="canonical" href="{{ url()->current() }}" />
    <meta property="og:site_name" content="متجر رِواء">

    <script type="application/ld+json">
        {
          "@@context" : "https://schema.org",
          "@@type" : "WebSite",
          "name" : "متجر رِواء",
          "alternateName" : ["متجر رِواء للعسل الطبيعي", "رِواء"],
          "url" : "{{ url('/') }}"
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#0f172a">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-brand-cream text-slate-800 min-h-screen flex flex-col">
    <div class="flex-1 flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white border-b border-slate-200/80">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="flex-1">
            {{ $slot }}
        </main>
    </div>

    {{-- Footer (extra bottom padding clears floating chat button) --}}
    <footer class="bg-white border-t border-slate-200/80 mt-auto pb-24 sm:pb-8 pt-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-sm text-slate-600">
                <p>© <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-xs">{{ date('Y') }}</span> متجر رِواء — جميع الحقوق محفوظة</p>
                <p>
                    تم التطوير بواسطة
                    <a href="https://github.com/alghzwanik9" target="_blank" rel="noopener noreferrer"
                        class="font-semibold text-brand-gold-text hover:underline transition-colors">
                        <span dir="ltr" class="inline-block whitespace-nowrap">KMG | AI</span>
                    </a>
                </p>
            </div>
        </div>
    </footer>

    <x-chat-widget />
</body>

</html>
