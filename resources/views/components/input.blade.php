@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'w-full rounded-xl border border-outline-variant bg-surface px-4 py-3 text-[15px] text-on-surface placeholder:text-on-surface-variant/70 shadow-[0_4px_14px_rgba(27,67,50,0.04)] focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container']) !!}>
