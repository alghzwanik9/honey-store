<section>
    <header>
        <h2 class="text-lg font-bold text-brand-navy">
            {{ __('معلومات الملف الشخصي') }}
        </h2>

        <p class="mt-1 text-sm text-slate-600 leading-relaxed">
            {{ __('حدّث معلومات ملفك الشخصي ورقم الجوال وعنوان بريدك الإلكتروني.') }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('الاسم')" />
            <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="phone" :value="__('رقم الجوال')" />
            <x-text-input id="phone" name="phone" type="tel" dir="ltr" inputmode="tel" class="mt-1 text-end font-mono"
                :value="old('phone', $user->phone)" autocomplete="tel" placeholder="055xxxxxxx" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" name="email" type="email" dir="ltr" class="mt-1 text-end font-mono"
                :value="old('email', $user->email)" required autocomplete="username" autocapitalize="none" spellcheck="false" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 space-y-2">
                    <p class="text-sm text-slate-700">
                        {{ __('بريدك الإلكتروني غير مفعل.') }}

                        <button form="send-verification" class="underline underline-offset-4 text-sm text-brand-gold-text hover:text-brand-navy font-medium transition-colors cursor-pointer">
                            {{ __('اضغط هنا لإعادة إرسال رابط التفعيل.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="alert-pastel-success text-xs font-medium">
                            {{ __('تم إرسال رابط تفعيل جديد إلى بريدك الإلكتروني.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-1">
            <x-primary-button>{{ __('حفظ') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-emerald-700">
                    {{ __('تم الحفظ.') }}
                </p>
            @endif
        </div>
    </form>
</section>
