@props(['title' => null])
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google-site-verification" content="u6I9tBc82GeY02xZ-Bd_KYRrB7-fH1XfOp4P7YYcig4" />

    <title>{{ $title ? ($title === 'الرئيسية' ? 'الرئيسية - متجر رِواء للعسل الطبيعي' : $title . ' - متجر رِواء') : 'متجر رِواء للعسل الطبيعي' }}</title>
    <meta name="description"
        content="متجر رِواء.. مصدرك الموثوق للعسل البلدي الطبيعي. جودة مضمونة 100%، ننتقيها بعناية من أجود المناحل لنجعلها بين يديك.">
    <meta property="og:site_name" content="متجر رِواء">
    <link rel="canonical" href="{{ request()->url() }}" />

    <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@type": "WebSite",
          "name": "متجر رِواء",
          "alternateName": ["متجر رِواء للعسل الطبيعي", "رِواء"],
          "url": "{{ url('/') }}"
        }
    </script>

    {{-- Google Fonts: IBM Plex Sans Arabic & JetBrains Mono --}}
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

<body class="antialiased bg-brand-cream text-brand-navy min-h-screen flex flex-col"
    x-data="{
        cartOpen: false,
        mobileMenuOpen: false,
        aboutModalOpen: false,
        syncScrollLock() {
            document.body.classList.toggle('overflow-hidden', this.cartOpen || this.mobileMenuOpen || this.aboutModalOpen);
        }
    }"
    x-init="$watch('cartOpen', () => syncScrollLock()); $watch('mobileMenuOpen', () => syncScrollLock()); $watch('aboutModalOpen', () => syncScrollLock());"
    @keydown.escape.window="cartOpen = false; mobileMenuOpen = false; aboutModalOpen = false">

    @php
        $settings = $storeSettings ?? app(\App\Services\StoreSettingsService::class);
        $announcementActive = $settings->announcementActive();
        $announcementText = $settings->announcementText();
        $cartItems = (array) session('cart', []);
        $cartCount = count($cartItems);
    @endphp

    @if ($announcementActive && !empty($announcementText))
        <div class="bg-brand-beige text-brand-navy border-b border-brand-gold/25 px-4 py-2.5 text-center text-sm font-medium relative z-[110]">
            <div class="max-w-7xl mx-auto flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-brand-gold-text shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                        d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                </svg>
                <span>{{ $announcementText }}</span>
            </div>
        </div>
    @endif

    {{-- Main Navigation --}}
    <header class="sticky top-0 w-full z-[100] bg-brand-navy/95 backdrop-blur-md border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Mobile Bar --}}
            <div class="flex items-center justify-between h-16 lg:hidden">
                <div class="flex items-center gap-3">
                    <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-label="القائمة الرئيسية"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-slate-200 hover:text-white hover:bg-white/10 transition-colors">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <a href="/" class="flex items-center shrink-0">
                        <img src="/images/logo.png" class="h-11 w-auto object-contain" alt="متجر رِواء">
                    </a>
                </div>

                <button type="button" @click="cartOpen = true" aria-label="فتح سلة التسوق"
                    class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/10 text-white hover:bg-brand-gold hover:text-brand-navy transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @if ($cartCount > 0)
                        <span class="absolute -top-1 -end-1 bg-brand-gold text-brand-navy text-[11px] font-mono font-semibold h-5 min-w-5 px-1 flex items-center justify-center rounded-full">
                            {{ $cartCount }}
                        </span>
                    @endif
                </button>
            </div>

            {{-- Desktop Bar --}}
            <div class="hidden lg:flex items-center justify-between gap-6 h-20">
                <div class="flex items-center gap-8">
                    <a href="/" class="flex items-center shrink-0">
                        <img src="/images/logo.png" class="h-14 w-auto object-contain" alt="متجر رِواء">
                    </a>

                    <nav aria-label="التنقل الرئيسي" class="flex items-center gap-6 text-sm font-medium text-slate-200">
                        <a href="/"
                            class="py-2 border-b-2 transition-colors {{ request()->routeIs('home') && !request('category') && !request('search') ? 'text-brand-gold-light border-brand-gold' : 'border-transparent hover:text-white hover:border-slate-500' }}">
                            الرئيسية
                        </a>

                        <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                            <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                class="flex items-center gap-1.5 py-2 border-b-2 border-transparent hover:text-white hover:border-slate-500 transition-colors cursor-pointer">
                                <span>المنتجات</span>
                                <svg class="w-4 h-4 text-slate-400 transition-transform duration-150" :class="{ 'rotate-180': open }"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute start-0 top-full mt-2 w-52 bg-white rounded-xl shadow-calm-md border border-slate-200/80 py-1.5 z-[110]">
                                <a href="/"
                                    class="block px-4 py-2 text-sm font-medium text-brand-navy hover:bg-brand-cream transition-colors">
                                    الكل
                                </a>
                                @if (isset($honeyCategories))
                                    @foreach ($honeyCategories as $category)
                                        <a href="/?category={{ $category->slug }}"
                                            class="block px-4 py-2 text-sm text-slate-700 hover:bg-brand-cream hover:text-brand-navy transition-colors">
                                            {{ $category->name }}
                                        </a>
                                    @endforeach
                                @endif
                                <div class="border-t border-slate-100 my-1"></div>
                                <a href="/?category=offers"
                                    class="block px-4 py-2 text-sm font-medium text-brand-gold-text hover:bg-brand-cream transition-colors">
                                    العروض
                                </a>
                                <a href="/?category=beeswax"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-brand-cream hover:text-brand-navy transition-colors">
                                    شمع العسل
                                </a>
                            </div>
                        </div>
                    </nav>
                </div>

                {{-- Search --}}
                <div class="flex-1 max-w-md">
                    <form action="{{ route('home') }}" method="GET" class="relative">
                        <label for="desktop-search" class="sr-only">ابحث في المنتجات</label>
                        <input id="desktop-search" type="search" name="search" value="{{ request('search') }}"
                            placeholder="ابحث عن نوع العسل..."
                            class="w-full bg-white/10 border border-white/15 text-white placeholder:text-slate-300 rounded-xl ps-4 pe-10 py-2 text-sm focus:bg-white/15 focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30 transition-colors">
                        <button type="submit" aria-label="بحث"
                            class="absolute inset-y-0 end-0 flex items-center justify-center px-3 text-slate-300 hover:text-brand-gold-light transition-colors cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-4">
                    <button type="button" @click="cartOpen = true"
                        class="relative inline-flex items-center gap-2 bg-brand-gold text-brand-navy hover:bg-brand-gold-light font-semibold text-sm px-4 py-2 rounded-xl transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>السلة</span>
                        @if ($cartCount > 0)
                            <span class="bg-brand-navy text-white text-xs font-mono font-medium px-1.5 py-0.5 rounded-full leading-none">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </button>

                    @auth
                        <div class="relative" x-data="{ userOpen: false }" @click.outside="userOpen = false" @keydown.escape.window="userOpen = false">
                            <button type="button" @click="userOpen = !userOpen" :aria-expanded="userOpen.toString()"
                                class="inline-flex items-center gap-2 text-slate-100 bg-white/10 hover:bg-white/15 border border-white/10 px-3.5 py-2 rounded-xl text-sm font-medium transition-colors cursor-pointer">
                                <span class="truncate max-w-[100px]">{{ explode(' ', Auth::user()->name)[0] }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-300 transition-transform duration-150" :class="{ 'rotate-180': userOpen }"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="userOpen" x-cloak
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute end-0 top-full mt-2 w-48 bg-white rounded-xl shadow-calm-md border border-slate-200/80 py-1.5 z-[110]">
                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-brand-cream hover:text-brand-navy transition-colors">
                                    الملف الشخصي
                                </a>
                                <a href="{{ route('orders.index') }}"
                                    class="block px-4 py-2 text-sm text-slate-700 hover:bg-brand-cream hover:text-brand-navy transition-colors">
                                    طلباتي
                                </a>
                                @if ((bool) (Auth::user()->getAttributes()['is_admin'] ?? false))
                                    <a href="{{ url('/'.config('store.admin_path', 'admin')) }}"
                                        class="block px-4 py-2 text-sm font-medium text-brand-gold-text hover:bg-brand-cream transition-colors">
                                        لوحة الإدارة
                                    </a>
                                @endif
                                <div class="border-t border-slate-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-start px-4 py-2 text-sm text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                        تسجيل الخروج
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2 text-sm font-medium">
                            <a href="{{ route('login') }}"
                                class="text-slate-200 hover:text-white px-3 py-2 rounded-xl transition-colors">
                                دخول
                            </a>
                            <a href="{{ route('register') }}"
                                class="text-brand-gold-light hover:text-white px-3.5 py-2 rounded-xl border border-brand-gold/40 hover:border-brand-gold transition-colors">
                                تسجيل
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Mobile Menu Drawer --}}
    <div x-show="mobileMenuOpen" x-cloak
        x-transition.opacity.duration.200ms
        class="fixed inset-0 bg-brand-navy/60 backdrop-blur-xs z-[120] lg:hidden"
        @click="mobileMenuOpen = false"></div>

    <aside x-show="mobileMenuOpen" x-cloak
        role="dialog" aria-modal="true" aria-label="القائمة الجانبية"
        x-transition:enter="transition transform ease-out duration-200"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform ease-in duration-150"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 start-0 w-4/5 max-w-xs bg-brand-navy text-slate-100 shadow-2xl z-[130] lg:hidden overflow-y-auto flex flex-col">

        <div class="px-5 py-5 bg-brand-navy-light border-b border-white/10 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <img src="/images/logo.png" class="h-11 w-auto object-contain" alt="متجر رِواء">
                <span class="text-base font-bold text-white">متجر رِواء</span>
            </a>
            <button type="button" @click="mobileMenuOpen = false" aria-label="إغلاق القائمة"
                class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-4 space-y-4 flex-1">
            <form action="{{ route('home') }}" method="GET" class="relative">
                <label for="mobile-search" class="sr-only">ابحث في المنتجات</label>
                <input id="mobile-search" type="search" name="search" value="{{ request('search') }}"
                    placeholder="ابحث عن منتجك..."
                    class="w-full bg-white/10 border border-white/15 text-white placeholder:text-slate-300 rounded-xl ps-4 pe-10 py-2.5 text-sm focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30">
                <button type="submit" aria-label="بحث"
                    class="absolute inset-y-0 end-0 px-3 text-slate-300 hover:text-brand-gold-light">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>

            <div class="space-y-1">
                <a href="/"
                    class="block px-4 py-3 rounded-xl text-sm font-medium text-slate-100 hover:bg-white/10 transition-colors">
                    الرئيسية
                </a>
                <a href="{{ route('cart.index') }}"
                    class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-medium text-slate-100 hover:bg-white/10 transition-colors">
                    <span>السلة</span>
                    @if ($cartCount > 0)
                        <span class="bg-brand-gold text-brand-navy text-xs font-mono font-semibold px-2 py-0.5 rounded-full">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <div x-data="{ honeyOpen: false }">
                    <button type="button" @click="honeyOpen = !honeyOpen"
                        class="w-full flex items-center justify-between px-4 py-3 rounded-xl text-sm font-medium text-slate-100 hover:bg-white/10 transition-colors">
                        <span>المنتجات</span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform" :class="{ 'rotate-180': honeyOpen }"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="honeyOpen" x-cloak class="mt-1 bg-brand-navy-light rounded-xl overflow-hidden border border-white/10">
                        <a href="/"
                            class="block px-5 py-2.5 text-sm font-medium text-white hover:bg-white/10 border-b border-white/5">
                            عرض الكل
                        </a>
                        @if (isset($honeyCategories))
                            @foreach ($honeyCategories as $category)
                                <a href="/?category={{ $category->slug }}"
                                    class="block px-5 py-2.5 text-sm text-slate-300 hover:text-white hover:bg-white/10 border-b border-white/5 last:border-b-0">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>

                <a href="/?category=offers"
                    class="block px-4 py-3 rounded-xl text-sm font-medium text-brand-gold-light hover:bg-white/10 transition-colors">
                    العروض
                </a>
                <a href="/?category=beeswax"
                    class="block px-4 py-3 rounded-xl text-sm font-medium text-slate-100 hover:bg-white/10 transition-colors">
                    شمع العسل
                </a>
            </div>

            <div class="border-t border-white/10 pt-4 space-y-3">
                @if (Route::has('login'))
                    @auth
                        <div class="px-2 text-xs text-slate-400">
                            مرحباً، <span class="text-white font-medium">{{ Auth::user()->name }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('profile.edit') }}"
                                class="block px-3 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-center text-sm font-medium text-white transition-colors">
                                الملف الشخصي
                            </a>
                            <a href="{{ route('orders.index') }}"
                                class="block px-3 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-center text-sm font-medium text-white transition-colors">
                                طلباتي
                            </a>
                        </div>
                        @if ((bool) (Auth::user()->getAttributes()['is_admin'] ?? false))
                            <a href="{{ url('/'.config('store.admin_path', 'admin')) }}"
                                class="block px-4 py-2.5 rounded-xl text-center text-sm font-semibold text-brand-navy bg-brand-gold hover:bg-brand-gold-light transition-colors">
                                لوحة الإدارة
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-center px-4 py-2.5 rounded-xl text-sm font-medium text-rose-300 bg-rose-500/15 hover:bg-rose-500/25 transition-colors">
                                تسجيل الخروج
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="block px-4 py-2.5 rounded-xl text-center text-sm font-medium text-white bg-white/10 hover:bg-white/15 transition-colors">
                            تسجيل الدخول
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="block px-4 py-2.5 rounded-xl text-center text-sm font-semibold text-brand-navy bg-brand-gold hover:bg-brand-gold-light transition-colors">
                                إنشاء حساب جديد
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </aside>

    {{-- Flash Messages --}}
    @if (session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-6 space-y-3" dir="rtl">
            @if (session('success'))
                <div class="alert-pastel-success flex items-center gap-3 font-medium" role="alert">
                    <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert-pastel-error flex items-center gap-3 font-medium" role="alert">
                    <svg class="w-5 h-5 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-pastel-error" role="alert">
                    <p class="font-semibold mb-1.5">يرجى مراجعة الأخطاء التالية:</p>
                    <ul class="list-disc list-inside space-y-1 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer with bottom clearance for floating chat widget --}}
    <footer class="bg-brand-navy text-slate-300 pt-14 pb-24 sm:pb-10 border-t border-white/10 mt-12" dir="rtl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-10 text-center md:text-start pb-10 border-b border-white/10">
                <div class="space-y-4">
                    <img src="/images/logo.png" class="h-16 w-auto mx-auto md:mx-0 object-contain" alt="متجر رِواء">
                    <p class="text-sm leading-relaxed text-slate-300 max-w-sm mx-auto md:mx-0">
                        متجر رِواء.. مصدرك الموثوق للعسل البلدي الطبيعي. جودة مضمونة 100%، ننتقيها بعناية من أجود المناحل لنجعلها بين يديك.
                    </p>
                    <div class="flex items-center gap-3 justify-center md:justify-start pt-1">
                        <a href="https://wa.me/{{ $settings->whatsappNumber() }}" target="_blank" rel="noopener noreferrer"
                            aria-label="تواصل عبر واتساب"
                            class="w-10 h-10 rounded-xl bg-white/10 hover:bg-emerald-600 text-slate-200 hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                        </a>
                        @if ($settings->tiktokUrl())
                            <a href="{{ $settings->tiktokUrl() }}" target="_blank" rel="noopener noreferrer"
                                aria-label="تيك توك"
                                class="w-10 h-10 rounded-xl bg-white/10 hover:bg-slate-950 text-slate-200 hover:text-white flex items-center justify-center transition-colors">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.67a8.18 8.18 0 004.78 1.52V6.74a4.85 4.85 0 01-1.01-.05z" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="text-white font-semibold text-base mb-4">روابط سريعة</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="/" class="text-slate-300 hover:text-brand-gold-light transition-colors">الرئيسية</a></li>
                        <li>
                            <button type="button" @click="aboutModalOpen = true"
                                class="text-slate-300 hover:text-brand-gold-light transition-colors cursor-pointer">
                                عن متجر رِواء
                            </button>
                        </li>
                        <li><a href="{{ route('privacy-policy') }}" class="text-slate-300 hover:text-brand-gold-light transition-colors">سياسة الخصوصية</a></li>
                        <li><a href="{{ route('refund-policy') }}" class="text-slate-300 hover:text-brand-gold-light transition-colors">سياسة الاستبدال والاسترجاع</a></li>
                        <li><a href="{{ route('terms') }}" class="text-slate-300 hover:text-brand-gold-light transition-colors">الشروط والأحكام</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-semibold text-base mb-4">تواصل معنا</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-2.5 justify-center md:justify-start text-slate-300">
                            <svg class="w-4 h-4 text-brand-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>المملكة العربية السعودية</span>
                        </li>
                        <li class="flex items-center gap-2.5 justify-center md:justify-start">
                            <svg class="w-4 h-4 text-brand-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:{{ $settings->email() }}" dir="ltr" class="ltr-data text-slate-200 hover:text-brand-gold-light transition-colors">
                                {{ $settings->email() }}
                            </a>
                        </li>
                        <li class="flex items-center gap-2.5 justify-center md:justify-start">
                            <svg class="w-4 h-4 text-brand-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:{{ $settings->phone() }}" dir="ltr" class="ltr-data text-slate-200 hover:text-brand-gold-light transition-colors font-medium">
                                {{ $settings->phone() }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-400">
                <p>© <span dir="ltr" class="ltr-data text-slate-300">{{ date('Y') }}</span> <span class="text-brand-gold-light font-medium">متجر رِواء</span> · جميع الحقوق محفوظة</p>
                <p>
                    تم التطوير بواسطة
                    <a href="https://github.com/alghzwanik9" target="_blank" rel="noopener noreferrer"
                        class="text-brand-gold-light hover:text-white font-medium transition-colors ms-1">
                        KMG | AI
                    </a>
                </p>
            </div>
        </div>
    </footer>

    {{-- About Modal --}}
    <div x-show="aboutModalOpen" x-cloak class="fixed inset-0 z-[200] overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="about-modal-title">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="aboutModalOpen" x-transition.opacity
                class="fixed inset-0 bg-brand-navy/60 backdrop-blur-xs"
                @click="aboutModalOpen = false"></div>

            <div x-show="aboutModalOpen" x-transition.scale.95
                class="relative surface-card w-full max-w-md p-6 text-start z-10">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 id="about-modal-title" class="text-lg font-bold text-brand-navy">عن متجر رِواء</h3>
                    <button type="button" @click="aboutModalOpen = false" aria-label="إغلاق"
                        class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-brand-navy hover:bg-brand-cream transition-colors cursor-pointer">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="py-5 space-y-3 text-sm text-slate-700 leading-relaxed">
                    <p>
                        نحن في متجر رِواء نضع الجودة والأصالة على رأس أولوياتنا. نفخر بتقديم أعسال بلدية طبيعية 100% قُطفت بعناية فائقة وتُعبأ وفق أعلى معايير الجودة لتصل إليكم محتفظة بكامل فوائدها وخصائصها الطبيعية.
                    </p>
                    <p>
                        كل قطرة عسل لدينا هي نتاج اهتمام دقيق بالتفاصيل لنقدم لكم ما يليق بثقتكم.
                    </p>
                </div>

                <div class="pt-2">
                    <button type="button" @click="aboutModalOpen = false"
                        class="w-full py-2.5 px-4 rounded-xl bg-brand-navy text-white hover:bg-brand-navy-light font-medium text-sm transition-colors cursor-pointer">
                        حسناً، فهمت
                    </button>
                </div>
            </div>
        </div>
    </div>

    <x-chat-widget />

    {{-- Cart Sidebar Drawer --}}
    <div x-show="cartOpen" x-cloak class="fixed inset-0 z-[140] overflow-hidden" role="dialog" aria-modal="true" aria-label="سلة التسوق">
        <div class="absolute inset-0 bg-brand-navy/50 backdrop-blur-xs" @click="cartOpen = false"
            x-show="cartOpen" x-transition.opacity.duration.200ms></div>

        <div class="absolute inset-y-0 end-0 max-w-full flex">
            <div x-show="cartOpen"
                x-transition:enter="transform transition ease-out duration-250"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="w-screen max-w-md bg-white shadow-2xl flex flex-col border-s border-slate-200/80 z-[150]">

                <div class="px-6 py-5 border-b border-slate-200/80 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-brand-navy flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-gold-text" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span>سلة التسوق</span>
                    </h2>
                    <button type="button" @click="cartOpen = false" aria-label="إغلاق السلة"
                        class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-brand-navy hover:bg-brand-cream transition-colors cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 space-y-4">
                    @if ($cartCount > 0)
                        @foreach ($cartItems as $id => $details)
                            <div class="flex items-start gap-4 pb-4 border-b border-slate-100 last:border-b-0">
                                <div class="w-16 h-16 bg-brand-cream rounded-xl overflow-hidden shrink-0 border border-slate-200/70 p-1">
                                    <img src="{{ !empty($details['image_url']) ? (Str::startsWith($details['image_url'], ['http', '/']) ? $details['image_url'] : asset('storage/' . $details['image_url'])) : asset('images/jar-plain.png') }}"
                                        alt="{{ $details['name'] }}" loading="lazy"
                                        class="w-full h-full object-contain">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-brand-navy text-sm leading-snug truncate">{{ $details['name'] }}</h3>
                                    <p class="text-xs text-slate-600 mt-1 flex items-center gap-1">
                                        <span dir="ltr" class="ltr-data font-medium text-brand-navy">{{ $details['quantity'] }} × {{ number_format($details['price']) }}</span>
                                        <span>ر.س</span>
                                    </p>
                                    <div class="mt-2">
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit"
                                                class="text-xs font-medium text-rose-700 hover:text-rose-800 hover:underline cursor-pointer">
                                                إزالة
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="h-full flex flex-col items-center justify-center text-center py-12">
                            <div class="w-16 h-16 bg-brand-cream rounded-2xl border border-slate-200/80 flex items-center justify-center mb-4 text-slate-400">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-brand-navy mb-1">سلتك فارغة حالياً</h3>
                            <p class="text-slate-600 text-sm mb-6">اكتشف أجود أنواع العسل وأضف ما يعجبك هنا</p>
                            <a href="/" @click="cartOpen = false"
                                class="inline-flex items-center justify-center bg-brand-navy text-white hover:bg-brand-navy-light px-6 py-2.5 rounded-xl text-sm font-medium transition-colors">
                                ابدأ التسوق
                            </a>
                        </div>
                    @endif
                </div>

                @if ($cartCount > 0)
                    <div class="p-6 bg-brand-cream border-t border-slate-200/80 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-slate-600">الإجمالي التقريبي</span>
                            @php
                                $total = 0;
                                foreach ($cartItems as $id => $details) {
                                    $total += $details['price'] * $details['quantity'];
                                }
                            @endphp
                            <span class="text-xl font-bold text-brand-navy flex items-center gap-1">
                                <span dir="ltr" class="ltr-data">{{ number_format($total) }}</span>
                                <x-currency-symbol class="text-brand-gold-text" />
                            </span>
                        </div>
                        <div class="grid grid-cols-1 gap-2.5">
                            <a href="{{ route('checkout.index') }}"
                                class="w-full bg-brand-navy text-white hover:bg-brand-navy-light font-medium py-3 rounded-xl transition-colors text-center text-sm">
                                إتمام الطلب
                            </a>
                            <a href="{{ route('cart.index') }}"
                                class="w-full bg-white text-brand-navy border border-slate-300 hover:bg-slate-50 font-medium py-2.5 rounded-xl transition-colors text-center text-sm">
                                عرض السلة بالتفصيل
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

</body>

</html>
