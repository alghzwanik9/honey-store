<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" class="block mt-1 w-full text-black bg-white"
                style="color: #000000 !important; background-color: #ffffff !important;"
                type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('كلمة المرور الجديدة')" />
            <x-password-input id="password" name="password" required autocomplete="new-password" aria-describedby="reset-password-hint" />
            <p id="reset-password-hint" class="mt-1.5 text-xs text-gray-300">
                {{ __('يجب أن تتكون كلمة المرور من 10 أحرف على الأقل وتشمل حروفاً كبيرة وصغيرة وأرقاماً.') }}
            </p>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" />
            <x-password-input id="password_confirmation" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-primary-button>
                {{ __('إعادة تعيين كلمة المرور') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
