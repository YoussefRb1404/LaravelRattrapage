@props(['type' => 'success'])

@php
    $classes = $type === 'error'
        ? 'border-error/20 bg-error-container text-on-error-container'
        : 'border-outline-variant bg-primary-container/35 text-on-primary-container';
@endphp

<div {{ $attributes->merge(['class' => "rounded-xl border px-4 py-3 text-sm {$classes}"]) }}>
    {{ $slot }}
</div>
