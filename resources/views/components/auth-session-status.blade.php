@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'alert-pastel-success font-medium']) }}>
        {{ $status }}
    </div>
@endif
