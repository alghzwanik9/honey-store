<section class="space-y-5">
    <header>
        <h2 class="text-lg font-bold text-rose-800">
            {{ __('حذف الحساب') }}
        </h2>

        <p class="mt-1 text-sm text-slate-600 leading-relaxed">
            {{ __('بمجرد حذف حسابك، سيتم حذف جميع موارده وبياناته نهائياً. قبل الحذف، يرجى الاحتفاظ بأي بيانات أو فواتير ترغب في الرجوع إليها.') }}
        </p>
    </header>

    <x-danger-button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('حذف الحساب') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 space-y-5 text-start" dir="rtl">
            @csrf
            @method('delete')

            <div>
                <h2 class="text-lg font-bold text-brand-navy">
                    {{ __('هل أنت متأكد أنك تريد حذف حسابك؟') }}
                </h2>

                <p class="mt-1.5 text-sm text-slate-600 leading-relaxed">
                    {{ __('بمجرد حذف حسابك، سيتم حذف جميع موارده وبياناته نهائياً. يرجى إدخال كلمة المرور لتأكيد رغبتك في الحذف الدائم.') }}
                </p>
            </div>

            <div>
                <x-input-label for="delete_account_password" :value="__('كلمة المرور')" class="sr-only" />
                <x-password-input
                    id="delete_account_password"
                    name="password"
                    placeholder="{{ __('كلمة المرور') }}"
                    autocomplete="current-password"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('إلغاء') }}
                </x-secondary-button>

                <x-danger-button>
                    {{ __('حذف الحساب') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
