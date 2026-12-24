<x-guest-layout title="إنشاء حساب جديد">
    <h1 class="text-xl font-bold text-white mb-1">إنشاء حساب جديد</h1>
    <p class="text-sm text-slate-300 mb-6">سجّل الآن لتسهيل الطلب وتتبع شحناتك.</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="الاسم الكامل" :dark="true" />
            <x-text-input id="name" class="block w-full" type="text" name="name"
                :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" :dark="true" />
            <x-text-input id="email" class="block w-full text-right font-mono text-sm" dir="ltr"
                type="email" name="email" :value="old('email')"
                required autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="كلمة المرور" :dark="true" />
            <x-text-input id="password" class="block w-full" type="password" name="password"
                required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="تأكيد كلمة المرور" :dark="true" />
            <x-text-input id="password_confirmation" class="block w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit"
            class="w-full min-h-[48px] bg-brand-gold text-brand-navy hover:bg-brand-gold-light font-semibold text-sm rounded-xl transition-colors mt-2">
            إنشاء الحساب
        </button>

        <div class="pt-5 border-t border-white/10 text-center text-sm text-slate-300">
            <span>لديك حساب بالفعل؟</span>
            <a class="font-semibold text-brand-gold-light hover:underline ms-1"
                href="{{ route('login') }}">
                تسجيل الدخول
            </a>
        </div>
    </form>
</x-guest-layout>
