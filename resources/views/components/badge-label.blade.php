@props(['label'])

@php
    $labelValue = $label instanceof \App\Enums\LabelProduit ? $label : \App\Enums\LabelProduit::tryFrom((string) $label);
    $classes = match ($labelValue?->value) {
        'bio' => 'bg-primary-container text-on-primary-container',
        'local' => 'bg-surface-container-high text-on-surface',
        'equitable' => 'bg-secondary-container text-on-secondary-container',
        default => 'bg-surface-container-low text-on-surface-variant',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex shrink-0 rounded-full px-3 py-1 text-xs font-semibold {$classes}"]) }}>
    {{ $labelValue?->label() ?? 'Sans label' }}
</span>
