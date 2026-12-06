@props(['disabled' => false, 'invalid' => false])

@php
    $borderClasses = $invalid
        ? 'border-error focus:border-error focus:ring-error-container'
        : 'border-outline-variant focus:border-primary focus:ring-primary-container';
@endphp

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => "w-full rounded-xl border {$borderClasses} bg-surface px-4 py-3 text-[15px] text-on-surface placeholder:text-on-surface-variant/70 shadow-[0_4px_14px_rgba(27,67,50,0.04)] focus:outline-none focus:ring-2"]) !!}>
