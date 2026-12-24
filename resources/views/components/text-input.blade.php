@props(['disabled' => false])

<input @disabled($disabled)
    {{ $attributes->merge([
        'class' => 'bg-white text-slate-900 placeholder:text-slate-400 border border-slate-300 rounded-xl min-h-[48px] px-4 py-2.5 text-base sm:text-sm leading-relaxed focus:border-brand-gold-dark focus:ring-2 focus:ring-brand-gold/25 transition-colors duration-150 disabled:bg-slate-100 disabled:text-slate-500 disabled:cursor-not-allowed'
    ]) }}>
