@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-4 pe-4 py-2.5 border-s-4 border-brand-gold text-start text-sm font-medium text-brand-gold-light bg-white/10 focus-visible:outline-none transition-colors duration-150'
            : 'block w-full ps-4 pe-4 py-2.5 border-s-4 border-transparent text-start text-sm font-medium text-slate-200 hover:text-white hover:bg-white/5 hover:border-slate-500 focus-visible:outline-none transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
