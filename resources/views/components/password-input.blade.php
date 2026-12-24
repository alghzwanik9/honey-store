@props(['disabled' => false])

<div class="relative mt-1" x-data="{ show: false }">
    <input
        @disabled($disabled)
        type="password"
        x-bind:type="show ? 'text' : 'password'"
        {{ $attributes->merge([
            'class' => 'block w-full bg-white text-brand-navy placeholder:text-slate-400 border-slate-300 rounded-xl px-4 py-2.5 pe-11 text-sm shadow-xs focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/25 disabled:bg-slate-100 disabled:text-slate-500 transition-colors duration-150',
        ]) }}
    >

    <button
        type="button"
        x-on:click="show = ! show"
        aria-pressed="false"
        x-bind:aria-pressed="show.toString()"
        aria-label="{{ __('إظهار كلمة المرور') }}"
        x-bind:aria-label="show ? @js(__('إخفاء كلمة المرور')) : @js(__('إظهار كلمة المرور'))"
        title="{{ __('إظهار كلمة المرور') }}"
        x-bind:title="show ? @js(__('إخفاء كلمة المرور')) : @js(__('إظهار كلمة المرور'))"
        class="absolute inset-y-0 end-0 flex items-center justify-center min-w-[44px] px-3 text-slate-500 hover:text-brand-navy focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-brand-gold rounded-e-xl transition-colors"
    >
        <svg x-show="! show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
        <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
        </svg>
    </button>
</div>
