<x-guest-layout title="تأكيد كلمة المرور">
    <div class="mb-5">
        <h1 class="text-xl font-bold text-brand-navy">تأكيد كلمة المرور</h1>
        <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
            هذه منطقة آمنة في الحساب. يرجى تأكيد كلمة المرور قبل المتابعة.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="password" :value="__('كلمة المرور')" />
            <x-password-input id="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <x-primary-button class="w-full py-3">
            {{ __('تأكيد') }}
        </x-primary-button>
    </form>
</x-guest-layout>
