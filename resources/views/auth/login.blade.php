<x-guest-layout title="تسجيل الدخول">
    <h1 class="text-xl font-bold text-white mb-1">تسجيل الدخول</h1>
    <p class="text-sm text-slate-300 mb-6">مرحباً بعودتك إلى متجر رِواء.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" :dark="true" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" :dark="true" />
            <x-text-input id="email" class="block w-full text-right font-mono text-sm" dir="ltr"
                type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <x-input-label for="password" value="كلمة المرور" :dark="true" class="!mb-0" />
                @if (Route::has('password.request'))
                    <a class="text-xs text-brand-gold-light hover:underline transition-colors"
                        href="{{ route('password.request') }}">
                        نسيت كلمة المرور؟
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="block w-full" type="password" name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox"
                    class="w-4 h-4 rounded border-slate-400 text-brand-gold focus:ring-brand-gold focus:ring-offset-brand-navy-light"
                    name="remember">
                <span class="text-sm text-slate-200">تذكرني</span>
            </label>
        </div>

        <button type="submit"
            class="w-full min-h-[48px] bg-brand-gold text-brand-navy hover:bg-brand-gold-light font-semibold text-sm rounded-xl transition-colors mt-2">
            تسجيل الدخول
        </button>

        <div class="pt-5 border-t border-white/10 text-center text-sm text-slate-300">
            <span>ليس لديك حساب؟</span>
            <a class="font-semibold text-brand-gold-light hover:underline ms-1"
                href="{{ route('register') }}">
                إنشاء حساب جديد
            </a>
        </div>
    </form>
</x-guest-layout>
