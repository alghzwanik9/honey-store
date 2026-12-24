@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2.5 border-s-4 border-brand-gold text-start text-sm font-semibold text-brand-gold-light bg-white/10 focus-visible:outline-none transition-colors duration-150 rounded-e-lg'
            : 'block w-full ps-3 pe-4 py-2.5 border-s-4 border-transparent text-start text-sm font-medium text-slate-200 hover:text-white hover:bg-white/5 hover:border-brand-gold/40 focus-visible:outline-none transition-colors duration-150 rounded-e-lg';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
