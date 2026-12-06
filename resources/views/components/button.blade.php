@props(['type' => 'submit'])

<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex w-full items-center justify-center rounded-full bg-primary px-5 py-3 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2']) }}>
    {{ $slot }}
</button>
