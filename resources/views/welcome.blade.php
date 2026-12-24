<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="google-site-verification" content="u6I9tBc82GeY02xZ-Bd_KYRrB7-fH1XfOp4P7YYcig4" />
        <script type="application/ld+json">
        {
          "@@context" : "https://schema.org",
          "@@type" : "WebSite",
          "name" : "متجر رِواء",
          "url" : "{{ url('/') }}"
        }
        </script>
        <title>مرحباً بك في متجر رِواء</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-brand-cream text-brand-navy flex items-center justify-center min-h-screen p-4">
        <div class="surface-card text-center p-8 sm:p-10 max-w-md w-full space-y-6">
            <div class="inline-flex items-center justify-center bg-brand-navy px-5 py-3 rounded-2xl">
                <img src="/images/logo.png" alt="متجر رِواء" class="h-14 w-auto object-contain">
            </div>

            <div class="space-y-2">
                <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">متجر رِواء</h1>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    اكتشف أجود أنواع العسل البلدي الطبيعي؛ سدر، طلح، والمزيد من خيرات الطبيعة.
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <a href="{{ url('/') }}"
                    class="w-full bg-brand-navy hover:bg-brand-navy-light text-white font-medium py-3 px-6 rounded-xl transition-colors text-sm sm:text-base">
                    تصفح المتجر
                </a>

                @if (Route::has('login'))
                    <div class="flex gap-4 justify-center pt-2 text-sm font-medium text-slate-600">
                        @auth
                            @if ((bool) (Auth::user()->getAttributes()['is_admin'] ?? false))
                                <a href="{{ url('/'.config('store.admin_path', 'admin')) }}"
                                    class="hover:text-brand-gold-text transition-colors">لوحة الإدارة</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                                class="hover:text-brand-gold-text transition-colors">تسجيل الدخول</a>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </body>
</html>
