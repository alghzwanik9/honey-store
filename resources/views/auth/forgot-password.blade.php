<x-guest-layout title="استعادة كلمة المرور">
    <div class="mb-5">
        <h1 class="text-xl font-bold text-brand-navy">استعادة كلمة المرور</h1>
        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
            {{ __('نسيت كلمة المرور؟ أدخل بريدك الإلكتروني وسنرسل لك رابطاً لاختيار كلمة مرور جديدة.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" dir="ltr" class="mt-1 text-end font-mono"
                type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <x-primary-button class="w-full py-3">
            {{ __('إرسال رابط استعادة كلمة المرور') }}
        </x-primary-button>

        <div class="pt-4 border-t border-slate-100 text-center">
            <a class="text-sm text-slate-600 hover:text-brand-navy font-medium underline underline-offset-4 transition-colors"
                href="{{ route('login') }}">
                {{ __('العودة لتسجيل الدخول') }}
            </a>
        </div>
    </form>
</x-guest-layout>
