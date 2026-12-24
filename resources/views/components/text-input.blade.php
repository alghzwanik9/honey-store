@props(['disabled' => false])

<input @disabled($disabled)
    {{ $attributes->merge(['class' => 'block w-full bg-white text-brand-navy placeholder:text-slate-400 border-slate-300 rounded-xl px-4 py-2.5 text-sm shadow-xs focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/25 disabled:bg-slate-100 disabled:text-slate-500 transition-colors duration-150']) }}>
