<section>
    <header class="mb-6">
        <h2 class="text-lg font-semibold text-brand-navy">معلومات الملف الشخصي</h2>
        <p class="mt-1 text-sm text-slate-600">
            قم بتحديث اسمك ورقم جوالك وبريدك الإلكتروني.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="الاسم" />
            <x-text-input id="name" name="name" type="text" class="block w-full"
                :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="phone" value="رقم الجوال" />
            <x-text-input id="phone" name="phone" type="tel" dir="ltr" inputmode="tel"
                class="block w-full font-mono text-right"
                :value="old('phone', $user->phone)" autocomplete="tel" placeholder="05xxxxxxxx" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="email" value="البريد الإلكتروني" />
            <x-text-input id="email" name="email" type="email" dir="ltr"
                class="block w-full font-mono text-right"
                :value="old('email', $user->email)" required autocomplete="username" autocorrect="off" autocapitalize="none" spellcheck="false" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-3 rounded-xl bg-amber-50 border border-amber-200/80 text-sm text-amber-900">
                    <p>
                        بريدك الإلكتروني غير مفعّل.
                        <button form="send-verification" class="underline font-medium text-amber-950 hover:text-brand-navy transition-colors ms-1">
                            اضغط هنا لإعادة إرسال رابط التفعيل.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-emerald-800">
                            تم إرسال رابط تفعيل جديد إلى بريدك الإلكتروني.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>حفظ التغييرات</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p role="status" x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="badge-soft-success">
                    تم الحفظ بنجاح
                </p>
            @endif
        </div>
    </form>
</section>
