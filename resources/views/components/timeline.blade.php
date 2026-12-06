@props(['etapes'])

<div class="relative space-y-5 before:absolute before:bottom-4 before:left-5 before:top-4 before:w-0.5 before:bg-primary-container">
    @forelse ($etapes as $etape)
        <article class="relative flex gap-4">
            <div class="z-10 flex h-10 w-10 shrink-0 items-center justify-center rounded-full border-2 border-secondary bg-surface text-primary">
                <span class="material-symbols-outlined text-xl" aria-hidden="true">{{ $etape->type->icone() }}</span>
            </div>
            <div class="flex-1 rounded-2xl border border-outline-variant bg-surface p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold text-primary">Étape {{ $etape->ordre }} · {{ $etape->type->label() }}</p>
                        <h3 class="mt-1 font-headline text-lg font-semibold text-on-surface">{{ $etape->acteur }}</h3>
                    </div>
                    <p class="font-mono text-xs text-on-surface-variant">{{ $etape->date_etape->translatedFormat('d/m/Y') }}</p>
                </div>
                <p class="mt-2 text-sm text-on-surface-variant">{{ $etape->lieu }}</p>
                @if ($etape->description)
                    <p class="mt-3 text-sm leading-6 text-on-surface-variant">{{ $etape->description }}</p>
                @endif
                <div class="mt-4 flex flex-wrap gap-3 text-xs text-on-surface-variant">
                    <span>{{ number_format((float) $etape->distance_km, 2, ',', ' ') }} km</span>
                    <span>{{ number_format((float) $etape->co2_kg, 2, ',', ' ') }} kg CO₂e</span>
                </div>
            </div>
        </article>
    @empty
        <div class="rounded-2xl border border-outline-variant bg-surface-container-low p-6 text-sm text-on-surface-variant">Aucune étape n’est encore enregistrée.</div>
    @endforelse
</div>
