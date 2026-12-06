@props(['produit'])

@php
    $co2Total = $produit->etapes_sum_co2_kg ?? $produit->empreinte_totale;
    $isManaging = request()->routeIs('produits.manage');
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-3xl border border-outline-variant bg-surface shadow-[0_10px_30px_rgba(27,67,50,0.06)] transition-all hover:border-primary hover:shadow-[0_16px_40px_rgba(27,67,50,0.10)]">
    <div class="relative overflow-hidden">
        @if ($produit->image)
            <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="h-52 w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
        @else
            <div class="flex h-52 items-center justify-center bg-surface-container-low text-primary">
                <span class="material-symbols-outlined text-5xl" aria-hidden="true">eco</span>
            </div>
        @endif

        <div class="absolute top-3 left-3">
            <x-eco-badge :grade="$produit->eco_grade" />
        </div>

        <div class="absolute top-3 right-3 flex items-center gap-2">
            @if ($isManaging)
                <span class="rounded-full px-3 py-1 font-label text-xs font-semibold {{ $produit->statut === 'publie' ? 'bg-primary text-on-primary' : 'bg-surface text-on-surface-variant border border-outline-variant' }}">
                    {{ $produit->statut === 'publie' ? 'Publié' : 'Brouillon' }}
                </span>
            @endif
            <span class="rounded-full border border-outline-variant bg-surface/95 px-3 py-1 font-mono text-xs font-medium text-primary backdrop-blur-sm">
                {{ number_format((float) $co2Total, 2, ',', ' ') }} kg CO₂e
            </span>
        </div>
    </div>

    <div class="flex flex-1 flex-col gap-4 p-6">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="truncate font-label text-xs font-semibold text-on-surface-variant">{{ $produit->categorie }} · {{ $produit->origine }}</p>
                <h2 class="mt-1 font-headline text-lg font-semibold text-on-surface transition-colors group-hover:text-primary">{{ $produit->nom }}</h2>
            </div>
            <x-badge-label :label="$produit->label" />
        </div>

        <p class="line-clamp-2 flex-1 text-sm leading-6 text-on-surface-variant">{{ $produit->description }}</p>

        <div class="flex items-center justify-between gap-3 border-t border-surface-container pt-4">
            <span class="font-mono text-sm font-semibold text-forest-green">{{ number_format((float) $produit->prix, 2, ',', ' ') }} DT</span>
            <div class="flex items-center gap-2">
                @if ($isManaging)
                    @can('update', $produit)
                        <a href="{{ route('produits.edit', $produit) }}" class="rounded-full border border-outline-variant px-3.5 py-2 font-label text-xs font-semibold text-on-surface transition-colors hover:bg-surface-container-low">Modifier</a>
                    @endcan
                @endif
                <a href="{{ route('produits.show', $produit) }}" class="inline-flex items-center gap-1.5 rounded-full bg-primary px-4 py-2 font-label text-xs font-semibold text-on-primary transition-colors hover:bg-forest-green">
                    <span>Voir le produit</span>
                </a>
            </div>
        </div>
    </div>
</article>
