<x-guest-layout title="استعادة كلمة المرور">
    <h1 class="text-xl font-bold text-white mb-2">استعادة كلمة المرور</h1>
    <p class="mb-6 text-sm text-slate-300 leading-relaxed">
        أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة المرور الخاصة بحسابك.
    </p>

    <x-auth-session-status class="mb-4" :status="session('status')" :dark="true" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" :dark="true" />
            <x-text-input id="email" class="block w-full text-right font-mono text-sm" dir="ltr"
                type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <button type="submit"
            class="w-full min-h-[48px] bg-brand-gold text-brand-navy hover:bg-brand-gold-light font-semibold text-sm rounded-xl transition-colors">
            إرسال رابط الاستعادة
        </button>

        <div class="pt-4 border-t border-white/10 text-center">
            <a href="{{ route('login') }}" class="text-sm text-slate-300 hover:text-brand-gold-light transition-colors">
                العودة إلى تسجيل الدخول
            </a>
        </div>
    </form>
</x-guest-layout>
