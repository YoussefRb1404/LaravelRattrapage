@props(['grade' => null, 'score' => null])

@php
    $gradeUpper = $grade ? strtoupper((string) $grade) : null;
    $classes = match ($gradeUpper) {
        'A' => 'bg-forest-green text-pure-white',
        'B' => 'bg-primary text-on-primary',
        'C' => 'bg-fresh-green text-forest-green',
        'D' => 'bg-warning text-on-warning',
        'E' => 'bg-error text-on-error',
        default => 'bg-surface-container-low text-on-surface-variant border border-outline-variant',
    };
@endphp

@if ($gradeUpper)
    <span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-label text-xs font-semibold {$classes}"]) }}>
        <span>Éco-Score {{ $gradeUpper }}</span>
        @if ($score !== null)
            <span class="opacity-85">· {{ $score }}/100</span>
        @endif
    </span>
@endif
