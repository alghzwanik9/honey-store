@props(['messages'])

@if ($messages)
    <ul role="alert" {{ $attributes->merge(['class' => 'text-sm text-rose-800 bg-rose-50 border border-rose-200/80 rounded-lg px-3 py-2 space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-start gap-2">
                <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
