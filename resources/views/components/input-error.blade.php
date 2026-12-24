@props(['messages'])

@if ($messages)
    <ul role="alert" {{ $attributes->merge(['class' => 'alert-pastel-error text-xs space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
