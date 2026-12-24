<section class="space-y-4">
    <header>
        <h2 class="text-lg font-semibold text-rose-900">حذف الحساب</h2>
        <p class="mt-1 text-sm text-slate-600 leading-relaxed">
            بمجرد حذف حسابك، سيتم حذف جميع بياناته نهائياً. يرجى الاحتفاظ بأي معلومات أو فواتير مهمة قبل المتابعة.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        حذف الحساب
    </x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 text-start" dir="rtl">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold text-brand-navy">
                هل أنت متأكد من حذف حسابك؟
            </h2>

            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                هذا الإجراء نهائي ولا يمكن التراجع عنه. أدخل كلمة المرور لتأكيد رغبتك في حذف الحساب بشكل دائم.
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="كلمة المرور" />
                <x-text-input id="password" name="password" type="password"
                    class="block w-full" placeholder="أدخل كلمة المرور للتأكيد" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <x-secondary-button x-on:click="$dispatch('close')">
                    إلغاء
                </x-secondary-button>

                <x-danger-button>
                    تأكيد حذف الحساب
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
