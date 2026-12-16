<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('الاسم')" />
            <x-text-input id="name" class="block mt-1 w-full text-black bg-white"
                style="color: #000000 !important; background-color: #ffffff !important;" type="text" name="name"
                :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="block mt-1 w-full text-black bg-white"
                style="color: #000000 !important; background-color: #ffffff !important;" type="email" name="email"
                :value="old('email')" required autocomplete="username" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('كلمة المرور')" />
            <x-password-input id="password" name="password"
                required autocomplete="new-password" aria-describedby="register-password-hint" />
            <p id="register-password-hint" class="mt-1.5 text-xs text-gray-300">
                {{ __('يجب أن تتكون كلمة المرور من 10 أحرف على الأقل وتشمل حروفاً كبيرة وصغيرة وأرقاماً.') }}
            </p>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" />
            <x-password-input id="password_confirmation"
                name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6 gap-6">
            <a class="text-sm text-gray-400 hover:text-brand-gold transition-colors font-medium underline"
                href="{{ route('login') }}">
                {{ __('مسجل مسبقاً؟') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('تسجيل جديد') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
