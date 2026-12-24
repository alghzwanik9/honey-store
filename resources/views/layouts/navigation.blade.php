<nav x-data="{ open: false }" class="bg-brand-navy border-b border-white/10 sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-4 sm:gap-8">
                <!-- Hamburger (Start) -->
                <div class="flex items-center sm:hidden">
                    <button type="button" @click="open = ! open"
                        aria-label="تبديل القائمة"
                        :aria-expanded="open.toString()"
                        class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-xl text-slate-200 hover:text-white hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold transition-colors">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <img src="/images/logo.png" alt="متجر رِواء" class="block h-10 md:h-12 w-auto object-contain">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex items-center gap-6 h-full">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="h-full">
                        {{ __('لوحة التحكم') }}
                    </x-nav-link>
                    <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')" class="h-full">
                        {{ __('طلباتي') }}
                    </x-nav-link>
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')" class="h-full">
                        {{ __('المتجر') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex items-center gap-2 min-h-[40px] px-3.5 py-2 border border-white/15 text-sm font-medium rounded-xl text-white bg-brand-navy-light hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold transition-colors">
                            <span class="truncate max-w-[140px]">{{ Auth::user()->name }}</span>
                            <svg class="fill-current h-4 w-4 text-slate-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('الملف الشخصي') }}
                        </x-dropdown-link>

                        <x-dropdown-link :href="route('orders.index')">
                            {{ __('طلباتي') }}
                        </x-dropdown-link>

                        <div class="border-t border-slate-100 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full px-4 py-2.5 text-start text-sm leading-5 text-rose-700 hover:bg-rose-50 focus-visible:outline-none focus-visible:bg-rose-50 transition-colors">
                                {{ __('تسجيل الخروج') }}
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-white/10 bg-brand-navy">
        <div class="px-3 pt-3 pb-2 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('لوحة التحكم') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                {{ __('طلباتي') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                {{ __('العودة للمتجر') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="url('/?category=offers')">
                {{ __('العروض') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="url('/?category=beeswax')">
                {{ __('شمع العسل') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-3 pb-4 px-3 border-t border-white/10">
            <div class="px-3 mb-3">
                <div class="font-medium text-sm text-white">{{ Auth::user()->name }}</div>
                <div class="text-xs text-slate-300 mt-0.5"><span dir="ltr" class="inline-block whitespace-nowrap font-mono">{{ Auth::user()->email }}</span></div>
            </div>

            <div class="space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    {{ __('الملف الشخصي') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="block w-full ps-3 pe-4 py-2.5 text-start text-sm font-medium text-rose-300 hover:text-white hover:bg-rose-500/20 rounded-lg transition-colors">
                        {{ __('تسجيل الخروج') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
