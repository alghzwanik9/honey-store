<x-app-layout title="لوحة التحكم">
    <x-slot name="header">
        <h1 class="font-bold text-xl sm:text-2xl text-brand-navy">لوحة التحكم</h1>
    </x-slot>

    <div class="py-8 sm:py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8" dir="rtl">
            <div class="surface-card p-8 sm:p-10 mb-6 flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="text-center sm:text-start">
                    <h2 class="text-2xl font-bold text-brand-navy mb-2">مرحباً بك، {{ Auth::user()->name }}</h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                        من هنا يمكنك متابعة طلباتك، تحميل فواتيرك، وتحديث بيانات حسابك في متجر رِواء.
                    </p>
                </div>
                <a href="/"
                    class="shrink-0 inline-flex items-center justify-center gap-2 min-h-[48px] px-6 bg-brand-navy text-white hover:bg-brand-navy-light font-semibold text-sm rounded-xl transition-colors">
                    <span>تسوق الآن</span>
                    <svg class="w-4 h-4 text-brand-gold-light" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <a href="{{ route('orders.index') }}"
                    class="surface-card p-6 hover:border-slate-300 hover:shadow-calm-md transition-all group">
                    <div class="w-10 h-10 rounded-xl bg-brand-cream border border-slate-200 flex items-center justify-center text-brand-gold-dark mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-brand-navy group-hover:text-brand-gold-text transition-colors">طلباتي وفواتيري</h3>
                    <p class="text-sm text-slate-600 mt-1">تتبع حالة الطلبات وحمّل الفواتير الإلكترونية.</p>
                </a>

                <a href="{{ route('profile.edit') }}"
                    class="surface-card p-6 hover:border-slate-300 hover:shadow-calm-md transition-all group">
                    <div class="w-10 h-10 rounded-xl bg-brand-cream border border-slate-200 flex items-center justify-center text-brand-gold-dark mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-brand-navy group-hover:text-brand-gold-text transition-colors">الملف الشخصي</h3>
                    <p class="text-sm text-slate-600 mt-1">تحديث الاسم، رقم الجوال، البريد الإلكتروني، وكلمة المرور.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
