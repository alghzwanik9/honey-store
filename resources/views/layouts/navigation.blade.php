<nav x-data="{ open: false }" class="bg-brand-navy border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="flex items-center sm:hidden me-2">
                    <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-label="فتح القائمة"
                        class="inline-flex items-center justify-center p-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-colors">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <img src="/images/logo.png" alt="متجر رِواء" class="block h-10 md:h-11 w-auto object-contain">
                    </a>
                </div>

                <div class="hidden sm:ms-8 sm:flex sm:items-stretch sm:gap-6 h-full">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('لوحة التحكم') }}
                    </x-nav-link>
                    <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                        {{ __('طلباتي') }}
                    </x-nav-link>
                    <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                        {{ __('المتجر') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button"
                            class="inline-flex items-center gap-2 px-3.5 py-2 border border-white/15 text-sm font-medium rounded-xl text-slate-100 bg-white/10 hover:bg-white/15 transition-colors cursor-pointer">
                            <span>{{ Auth::user()->name }}</span>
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

                        @if ((bool) (Auth::user()->getAttributes()['is_admin'] ?? false))
                            <x-dropdown-link :href="url('/'.config('store.admin_path', 'admin'))">
                                {{ __('لوحة الإدارة') }}
                            </x-dropdown-link>
                        @endif

                        <div class="border-t border-slate-100 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="block w-full px-4 py-2.5 text-start text-sm leading-5 text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                                {{ __('تسجيل الخروج') }}
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-white/10 bg-brand-navy-light">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('لوحة التحكم') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.*')">
                {{ __('طلباتي') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link href="/?category=offers" :active="request()->query('category') === 'offers'">
                {{ __('العروض') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link href="/?category=beeswax" :active="request()->query('category') === 'beeswax'">
                {{ __('شمع العسل') }}
            </x-responsive-nav-link>

            @if (($honeyCategories ?? collect())->isNotEmpty())
                <div class="border-t border-white/10 mt-2 pt-2">
                    <div class="px-4 py-1 text-xs font-medium text-slate-400">{{ __('أنواع العسل') }}</div>
                    @foreach ($honeyCategories as $category)
                        <x-responsive-nav-link href="/?category={{ $category->slug }}" :active="request()->query('category') === $category->slug">
                            {{ $category->name }}
                        </x-responsive-nav-link>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="pt-4 pb-3 border-t border-white/10">
            <div class="px-4 space-y-0.5">
                <div class="font-medium text-sm text-white">{{ Auth::user()->name }}</div>
                <div dir="ltr" class="ltr-data text-xs text-slate-300">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('الملف الشخصي') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('orders.index')">
                    {{ __('طلباتي') }}
                </x-responsive-nav-link>

                @if ((bool) (Auth::user()->getAttributes()['is_admin'] ?? false))
                    <x-responsive-nav-link :href="url('/'.config('store.admin_path', 'admin'))">
                        {{ __('لوحة الإدارة') }}
                    </x-responsive-nav-link>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="block w-full ps-4 pe-4 py-2.5 border-s-4 border-transparent text-start text-sm font-medium text-rose-300 hover:bg-rose-500/15 transition-colors">
                        {{ __('تسجيل الخروج') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
