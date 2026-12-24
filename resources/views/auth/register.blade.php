<x-guest-layout title="إنشاء حساب جديد">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-brand-navy">إنشاء حساب جديد</h1>
        <p class="text-sm text-slate-600 mt-1">أنشئ حسابك لحفظ بيانات التوصيل ومتابعة طلباتك بسهولة.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('الاسم')" />
            <x-text-input id="name" class="mt-1" type="text" name="name"
                :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" dir="ltr" class="mt-1 text-end font-mono"
                type="email" name="email" :value="old('email')"
                required autocomplete="username" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('كلمة المرور')" />
            <x-password-input id="password" name="password"
                required autocomplete="new-password" aria-describedby="register-password-hint" />
            <p id="register-password-hint" class="mt-1.5 text-xs text-slate-600 leading-relaxed">
                {{ __('يجب أن تتكون كلمة المرور من 10 أحرف على الأقل وتشمل حروفاً كبيرة وصغيرة وأرقاماً.') }}
            </p>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" />
            <x-password-input id="password_confirmation"
                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full py-3 mt-2">
            {{ __('تسجيل جديد') }}
        </x-primary-button>

        <div class="pt-4 border-t border-slate-100 text-center text-sm text-slate-600">
            <span>{{ __('مسجل مسبقاً؟') }}</span>
            <a class="font-semibold text-brand-gold-text hover:text-brand-navy transition-colors ms-1"
                href="{{ route('login') }}">
                {{ __('تسجيل الدخول') }}
            </a>
        </div>
    </form>
</x-guest-layout>
