@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'font-medium text-sm text-emerald-300 bg-emerald-950/60 border border-emerald-500/30 rounded-xl px-4 py-3']) }}>
        {{ $status }}
    </div>
@endif
