<x-guest-layout title="تسجيل الدخول">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-brand-navy">تسجيل الدخول</h1>
        <p class="text-sm text-slate-600 mt-1">أدخل بيانات حسابك لمتابعة طلباتك.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" dir="ltr" class="mt-1 text-end font-mono"
                type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('كلمة المرور')" />
            <x-password-input id="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox"
                    class="rounded border-slate-300 text-brand-navy focus:ring-brand-gold"
                    name="remember">
                <span class="text-sm text-slate-700">{{ __('تذكرني') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-brand-gold-text hover:text-brand-navy font-medium underline underline-offset-4 transition-colors"
                    href="{{ route('password.request') }}">
                    {{ __('نسيت كلمة المرور؟') }}
                </a>
            @endif
        </div>

        <x-primary-button class="w-full py-3">
            {{ __('تسجيل الدخول') }}
        </x-primary-button>

        <div class="pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
            <span>{{ __('ليس لديك حساب؟') }}</span>
            <a class="font-semibold text-brand-gold-text hover:text-brand-navy transition-colors ms-1"
                href="{{ route('register') }}">
                {{ __('إنشاء حساب جديد') }}
            </a>
        </div>
    </form>
</x-guest-layout>
