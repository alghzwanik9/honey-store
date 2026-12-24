<x-guest-layout title="تأكيد كلمة المرور">
    <h1 class="text-xl font-bold text-white mb-2">تأكيد كلمة المرور</h1>
    <p class="mb-6 text-sm text-slate-300 leading-relaxed">
        هذه منطقة آمنة. يرجى تأكيد كلمة المرور قبل المتابعة.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="كلمة المرور" :dark="true" />
            <x-text-input id="password" class="block w-full" type="password" name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <button type="submit"
            class="w-full min-h-[48px] bg-brand-gold text-brand-navy hover:bg-brand-gold-light font-semibold text-sm rounded-xl transition-colors">
            تأكيد
        </button>
    </form>
</x-guest-layout>
