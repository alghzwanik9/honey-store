@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-brand-gold text-sm font-semibold leading-5 text-white focus-visible:outline-none transition-colors duration-150'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-slate-300 hover:text-white hover:border-brand-gold/50 focus-visible:outline-none focus-visible:text-white focus-visible:border-brand-gold transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
