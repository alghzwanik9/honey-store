@props(['status', 'dark' => false])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'flex items-start gap-2 rounded-xl px-4 py-3 text-sm font-medium border ' . ($dark ? 'bg-emerald-500/15 border-emerald-400/30 text-emerald-100' : 'bg-emerald-50 border-emerald-200/80 text-emerald-900')]) }}>
        <svg class="w-4 h-4 shrink-0 mt-0.5 {{ $dark ? 'text-emerald-300' : 'text-emerald-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span>{{ $status }}</span>
    </div>
@endif
