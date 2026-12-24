<x-guest-layout title="إعادة تعيين كلمة المرور">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-brand-navy">إعادة تعيين كلمة المرور</h1>
        <p class="text-sm text-slate-600 mt-1">اختر كلمة مرور جديدة قوية لحسابك.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" dir="ltr" class="mt-1 text-end font-mono"
                type="email" name="email" :value="old('email', $request->email)"
                required autofocus autocomplete="username" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('كلمة المرور الجديدة')" />
            <x-password-input id="password" name="password" required autocomplete="new-password" aria-describedby="reset-password-hint" />
            <p id="reset-password-hint" class="mt-1.5 text-xs text-slate-600 leading-relaxed">
                {{ __('يجب أن تتكون كلمة المرور من 10 أحرف على الأقل وتشمل حروفاً كبيرة وصغيرة وأرقاماً.') }}
            </p>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('تأكيد كلمة المرور')" />
            <x-password-input id="password_confirmation" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <x-primary-button class="w-full py-3 mt-2">
            {{ __('إعادة تعيين كلمة المرور') }}
        </x-primary-button>
    </form>
</x-guest-layout>
