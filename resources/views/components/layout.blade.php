<!DOCTYPE html>
{{-- تعديل 1: أضفنا dir="rtl" عشان ينقلب الموقع يمين --}}
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? ($title === 'الرئيسية' ? 'الرئيسية - متجر رِواء للعسل الطبيعي' : $title . ' - متجر رِواء') : 'متجر رِواء للعسل الطبيعي' }}</title>

    {{-- Google Fonts: Cairo --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;900&display=swap" rel="stylesheet">

    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#d97706">


    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
    <link rel="canonical" href="{{ request()->url() }}" />
</head>

<body class="antialiased bg-brand-cream text-gray-800 font-cairo" x-data="{ cartOpen: false, mobileMenuOpen: false, aboutModalOpen: false }">

    @php
        $settings = $storeSettings ?? app(\App\Services\StoreSettingsService::class);
        $announcementActive = $settings->announcementActive();
        $announcementText = $settings->announcementText();
    @endphp

    @if ($announcementActive && !empty($announcementText))
        <div
            class="bg-brand-gold text-brand-navy px-4 py-3 text-center text-sm md:text-base font-black shadow-md z-[110] relative flex items-center justify-center gap-2">
            <svg class="w-5 h-5 md:w-6 md:h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z">
                </path>
            </svg>
            <span>{{ $announcementText }}</span>
        </div>
    @endif

    <!-- Main Navigation -->
    <nav x-data="{ scrolled: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 40 })"
        class="sticky top-0 w-full z-[100] transition-all duration-500 bg-brand-navy/95 backdrop-blur-md border-b border-brand-gold/10"
        :class="{ 'py-1 shadow-2xl border-brand-gold/40': scrolled }">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- MOBILE LAYOUT --}}
            <div class="flex justify-between items-center px-4 py-4 lg:hidden relative z-[60]">
                {{-- RIGHT: Hamburger + Logo --}}
                <div class="flex items-center gap-4">
                    <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="text-white hover:text-brand-gold focus:outline-none transition-colors duration-300 p-2 -mr-2 relative z-[65]">
                        <div class="relative w-7 h-7 flex justify-center items-center">
                            <svg x-show="!mobileMenuOpen" class="w-7 h-7 absolute" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                            <svg x-show="mobileMenuOpen" x-cloak class="w-7 h-7 absolute" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                    </button>
                    <a href="/" class="flex items-center gap-2">
                        <img src="/images/logo.png" class="h-14 md:h-16 w-auto drop-shadow-lg object-contain"
                            alt="متجر رِواء">
                    </a>
                </div>

                {{-- LEFT: Cart --}}
                <button @click="cartOpen = true"
                    class="relative group p-2.5 bg-brand-navy-light rounded-full hover:bg-brand-gold transition-colors z-[65]">
                    <span class="text-white group-hover:text-brand-navy transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </span>
                    @if (session('cart') && count(session('cart')) > 0)
                        <span
                            class="absolute -top-1 -right-1 bg-brand-gold text-brand-navy text-[10px] font-bold h-5 w-5 flex items-center justify-center rounded-full shadow-sm">{{ count(session('cart')) }}</span>
                    @endif
                </button>
            </div>

            {{-- DESKTOP LAYOUT (Single Horizontal Line) --}}
            <div class="hidden lg:flex justify-between items-center py-2 px-6 xl:px-8">

                {{-- Left Side: Brand & Navigation --}}
                <div class="flex items-center gap-6 lg:gap-10">
                    <!-- Brand -->
                    <a href="/" class="flex items-center group shrink-0">
                        <div class="transition-transform duration-500 group-hover:scale-105">
                            <img src="/images/logo.png"
                                class="h-20 md:h-24 w-auto object-contain filter drop-shadow-[0_0_15px_rgba(194,155,64,0.4)] brightness-110"
                                alt="متجر رِواء">
                        </div>
                    </a>

                    <!-- Navigation Links -->
                    <div class="flex items-center gap-6 text-sm font-medium text-gray-200 tracking-wide">
                        <a href="/"
                            class="hover:text-brand-gold py-1 border-b-2 border-transparent hover:border-brand-gold transition-all duration-300 {{ request()->routeIs('home') ? 'text-brand-gold border-brand-gold' : '' }}">الرئيسية</a>

                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true"
                            @mouseleave="open = false">
                            <button
                                class="flex items-center gap-1 hover:text-brand-gold py-1 border-b-2 border-transparent hover:border-brand-gold transition-all duration-300">
                                <span>المنتجات</span>
                                <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': open }"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="open" x-transition
                                class="absolute right-0 top-full mt-2 w-48 bg-brand-navy-light rounded-2xl shadow-2xl z-[999] overflow-hidden border border-brand-gold/20 py-1"
                                style="display: none;">
                                <a href="/"
                                    class="block px-4 py-2.5 text-sm text-white font-bold hover:bg-brand-gold hover:text-brand-navy">الكل</a>
                                @if (isset($honeyCategories))
                                    @foreach ($honeyCategories as $category)
                                        <a href="/?category={{ $category->slug }}"
                                            class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-brand-gold hover:text-brand-navy transition-colors">{{ $category->name }}</a>
                                    @endforeach
                                @endif
                                <div class="border-t border-brand-gold/10 my-1"></div>
                                <a href="/?category=offers"
                                    class="block px-4 py-2.5 text-sm text-brand-gold hover:bg-brand-gold hover:text-brand-navy transition-colors">العروض</a>
                                <a href="/?category=beeswax"
                                    class="block px-4 py-2.5 text-sm text-gray-300 hover:bg-brand-gold hover:text-brand-navy transition-colors">شمع
                                    العسل</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Center/Right: Search Integrated --}}
                <div class="flex-grow max-w-md mx-8 block">
                    <form action="{{ route('home') }}" method="GET" class="relative group">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="ابحث عن جودة العسل..."
                            class="bg-brand-navy-light/40 border border-brand-gold/10 text-white placeholder-gray-500 rounded-xl px-5 py-2.5 w-full focus:ring-2 focus:ring-brand-gold/30 focus:bg-brand-navy-light focus:border-brand-gold/50 transition-all shadow-inner text-sm outline-none">
                        <button type="submit"
                            class="absolute left-3 top-2.5 text-gray-400 group-hover:text-brand-gold transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <div class="flex items-center gap-5">
                    <div class="h-6 w-px bg-brand-gold/20 block"></div>

                    <!-- Cart -->
                    <button @click="cartOpen = true"
                        class="relative group flex items-center gap-1.5 bg-brand-gold px-4 py-1.5 rounded-full hover:bg-brand-gold-light transition-all shadow-md hover:shadow-brand-gold/20 duration-300 pointer-events-auto">
                        <span class="text-brand-navy font-bold text-sm hidden sm:inline-block">السلة</span>
                        <div class="relative">
                            <svg class="w-4 h-4 text-brand-navy" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            @if (session('cart') && count(session('cart')) > 0)
                                <span
                                    class="absolute -top-2 -right-2 bg-brand-navy text-white text-[9px] font-bold h-4 w-4 flex items-center justify-center rounded-full border border-brand-gold">{{ count(session('cart')) }}</span>
                            @endif
                        </div>
                    </button>

                    @auth
                        <!-- User Menu -->
                        <div class="relative group" x-data="{ userOpen: false }" @mouseenter="userOpen = true"
                            @mouseleave="userOpen = false">
                            <button
                                class="flex items-center gap-1.5 text-white bg-brand-navy-light px-3 py-1.5 rounded-full hover:bg-brand-gold hover:text-brand-navy transition border border-brand-gold/10 text-sm font-medium">
                                <div
                                    class="w-6 h-6 bg-brand-gold/20 rounded-full flex items-center justify-center text-brand-gold group-hover:text-brand-navy group-hover:bg-transparent">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <span class="truncate max-w-[80px]">{{ explode(' ', Auth::user()->name)[0] }}</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            <div x-show="userOpen" x-transition
                                class="absolute left-0 mt-2 w-48 bg-brand-navy-light rounded-2xl shadow-2xl z-[110] overflow-hidden border border-brand-gold/20 py-1"
                                style="display: none;">
                                <a href="{{ route('profile.edit') }}"
                                    class="block px-4 py-2 text-sm text-gray-200 hover:bg-brand-gold hover:text-brand-navy transition-colors">الملف
                                    الشخصي</a>
                                <a href="{{ route('orders.index') }}"
                                    class="block px-4 py-2 text-sm text-gray-200 hover:bg-brand-gold hover:text-brand-navy transition-colors">طلباتي</a>
                                <div class="border-t border-brand-gold/10 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-right px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">تسجيل
                                        الخروج</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-1 font-medium text-sm">
                            <a href="{{ route('login') }}"
                                class="text-white hover:text-brand-gold px-2 py-1.5 rounded-lg transition">دخول</a>
                            <span class="text-brand-gold/30">|</span>
                            <a href="{{ route('register') }}"
                                class="text-brand-gold hover:text-brand-gold-light px-2 py-1.5 rounded-lg transition border border-brand-gold/20 hover:border-brand-gold">تسجيل</a>
                        </div>
                    @endauth
                </div>
            </div>

        </div>
    </nav>

    <!-- Mobile Menu Overlay & Drawer -->
    <div x-show="mobileMenuOpen" class="fixed inset-0 bg-brand-navy/90 z-[120] lg:hidden backdrop-blur-md"
        @click="mobileMenuOpen = false" style="display: none;" x-transition.opacity duration.300ms></div>
    <div x-show="mobileMenuOpen" x-transition:enter="transition transform ease-out duration-300"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform ease-in duration-300" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 w-4/5 max-w-sm bg-brand-navy shadow-2xl z-[130] lg:hidden overflow-y-auto flex flex-col"
        style="display: none;">

        <div
            class="px-6 py-8 bg-brand-navy-light border-b border-brand-gold/10 flex flex-col items-center text-center gap-4 relative">
            <button @click="mobileMenuOpen = false"
                class="absolute top-4 left-4 p-2 text-gray-400 hover:text-white transition-colors bg-brand-navy rounded-full">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
            <a href="/" class="transition-transform duration-300 active:scale-95 mt-4">
                <img src="/images/logo.png"
                    class="h-28 w-auto object-contain filter drop-shadow-[0_0_15px_rgba(194,155,64,0.4)] brightness-110"
                    alt="Logo">
            </a>
            <div>
                <h2 class="text-lg font-bold text-white mb-1">متجر رِواء</h2>
            </div>
        </div>

        <div class="p-5 space-y-4 flex-grow">
            <!-- Mobile Search -->
            <div class="px-2">
                <form action="{{ route('home') }}" method="GET" class="relative group">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="ابحث عن منتجك المفضل..."
                        class="bg-brand-navy-light border border-brand-gold/20 text-white placeholder-gray-500 rounded-xl px-4 py-3 w-full focus:ring-2 focus:ring-brand-gold/30 focus:border-brand-gold/50 transition-all text-sm outline-none">
                    <button type="submit" class="absolute left-3 top-3 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            </div>

            <div class="space-y-2">
                <a href="/"
                    class="block px-4 py-3.5 rounded-xl text-gray-200 hover:bg-brand-gold hover:text-brand-navy font-bold transition">الرئيسية</a>
                <a href="{{ route('cart.index') }}"
                    class="px-4 py-3.5 rounded-xl text-gray-200 hover:bg-brand-gold hover:text-brand-navy font-bold transition flex justify-between items-center">
                    <span>السلة</span>
                    @if (session('cart') && count(session('cart')) > 0)
                        <span
                            class="bg-brand-gold text-brand-navy text-xs font-bold px-2 py-1 rounded-full">{{ count(session('cart')) }}</span>
                    @endif
                </a>
            </div>

            {{-- Honey Accordion --}}
            <div x-data="{ honeyOpen: false }" class="mt-2">
                <button @click="honeyOpen = !honeyOpen"
                    class="w-full flex justify-between items-center px-4 py-3.5 rounded-xl text-gray-200 hover:bg-brand-gold hover:text-brand-navy font-bold transition">
                    <span>المنتجات</span>
                    <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': honeyOpen }" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                        </path>
                    </svg>
                </button>
                <div x-show="honeyOpen" x-transition class="bg-brand-navy-light rounded-2xl mt-1 overflow-hidden">
                    <a href="/"
                        class="block px-6 py-3 border-b border-brand-gold/5 text-sm font-bold text-white hover:text-brand-gold hover:bg-brand-navy">عرض
                        الكل</a>
                    @if (isset($honeyCategories))
                        @foreach ($honeyCategories as $category)
                            <a href="/?category={{ $category->slug }}"
                                class="block px-6 py-3 border-b border-brand-gold/5 text-sm text-gray-300 hover:text-brand-gold hover:bg-brand-navy">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>

            <a href="/?category=offers"
                class="block px-4 py-3.5 rounded-xl text-brand-gold hover:bg-brand-gold hover:text-brand-navy font-bold transition mt-2">العروض</a>
            <a href="/?category=beeswax"
                class="block px-4 py-3.5 rounded-xl text-gray-200 hover:bg-brand-gold hover:text-brand-navy font-bold transition">شمع
                العسل</a>

            <div class="border-t border-brand-gold/10 mt-6 pt-6">
                @if (Route::has('login'))
                    @auth
                        <div class="px-4 mb-3 text-sm text-gray-400 font-medium">مرحباً، <span
                                class="text-white">{{ Auth::user()->name }}</span></div>
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <a href="{{ route('profile.edit') }}"
                                class="block px-4 py-3 rounded-xl bg-brand-navy-light text-center text-sm text-gray-200 hover:bg-brand-gold hover:text-brand-navy font-bold transition">الملف
                                الشخصي</a>
                            <a href="{{ route('orders.index') }}"
                                class="block px-4 py-3 rounded-xl bg-brand-navy-light text-center text-sm text-gray-200 hover:bg-brand-gold hover:text-brand-navy font-bold transition">طلباتي</a>
                        </div>
                        @if ((bool) (Auth::user()->getAttributes()['is_admin'] ?? false))
                            <a href="{{ url('/'.config('store.admin_path', 'admin')) }}"
                                class="block px-4 py-3.5 mb-3 rounded-xl text-center text-brand-navy bg-brand-gold hover:bg-brand-gold-light font-black transition">لوحة
                                الإدارة</a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full text-center px-4 py-3.5 rounded-xl text-red-400 bg-red-400/10 hover:bg-red-400 hover:text-white font-bold transition">تسجيل
                                الخروج</button>
                        </form>
                    @else
                        <div class="space-y-3">
                            <a href="{{ route('login') }}"
                                class="block px-4 py-3.5 rounded-xl text-center text-white bg-brand-navy-light hover:bg-brand-gold hover:text-brand-navy font-bold transition">تسجيل
                                الدخول</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="block px-4 py-3.5 rounded-xl text-center text-brand-navy bg-brand-gold hover:bg-brand-gold-light font-black transition shadow-lg shadow-brand-gold/20">إنشاء
                                    حساب جديد</a>
                            @endif
                        </div>
                    @endauth
                @endif
            </div>
        </div>
    </div>

    @if (session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-3" dir="rtl">
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3 font-bold text-sm"
                    role="alert">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-2xl shadow-sm flex items-center gap-3 font-bold text-sm"
                    role="alert">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-2xl shadow-sm text-sm"
                    role="alert">
                    <p class="font-bold mb-1">يرجى مراجعة الأخطاء التالية:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <footer class="bg-brand-navy text-gray-300 pt-16 pb-8 border-t-4 border-brand-gold mt-0" dir="rtl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-10 text-center md:text-right mb-12">
                <div>
                    <img src="/images/logo.png"
                        class="h-20 md:h-28 w-auto mb-6 mx-auto md:mx-0 opacity-100 transition duration-500 drop-shadow-[0_0_15px_rgba(194,155,64,0.4)] object-contain filter brightness-110"
                        alt="متجر رِواء">
                    <p class="text-sm leading-relaxed text-gray-200 font-medium">متجر رِواء.. مصدرك الموثوق
                        للعسل البلدي الطبيعي. جودة مضمونة 100%، ننتقيها بعناية من أجود المناحل لنجعلها بين يديك.</p>
                    {{-- Social Icons --}}
                    <div class="flex gap-4 mt-5 justify-center md:justify-start">
                        <a href="https://wa.me/{{ $settings->whatsappNumber() }}" target="_blank"
                            rel="noopener noreferrer"
                            class="w-9 h-9 rounded-full bg-brand-navy-light hover:bg-green-600 flex items-center justify-center transition-colors duration-300 border border-brand-gold/10"
                            title="واتساب">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                        </a>
                        @if ($settings->tiktokUrl())
                            <a href="{{ $settings->tiktokUrl() }}" target="_blank" rel="noopener noreferrer"
                                class="w-9 h-9 rounded-full bg-brand-navy-light hover:bg-black flex items-center justify-center transition-colors duration-300 border border-brand-gold/10"
                                title="تيك توك">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.5 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34V8.67a8.18 8.18 0 004.78 1.52V6.74a4.85 4.85 0 01-1.01-.05z" />
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg mb-5 border-r-4 border-brand-gold pr-3">روابط سريعة</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="/"
                                class="hover:text-brand-gold transition flex items-center gap-2 justify-center md:justify-start"><span
                                    class="text-brand-gold">›</span> الرئيسية</a></li>
                        <li><a href="#" @click.prevent="aboutModalOpen = true"
                                class="hover:text-brand-gold transition flex items-center gap-2 justify-center md:justify-start"><span
                                    class="text-brand-gold">›</span> عن متجر رِواء</a></li>
                        <li><a href="{{ route('privacy-policy') }}"
                                class="hover:text-brand-gold transition flex items-center gap-2 justify-center md:justify-start"><span
                                    class="text-brand-gold">›</span> سياسة الخصوصية</a></li>
                        <li><a href="{{ route('refund-policy') }}"
                                class="hover:text-brand-gold transition flex items-center gap-2 justify-center md:justify-start"><span
                                    class="text-brand-gold">›</span> سياسة الاستبدال والاسترجاع</a></li>
                        <li><a href="{{ route('terms') }}"
                                class="hover:text-brand-gold transition flex items-center gap-2 justify-center md:justify-start"><span
                                    class="text-brand-gold">›</span> الشروط والأحكام</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-bold text-lg mb-5 border-r-4 border-brand-gold pr-3">تواصل معنا</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-3 justify-center md:justify-start">
                            <span class="text-brand-gold">📍</span> المملكة العربية السعودية
                        </li>
                        <li class="flex items-center gap-3 justify-center md:justify-start">
                            <span class="text-brand-gold">✉️</span> <a href="mailto:{{ $settings->email() }}"
                                class="hover:text-brand-gold transition">{{ $settings->email() }}</a>
                        </li>
                        <li class="flex items-center gap-3 justify-center md:justify-start">
                            <span class="text-brand-gold">📞</span> <a href="tel:{{ $settings->phone() }}"
                                class="hover:text-brand-gold transition font-bold tracking-wider">{{ $settings->phone() }}</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-brand-gold/10 pt-6 text-center text-xs text-gray-500 space-y-1">
                <p>© {{ date('Y') }} <span class="text-brand-gold">متجر رِواء</span> · جميع الحقوق محفوظة ·
                    صُنع بـ ❤️ في المملكة العربية السعودية</p>
                <p>تم التطوير بواسطة
                    <a href="https://github.com/alghzwanik9" target="_blank" rel="noopener noreferrer"
                        class="text-brand-gold hover:text-brand-gold/70 font-semibold transition-colors duration-200">
                        KMG | AI
                    </a>
                </p>
            </div>
        </div>
    </footer>

    <!-- About Modal -->
    <div x-show="aboutModalOpen" class="fixed inset-0 z-[200] overflow-y-auto" style="display: none;" x-cloak>
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="aboutModalOpen" x-transition.opacity
                class="fixed inset-0 bg-brand-navy/80 backdrop-blur-sm transition-opacity"
                @click="aboutModalOpen = false"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div x-show="aboutModalOpen" x-transition.scale.origin.bottom
                class="inline-block align-bottom bg-brand-cream rounded-3xl text-right overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full border border-brand-gold/20"
                @click.away="aboutModalOpen = false">
                <div class="px-6 py-6 pb-8">
                    <div class="flex justify-between items-center mb-5 border-b border-brand-gold/10 pb-4">
                        <button @click="aboutModalOpen = false"
                            class="text-gray-400 hover:text-red-500 transition-colors bg-white rounded-full p-1 shadow-sm focus:outline-none">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                        <h3 class="text-xl leading-6 font-black text-brand-navy flex items-center gap-2"
                            id="modal-title">
                            عن متجر رِواء <span class="text-2xl">🍯</span>
                        </h3>
                    </div>

                    <div class="mt-2 space-y-4">
                        <p class="text-sm text-gray-700 leading-relaxed font-bold">
                            نحن في متجر رِواء نضع الجودة والأصالة على رأس أولوياتنا. نفخر بتقديم أعسال بلدية
                            طبيعية 100% قُطفت بعناية فائقة وتُعبأ وفق أعلى معايير الجودة لتصل إليكم محتفظة بكامل فوائدها
                            وخصائصها الطبيعية.
                        </p>
                        <p class="text-sm text-gray-700 leading-relaxed font-bold">
                            كل قطرة عسل لدينا هي نتاج جهود مستمرة واهتمام دقيق بكل التفاصيل لنقدم لكم ما يليق بثقتكم.
                        </p>
                    </div>

                    <div class="mt-8">
                        <button @click="aboutModalOpen = false"
                            class="w-full inline-flex justify-center rounded-xl bg-brand-gold pt-3 pb-2.5 px-4 text-brand-navy hover:bg-brand-gold-light hover:text-brand-navy font-black text-sm transition shadow-lg shadow-brand-gold/20 focus:outline-none">
                            حسناً، فهمت
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-chat-widget />

    <!-- Cart Sidebar Drawer (Modern UI) -->
    <div x-show="cartOpen" class="fixed inset-0 z-[140] overflow-hidden" style="display: none;" x-cloak>
        <div class="absolute inset-0 bg-brand-navy/60 backdrop-blur-sm transition-opacity" @click="cartOpen = false"
            x-show="cartOpen" x-transition.opacity></div>

        <div class="absolute inset-y-0 left-0 max-w-full flex">
            <div x-show="cartOpen" x-transition:enter="transform transition ease-in-out duration-500"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transform transition ease-in-out duration-500"
                x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                class="w-screen max-w-md bg-white shadow-2xl flex flex-col pt-6 pointer-events-auto z-[150]">

                <div class="px-6 pb-6 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-brand-navy flex items-center gap-2">
                        <svg class="w-6 h-6 text-brand-gold" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        سلة التسوق
                    </h2>
                    <button @click="cartOpen = false"
                        class="p-2 text-gray-400 hover:text-brand-navy transition-colors bg-brand-cream rounded-full">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="flex-grow overflow-y-auto p-6 space-y-6 scrollbar-hide">
                    @if (session('cart') && count(session('cart')) > 0)
                        @foreach (session('cart') as $id => $details)
                            <div class="flex gap-4 group animate-fade-in-up">
                                <div
                                    class="w-20 h-20 bg-brand-cream rounded-2xl overflow-hidden shrink-0 border border-brand-gold/5">
                                    <img src="{{ !empty($details['image_url']) ? (Str::startsWith($details['image_url'], ['http', '/']) ? $details['image_url'] : asset('storage/' . $details['image_url'])) : asset('images/jar-plain.png') }}"
                                        loading="lazy"
                                        class="w-full h-full object-contain bg-white p-1 group-hover:scale-110 transition-transform duration-500">
                                </div>
                                <div class="flex-grow">
                                    <h3 class="font-bold text-brand-navy text-sm mb-1">{{ $details['name'] }}</h3>
                                    <p class="text-xs text-brand-gold font-bold mb-2">{{ $details['quantity'] }} ×
                                        {{ number_format($details['price']) }} ر.س</p>
                                    <div class="flex items-center gap-2 text-xs">
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit"
                                                class="text-red-400 hover:text-red-600 transition-colors">إزالة</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="h-full flex flex-col items-center justify-center text-center">
                            <div class="w-24 h-24 bg-brand-cream rounded-full flex items-center justify-center mb-4">
                                <span class="text-5xl">🛍️</span>
                            </div>
                            <h3 class="text-xl font-bold text-brand-navy mb-2">سلتك فارغة حالياً</h3>
                            <p class="text-gray-400 text-sm mb-6">اكتشف أجود أنواع العسل وأضف ما يعجبك هنا</p>
                            <a href="/"
                                class="bg-brand-navy text-brand-gold px-8 py-3 rounded-xl font-bold hover:bg-brand-gold hover:text-brand-navy transition-all"
                                @click="cartOpen = false">ابدأ التسوق</a>
                        </div>
                    @endif
                </div>

                @if (session('cart') && count(session('cart')) > 0)
                    <div class="p-6 bg-brand-cream border-t border-brand-gold/10">
                        <div class="flex items-center justify-between mb-6">
                            <span class="text-gray-500 font-bold">الإجمالي التقريبي:</span>
                            @php
                                $total = 0;
                                foreach ((array) session('cart') as $id => $details) {
                                    $total += $details['price'] * $details['quantity'];
                                }
                            @endphp
                            <span class="text-2xl font-black text-brand-navy">{{ number_format($total) }} ر.س</span>
                        </div>
                        <div class="grid grid-cols-1 gap-3">
                            <a href="{{ route('checkout.index') }}"
                                class="w-full bg-brand-navy text-brand-gold hover:bg-brand-gold hover:text-brand-navy font-black py-4 rounded-xl shadow-xl transition-all text-center">إتمام
                                الطلب</a>
                            <a href="{{ route('cart.index') }}"
                                class="w-full bg-white text-brand-navy border border-brand-navy/10 hover:bg-brand-cream font-bold py-3 rounded-xl transition-all text-center text-sm">عرض
                                السلة بالتفصيل</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

</body>

</html>
