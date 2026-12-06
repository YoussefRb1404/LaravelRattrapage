@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-label text-sm font-semibold text-on-surface']) }}>
    {{ $value ?? $slot }}
</label>
