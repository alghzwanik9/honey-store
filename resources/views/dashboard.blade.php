<x-app-layout title="لوحة التحكم">
    <x-slot name="header">
        <h1 class="font-bold text-xl text-brand-navy leading-tight">
            {{ __('مرحباً بك، ') . Auth::user()->name }}
        </h1>
    </x-slot>

    <div class="py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6" dir="rtl">
            <div class="surface-card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="space-y-1.5">
                    <h2 class="text-xl sm:text-2xl font-bold text-brand-navy">{{ __('لوحة حسابك في متجر رِواء') }}</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ __('تابع طلباتك الحالية، حمّل فواتيرك، وحدّث بيانات حسابك بسهولة من مكان واحد.') }}
                    </p>
                </div>
                <a href="{{ route('home') }}"
                    class="inline-flex items-center justify-center gap-2 bg-brand-navy text-white hover:bg-brand-navy-light font-medium text-sm px-6 py-3 rounded-xl transition-colors shrink-0">
                    <span>{{ __('تسوق الآن') }}</span>
                    <svg class="w-4 h-4 text-brand-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                <a href="{{ route('orders.index') }}"
                    class="surface-card p-6 hover:shadow-calm-md hover:border-slate-300/80 transition-all group space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-brand-cream border border-slate-200/80 flex items-center justify-center text-brand-gold-text">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-brand-navy group-hover:text-brand-gold-text transition-colors">طلباتي</h3>
                    <p class="text-sm text-slate-600">استعرض حالة طلباتك وتابعها عبر واتساب أو حمّل الفواتير.</p>
                </a>

                <a href="{{ route('profile.edit') }}"
                    class="surface-card p-6 hover:shadow-calm-md hover:border-slate-300/80 transition-all group space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-brand-cream border border-slate-200/80 flex items-center justify-center text-brand-gold-text">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-brand-navy group-hover:text-brand-gold-text transition-colors">الملف الشخصي</h3>
                    <p class="text-sm text-slate-600">تعديل الاسم ورقم الجوال والبريد الإلكتروني وكلمة المرور.</p>
                </a>

                @if ((bool) (Auth::user()->getAttributes()['is_admin'] ?? false))
                    <a href="{{ url('/'.config('store.admin_path', 'admin')) }}"
                        class="surface-card p-6 hover:shadow-calm-md hover:border-brand-gold/50 transition-all group space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-brand-navy text-brand-gold-light flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-brand-navy group-hover:text-brand-gold-text transition-colors">لوحة الإدارة</h3>
                        <p class="text-sm text-slate-600">إدارة المنتجات والتصنيفات والطلبات وإعدادات المتجر.</p>
                    </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
