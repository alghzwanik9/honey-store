@props(['value', 'dark' => false])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm mb-1.5 leading-snug ' . ($dark ? 'text-slate-100' : 'text-slate-800')]) }}>
    {{ $value ?? $slot }}
</label>
