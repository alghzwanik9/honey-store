<x-guest-layout>
    <div class="mb-4 text-sm text-gray-300 leading-relaxed">
        {{ __('نسيت كلمة المرور؟ لا مشكلة. فقط أخبرنا بعنوان بريدك الإلكتروني وسنرسل لك رابط إعادة تعيين كلمة المرور الذي سيسمح لك باختيار كلمة مرور جديدة.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="block mt-1 w-full text-black bg-white"
                style="color: #000000 !important; background-color: #ffffff !important;"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mt-6 gap-4">
            <a class="text-sm text-gray-300 hover:text-brand-gold transition-colors font-medium underline"
                href="{{ route('login') }}">
                {{ __('العودة لتسجيل الدخول') }}
            </a>

            <x-primary-button>
                {{ __('إرسال رابط استعادة كلمة المرور') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
