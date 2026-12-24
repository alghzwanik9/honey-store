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

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#0f172a">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-brand-cream text-slate-800 font-sans min-h-screen flex flex-col"
    x-data="{ cartOpen: false, mobileMenuOpen: false, aboutModalOpen: false }"
    x-effect="document.body.classList.toggle('overflow-hidden', cartOpen || mobileMenuOpen || aboutModalOpen)"
    @keydown.escape.window="cartOpen = false; mobileMenuOpen = false; aboutModalOpen = false">

    @php
        $cartCount = session('cart') ? count(session('cart')) : 0;
        $waNumber = $storeWhatsappNumber ?? '966500000000';
        $waDisplay = $storeWhatsappDisplay ?? '0500000000';
    @endphp

    @if (!empty($announcementActive) && !empty($announcementText))
        <div class="bg-brand-gold text-brand-navy px-4 py-2.5 text-center text-sm font-semibold relative z-[110] flex items-center justify-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
            </svg>
            <span>{{ $announcementText }}</span>
        </div>
    @endif

    <!-- Main Navigation -->
    <nav x-data="{ scrolled: false }"
        x-init="scrolled = window.scrollY > 24; window.addEventListener('scroll', () => { scrolled = window.scrollY > 24 }, { passive: true })"
        class="sticky top-0 w-full z-[100] bg-brand-navy/95 backdrop-blur-md border-b transition-shadow duration-200"
        :class="scrolled ? 'border-white/15 shadow-calm-md' : 'border-white/10'">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- MOBILE LAYOUT --}}
            <div class="flex justify-between items-center h-16 lg:hidden">
                <div class="flex items-center gap-2">
                    <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                        aria-label="فتح القائمة"
                        :aria-expanded="mobileMenuOpen.toString()"
                        class="text-slate-100 hover:text-brand-gold-light transition-colors p-2.5 min-h-[44px] min-w-[44px] flex items-center justify-center rounded-xl hover:bg-white/10">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <a href="/" class="flex items-center">
                        <img src="/images/logo.png" class="h-12 w-auto object-contain" alt="متجر رِواء">
                    </a>
                </div>

                <button type="button" @click="cartOpen = true"
                    aria-label="فتح سلة التسوق"
                    class="relative min-h-[44px] min-w-[44px] flex items-center justify-center bg-white/10 text-white rounded-xl hover:bg-brand-gold hover:text-brand-navy transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @if ($cartCount > 0)
                        <span class="absolute -top-1 -end-1 bg-brand-gold text-brand-navy text-xs font-bold min-w-[20px] h-5 px-1 flex items-center justify-center rounded-full font-mono" dir="ltr">
                            {{ $cartCount }}
                        </span>
                    @endif
                </button>
            </div>

            {{-- DESKTOP LAYOUT --}}
            <div class="hidden lg:flex justify-between items-center gap-6 h-20">
                <div class="flex items-center gap-8 shrink-0">
                    <a href="/" class="flex items-center shrink-0">
                        <img src="/images/logo.png" class="h-16 w-auto object-contain" alt="متجر رِواء">
                    </a>

                    <div class="flex items-center gap-6 text-sm font-medium text-slate-200">
                        <a href="/"
                            class="py-1.5 border-b-2 transition-colors {{ request()->routeIs('home') && !request('category') ? 'text-brand-gold-light border-brand-gold' : 'border-transparent hover:text-white hover:border-white/30' }}">
                            الرئيسية
                        </a>

                        {{-- Click-driven dropdown (no hover/touch conflict) --}}
                        <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                            <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                class="flex items-center gap-1.5 py-1.5 border-b-2 border-transparent hover:text-white hover:border-white/30 transition-colors">
                                <span>المنتجات</span>
                                <svg class="w-4 h-4 transition-transform duration-150" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="open" x-transition x-cloak
                                class="absolute start-0 top-full mt-2 w-52 bg-white rounded-2xl shadow-calm-md z-[110] overflow-hidden border border-slate-200 py-1.5">
                                <a href="{{ route('home', ['all' => 1]) }}" class="block px-4 py-2.5 text-sm text-slate-900 font-semibold hover:bg-brand-cream transition-colors">عرض الكل</a>
                                @if (isset($honeyCategories))
                                    @foreach ($honeyCategories as $category)
                                        <a href="/?category={{ $category->slug }}"
                                            class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-brand-cream hover:text-brand-navy transition-colors">
                                            {{ $category->name }}
                                        </a>
                                    @endforeach
                                @endif
                                <div class="border-t border-slate-100 my-1"></div>
                                <a href="/?category=offers" class="block px-4 py-2.5 text-sm font-medium text-brand-gold-text hover:bg-brand-cream transition-colors">العروض</a>
                                <a href="/?category=beeswax" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-brand-cream hover:text-brand-navy transition-colors">شمع العسل</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Search --}}
                <search class="flex-1 max-w-md">
                    <form action="{{ route('home') }}" method="GET" class="relative">
                        <label for="desktop-search" class="sr-only">ابحث في المنتجات</label>
                        <input id="desktop-search" type="search" name="search" value="{{ request('search') }}"
                            placeholder="ابحث عن نوع العسل..."
                            autocomplete="off" autocorrect="off" autocapitalize="none" spellcheck="false"
                            class="bg-white/10 border border-white/15 text-white placeholder:text-slate-300 rounded-xl ps-4 pe-11 h-11 w-full text-sm focus:bg-brand-navy-light focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30 transition-colors">
                        <button type="submit" aria-label="بحث"
                            class="absolute end-1.5 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-slate-300 hover:text-brand-gold-light rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </search>

                <div class="flex items-center gap-4 shrink-0">
                    <!-- Cart -->
                    <button type="button" @click="cartOpen = true"
                        class="relative inline-flex items-center gap-2 min-h-[42px] bg-brand-gold text-brand-navy font-semibold text-sm px-4 py-2 rounded-xl hover:bg-brand-gold-light transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>السلة</span>
                        @if ($cartCount > 0)
                            <span class="bg-brand-navy text-white text-xs font-medium min-w-[20px] h-5 px-1.5 flex items-center justify-center rounded-full font-mono" dir="ltr">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </button>

                    <div class="h-6 w-px bg-white/15" aria-hidden="true"></div>

                    @auth
                        <div class="relative" x-data="{ userOpen: false }" @click.outside="userOpen = false" @keydown.escape.window="userOpen = false">
                            <button type="button" @click="userOpen = !userOpen" :aria-expanded="userOpen.toString()"
                                class="inline-flex items-center gap-2 min-h-[42px] text-white bg-white/10 px-3.5 py-2 rounded-xl hover:bg-white/15 transition-colors border border-white/10 text-sm font-medium">
                                <svg class="w-4 h-4 text-brand-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span class="truncate max-w-[100px]">{{ explode(' ', Auth::user()->name)[0] }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="userOpen" x-transition x-cloak
                                class="absolute end-0 top-full mt-2 w-48 bg-white rounded-2xl shadow-calm-md z-[110] overflow-hidden border border-slate-200 py-1.5">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-brand-cream hover:text-brand-navy transition-colors">الملف الشخصي</a>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-brand-cream hover:text-brand-navy transition-colors">طلباتي</a>
                                @if (Auth::user()->is_admin)
                                    <a href="{{ url('/admin') }}" class="block px-4 py-2.5 text-sm font-medium text-brand-gold-text hover:bg-brand-cream transition-colors">لوحة الإدارة</a>
                                @endif
                                <div class="border-t border-slate-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-start px-4 py-2.5 text-sm text-rose-700 hover:bg-rose-50 transition-colors">تسجيل الخروج</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2 text-sm font-medium">
                            <a href="{{ route('login') }}" class="text-slate-100 hover:text-brand-gold-light px-3 py-2 rounded-xl transition-colors">دخول</a>
                            <a href="{{ route('register') }}" class="text-brand-gold-light hover:bg-brand-gold/15 px-3.5 py-2 rounded-xl border border-brand-gold/40 transition-colors">حساب جديد</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay & Drawer -->
    <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 bg-brand-navy/60 z-[120] lg:hidden backdrop-blur-sm"
        @click="mobileMenuOpen = false" x-transition.opacity></div>
    <aside x-show="mobileMenuOpen" x-cloak
        x-transition:enter="transition transform ease-out duration-200"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform ease-in duration-150"
        x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        aria-label="قائمة التنقل"
        class="fixed inset-y-0 start-0 w-4/5 max-w-xs bg-brand-navy shadow-xl z-[130] lg:hidden overflow-y-auto flex flex-col">

        <div class="p-6 bg-brand-navy-light border-b border-white/10 flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-3">
                <img src="/images/logo.png" class="h-12 w-auto object-contain" alt="متجر رِواء">
                <span class="text-base font-semibold text-white">متجر رِواء</span>
            </a>
            <button type="button" @click="mobileMenuOpen = false" aria-label="إغلاق القائمة"
                class="min-h-[40px] min-w-[40px] flex items-center justify-center text-slate-300 hover:text-white rounded-xl hover:bg-white/10 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-4 space-y-4 flex-1">
            <search>
                <form action="{{ route('home') }}" method="GET" class="relative">
                    <label for="mobile-search" class="sr-only">ابحث في المنتجات</label>
                    <input id="mobile-search" type="search" name="search" value="{{ request('search') }}"
                        placeholder="ابحث عن منتج..."
                        class="bg-white/10 border border-white/15 text-white placeholder:text-slate-300 rounded-xl ps-4 pe-10 h-11 w-full text-sm focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/30">
                    <button type="submit" aria-label="بحث" class="absolute end-2 top-1/2 -translate-y-1/2 text-slate-300 p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>
            </search>

            <div class="space-y-1">
                <a href="/" class="block px-4 py-3 rounded-xl text-slate-100 hover:bg-white/10 font-medium text-sm transition-colors">الرئيسية</a>
                <a href="{{ route('cart.index') }}" class="px-4 py-3 rounded-xl text-slate-100 hover:bg-white/10 font-medium text-sm transition-colors flex justify-between items-center">
                    <span>السلة</span>
                    @if ($cartCount > 0)
                        <span class="bg-brand-gold text-brand-navy text-xs font-bold px-2 py-0.5 rounded-full font-mono" dir="ltr">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>

            <div x-data="{ honeyOpen: false }">
                <button type="button" @click="honeyOpen = !honeyOpen" :aria-expanded="honeyOpen.toString()"
                    class="w-full flex justify-between items-center px-4 py-3 rounded-xl text-slate-100 hover:bg-white/10 font-medium text-sm transition-colors">
                    <span>المنتجات</span>
                    <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': honeyOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="honeyOpen" x-transition x-cloak class="bg-white/5 rounded-xl mt-1 overflow-hidden">
                    <a href="{{ route('home', ['all' => 1]) }}" class="block px-6 py-2.5 text-sm font-medium text-white hover:bg-white/10">عرض الكل</a>
                    @if (isset($honeyCategories))
                        @foreach ($honeyCategories as $category)
                            <a href="/?category={{ $category->slug }}" class="block px-6 py-2.5 text-sm text-slate-200 hover:bg-white/10">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>

            <div class="space-y-1">
                <a href="/?category=offers" class="block px-4 py-3 rounded-xl text-brand-gold-light hover:bg-white/10 font-medium text-sm transition-colors">العروض</a>
                <a href="/?category=beeswax" class="block px-4 py-3 rounded-xl text-slate-100 hover:bg-white/10 font-medium text-sm transition-colors">شمع العسل</a>
            </div>

            <div class="border-t border-white/10 pt-4">
                @if (Route::has('login'))
                    @auth
                        <div class="px-4 mb-3 text-xs text-slate-300">مرحباً، <span class="text-white font-medium">{{ Auth::user()->name }}</span></div>
                        <div class="grid grid-cols-2 gap-2 mb-3">
                            <a href="{{ route('profile.edit') }}" class="px-3 py-2.5 rounded-xl bg-white/10 text-center text-sm text-white hover:bg-white/15 font-medium transition-colors">الملف الشخصي</a>
                            <a href="{{ route('orders.index') }}" class="px-3 py-2.5 rounded-xl bg-white/10 text-center text-sm text-white hover:bg-white/15 font-medium transition-colors">طلباتي</a>
                        </div>
                        @if (Auth::user()->is_admin)
                            <a href="{{ url('/admin') }}" class="block px-4 py-3 mb-2 rounded-xl text-center text-brand-navy bg-brand-gold hover:bg-brand-gold-light font-semibold text-sm transition-colors">لوحة الإدارة</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-4 py-3 rounded-xl text-rose-300 bg-rose-500/15 hover:bg-rose-500/25 text-sm font-medium transition-colors">تسجيل الخروج</button>
                        </form>
                    @else
                        <div class="space-y-2">
                            <a href="{{ route('login') }}" class="block px-4 py-3 rounded-xl text-center text-white bg-white/10 hover:bg-white/15 font-medium text-sm transition-colors">تسجيل الدخول</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="block px-4 py-3 rounded-xl text-center text-brand-navy bg-brand-gold hover:bg-brand-gold-light font-semibold text-sm transition-colors">إنشاء حساب جديد</a>
                            @endif
                        </div>
                    @endauth
                @endif
            </div>
        </div>
    </aside>

    {{-- Global Flash Notices --}}
    @if (session('success') || session('error'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6" x-data="{ visible: true }" x-show="visible">
            @if (session('success'))
                <div role="status" class="alert-pastel-success justify-between">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" @click="visible = false" aria-label="إغلاق التنبيه" class="text-emerald-700 hover:text-emerald-950 p-1 -m-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="alert-pastel-error justify-between">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" @click="visible = false" aria-label="إغلاق التنبيه" class="text-rose-700 hover:text-rose-950 p-1 -m-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1 w-full">
        {{ $slot }}
    </main>

    {{-- Footer (extra bottom padding clears floating chat button) --}}
    <footer class="bg-brand-navy text-slate-200 pt-14 pb-24 sm:pb-10 border-t border-white/10 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center md:text-start mb-10">
                <div>
                    <img src="/images/logo.png" class="h-20 w-auto mb-4 mx-auto md:mx-0 object-contain" alt="متجر رِواء">
                    <p class="text-sm leading-relaxed text-slate-300 max-w-xs mx-auto md:mx-0">
                        متجر رِواء.. مصدرك الموثوق للعسل البلدي الطبيعي. جودة مضمونة <span dir="ltr" class="inline-block whitespace-nowrap font-mono">100%</span>، ننتقيها بعناية من أجود المناحل.
                    </p>
                    <div class="flex gap-3 mt-5 justify-center md:justify-start">
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 px-3.5 h-10 rounded-xl bg-white/10 text-white hover:bg-emerald-700 transition-colors border border-white/10 text-xs font-medium"
                            aria-label="تواصل عبر واتساب">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            <span>واتساب الطلبات</span>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-white font-semibold text-base mb-4">روابط سريعة</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="/" class="hover:text-brand-gold-light transition-colors">الرئيسية</a></li>
                        <li><button type="button" @click="aboutModalOpen = true" class="hover:text-brand-gold-light transition-colors">عن متجر رِواء</button></li>
                        <li><a href="{{ route('privacy-policy') }}" class="hover:text-brand-gold-light transition-colors">سياسة الخصوصية</a></li>
                        <li><a href="{{ route('refund-policy') }}" class="hover:text-brand-gold-light transition-colors">سياسة الاستبدال والاسترجاع</a></li>
                        <li><a href="{{ route('terms') }}" class="hover:text-brand-gold-light transition-colors">الشروط والأحكام</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-white font-semibold text-base mb-4">تواصل معنا</h3>
                    <ul class="space-y-3 text-sm text-slate-300">
                        <li class="flex items-center gap-2.5 justify-center md:justify-start">
                            <svg class="w-4 h-4 text-brand-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>المملكة العربية السعودية</span>
                        </li>
                        <li class="flex items-center gap-2.5 justify-center md:justify-start">
                            <svg class="w-4 h-4 text-brand-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:info@riwaa.store" class="hover:text-brand-gold-light transition-colors">
                                <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-xs">info@riwaa.store</span>
                            </a>
                        </li>
                        <li class="flex items-center gap-2.5 justify-center md:justify-start">
                            <svg class="w-4 h-4 text-brand-gold shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener noreferrer" class="hover:text-brand-gold-light transition-colors">
                                <span dir="ltr" class="inline-block whitespace-nowrap font-mono font-medium">{{ $waDisplay }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 pt-6 text-center text-xs text-slate-300 space-y-1.5">
                <p>© <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ date('Y') }}</span> <span class="text-brand-gold-light font-medium">متجر رِواء</span> · جميع الحقوق محفوظة</p>
                <p>تم التطوير بواسطة
                    <a href="https://github.com/alghzwanik9" target="_blank" rel="noopener noreferrer"
                        class="text-brand-gold-light hover:underline font-medium transition-colors">
                        <span dir="ltr" class="inline-block whitespace-nowrap">KMG | AI</span>
                    </a>
                </p>
            </div>
        </div>
    </footer>

    <!-- About Modal -->
    <div x-show="aboutModalOpen" x-cloak role="dialog" aria-modal="true" aria-labelledby="about-modal-title"
        class="fixed inset-0 z-[200] flex items-center justify-center p-4">
        <div x-show="aboutModalOpen" x-transition.opacity
            class="fixed inset-0 bg-brand-navy/60 backdrop-blur-sm"
            @click="aboutModalOpen = false"></div>

        <div x-show="aboutModalOpen" x-transition
            class="relative bg-white rounded-2xl text-start overflow-hidden shadow-xl max-w-md w-full border border-slate-200 p-6">
            <div class="flex justify-between items-center mb-4 pb-4 border-b border-slate-100">
                <h3 class="text-lg font-bold text-brand-navy" id="about-modal-title">عن متجر رِواء</h3>
                <button type="button" @click="aboutModalOpen = false" aria-label="إغلاق النافذة"
                    class="text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors rounded-lg p-1.5">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-3 text-sm text-slate-700 leading-relaxed">
                <p>
                    نحن في متجر رِواء نضع الجودة والأصالة على رأس أولوياتنا. نفخر بتقديم أعسال بلدية طبيعية
                    <span dir="ltr" class="inline-block whitespace-nowrap font-mono">100%</span> قُطفت بعناية فائقة وتُعبأ وفق أعلى معايير الجودة لتصل إليكم محتفظة بكامل فوائدها وخصائصها الطبيعية.
                </p>
                <p>
                    كل قطرة عسل لدينا هي نتاج جهود مستمرة واهتمام دقيق بكل التفاصيل لنقدم لكم ما يليق بثقتكم.
                </p>
            </div>

            <div class="mt-6">
                <button type="button" @click="aboutModalOpen = false"
                    class="w-full min-h-[44px] rounded-xl bg-brand-navy text-white hover:bg-brand-navy-light font-semibold text-sm transition-colors">
                    حسناً، فهمت
                </button>
            </div>
        </div>
    </div>

    <x-chat-widget />

    <!-- Cart Sidebar Drawer -->
    <div x-show="cartOpen" x-cloak role="dialog" aria-modal="true" aria-label="سلة التسوق"
        class="fixed inset-0 z-[140] overflow-hidden">
        <div class="absolute inset-0 bg-brand-navy/50 backdrop-blur-sm" @click="cartOpen = false"
            x-show="cartOpen" x-transition.opacity></div>

        <div class="absolute inset-y-0 end-0 max-w-full flex">
            <div x-show="cartOpen"
                x-transition:enter="transform transition ease-out duration-300"
                x-transition:enter-start="-translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="-translate-x-full"
                class="w-screen max-w-sm sm:max-w-md bg-white shadow-xl flex flex-col border-s border-slate-200">

                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-brand-navy flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-gold-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        سلة التسوق
                        @if ($cartCount > 0)
                            <span class="badge-soft-neutral font-mono" dir="ltr">{{ $cartCount }}</span>
                        @endif
                    </h2>
                    <button type="button" @click="cartOpen = false" aria-label="إغلاق السلة"
                        class="p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 space-y-4">
                    @if ($cartCount > 0)
                        @foreach (session('cart') as $id => $details)
                            <div class="flex gap-4 pb-4 border-b border-slate-100 last:border-b-0 last:pb-0">
                                <div class="w-20 h-20 bg-brand-cream rounded-xl overflow-hidden shrink-0 border border-slate-200/80">
                                    @if (!empty($details['image_url']))
                                        <img src="{{ Str::startsWith($details['image_url'], ['http', '/']) ? $details['image_url'] : asset('storage/' . $details['image_url']) }}"
                                            alt="{{ $details['name'] }}" loading="lazy"
                                            class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-medium text-brand-navy text-sm mb-1 leading-snug line-clamp-2">{{ $details['name'] }}</h3>
                                    <p class="text-xs text-slate-600 mb-2 flex items-center gap-1">
                                        <span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ $details['quantity'] }} × {{ number_format($details['price']) }}</span>
                                        <x-currency-symbol class="text-slate-600 text-xs" />
                                    </p>
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="submit" class="text-xs font-medium text-rose-700 hover:text-rose-900 hover:underline transition-colors">
                                            إزالة
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="h-full flex flex-col items-center justify-center text-center py-12">
                            <div class="w-16 h-16 bg-brand-cream border border-slate-200 rounded-2xl flex items-center justify-center mb-4 text-slate-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <h3 class="text-base font-semibold text-brand-navy mb-1">سلتك فارغة حالياً</h3>
                            <p class="text-slate-600 text-sm mb-6">اكتشف أجود أنواع العسل وأضف ما يعجبك هنا.</p>
                            <a href="/" @click="cartOpen = false"
                                class="inline-flex items-center justify-center min-h-[44px] bg-brand-navy text-white px-6 py-2.5 rounded-xl font-semibold text-sm hover:bg-brand-navy-light transition-colors">
                                ابدأ التسوق
                            </a>
                        </div>
                    @endif
                </div>

                @if ($cartCount > 0)
                    <div class="p-6 bg-brand-cream border-t border-slate-200/80">
                        @php
                            $total = array_reduce((array) session('cart'), fn($carry, $item) => $carry + ($item['price'] * $item['quantity']), 0);
                        @endphp
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm text-slate-700 font-medium">الإجمالي التقريبي</span>
                            <span class="flex items-center gap-1.5 text-brand-navy">
                                <span dir="ltr" class="inline-block whitespace-nowrap font-mono text-xl font-bold">{{ number_format($total) }}</span>
                                <x-currency-symbol class="text-slate-600 text-sm" />
                            </span>
                        </div>
                        <div class="grid grid-cols-1 gap-2.5">
                            <a href="{{ route('checkout.index') }}"
                                class="w-full min-h-[48px] flex items-center justify-center bg-brand-navy text-white hover:bg-brand-navy-light font-semibold text-sm rounded-xl transition-colors">
                                إتمام الطلب
                            </a>
                            <a href="{{ route('cart.index') }}"
                                class="w-full min-h-[44px] flex items-center justify-center bg-white text-slate-800 border border-slate-300 hover:bg-slate-50 font-medium text-sm rounded-xl transition-colors">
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
