@props(['value', 'dark' => false])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium mb-1.5 ' . ($dark ? 'text-slate-200' : 'text-slate-800')]) }}>
    {{ $value ?? $slot }}
</label>
