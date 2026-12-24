<section>
    <header class="mb-6">
        <h2 class="text-lg font-semibold text-brand-navy">تحديث كلمة المرور</h2>
        <p class="mt-1 text-sm text-slate-600">
            تأكد من استخدام كلمة مرور طويلة وفريدة للحفاظ على أمان حسابك.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" value="كلمة المرور الحالية" />
            <x-text-input id="update_password_current_password" name="current_password" type="password"
                class="block w-full" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" value="كلمة المرور الجديدة" />
            <x-text-input id="update_password_password" name="password" type="password"
                class="block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" value="تأكيد كلمة المرور الجديدة" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                class="block w-full" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>تحديث كلمة المرور</x-primary-button>

            @if (session('status') === 'password-updated')
                <p role="status" x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="badge-soft-success">
                    تم التحديث بنجاح
                </p>
            @endif
        </div>
    </form>
</section>
