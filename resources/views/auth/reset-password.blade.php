<x-guest-layout title="إعادة تعيين كلمة المرور">
    <h1 class="text-xl font-bold text-white mb-2">إعادة تعيين كلمة المرور</h1>
    <p class="mb-6 text-sm text-slate-300 leading-relaxed">اختر كلمة مرور جديدة قوية لحسابك.</p>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" :dark="true" />
            <x-text-input id="email" class="block w-full text-right font-mono text-sm" dir="ltr"
                type="email" name="email" :value="old('email', $request->email)"
                required autofocus autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="كلمة المرور الجديدة" :dark="true" />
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
            class="w-full min-h-[48px] bg-brand-gold text-brand-navy hover:bg-brand-gold-light font-semibold text-sm rounded-xl transition-colors">
            حفظ كلمة المرور الجديدة
        </button>
    </form>
</x-guest-layout>
