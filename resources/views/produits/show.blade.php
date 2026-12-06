@extends('layouts.app')
@section('title', $produit->nom.' · TraceVerte')

@section('content')
    <section class="relative overflow-hidden border-b border-surface-container bg-surface py-12">
        <svg class="pointer-events-none absolute -top-24 -right-24 h-[420px] w-[420px] text-pale-green opacity-80" viewBox="0 0 500 500" fill="currentColor" aria-hidden="true">
            <path d="M415,289Q392,378,308,421Q224,464,142,415Q60,366,57,264Q54,162,135,98Q216,34,312,67Q408,100,423,190Q438,280,415,289Z" />
        </svg>

        <div class="relative z-10 mx-auto max-w-[1280px] px-6 lg:px-8">
            <a href="{{ route('produits.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-xs font-semibold text-primary transition-colors hover:bg-surface-container-low">
                <span>← Tous les produits</span>
            </a>

            <div class="mt-6 grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl border border-outline-variant bg-surface-container-low p-3 shadow-[0_20px_48px_rgba(27,67,50,0.08)]">
                        @if ($produit->image)
                            <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="h-[380px] w-full rounded-2xl object-cover">
                        @else
                            <div class="flex h-[380px] items-center justify-center rounded-2xl bg-surface text-primary">
                                <span class="material-symbols-outlined text-7xl" aria-hidden="true">eco</span>
                            </div>
                        @endif
                        <div class="mt-3 flex items-center justify-between gap-3 rounded-2xl border border-outline-variant bg-surface px-4 py-3">
                            <x-badge-label :label="$produit->label" />
                            <span class="font-mono text-xs font-medium text-primary">
                                {{ number_format($produit->empreinte_totale, 2, ',', ' ') }} kg CO₂e
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col justify-between lg:col-span-7">
                    <div>
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1 font-label text-xs font-semibold text-on-primary-container">
                                    {{ $produit->categorie }} · {{ $produit->origine }}
                                </span>
                                <h1 class="mt-3 font-display text-3xl font-bold tracking-tight text-on-surface lg:text-4xl">{{ $produit->nom }}</h1>
                                @if ($produit->user)
                                    <p class="mt-2 text-sm text-on-surface-variant">
                                        Producteur : <span class="font-semibold text-on-surface">{{ $produit->user->organization ?: $produit->user->name }}</span>
                                    </p>
                                @endif
                            </div>

                            @can('update', $produit)
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('produits.etapes.index', $produit) }}" class="rounded-full bg-primary-container px-4 py-2 font-label text-sm font-semibold text-on-primary-container transition-colors hover:bg-mint">
                                        Gérer les étapes
                                    </a>
                                    <a href="{{ route('produits.edit', $produit) }}" class="rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                                        Modifier
                                    </a>
                                </div>
                            @endcan
                        </div>

                        <p class="mt-5 text-base leading-7 text-on-surface-variant lg:text-lg">{{ $produit->description }}</p>

                        <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div class="rounded-2xl border border-outline-variant bg-surface-container-low p-5">
                                <p class="font-label text-xs font-semibold text-on-surface-variant">Prix</p>
                                <p class="mt-1 font-display text-2xl font-bold text-forest-green">{{ number_format((float) $produit->prix, 2, ',', ' ') }} DT</p>
                            </div>
                            <div class="rounded-2xl border border-outline-variant bg-surface-container-low p-5">
                                <p class="font-label text-xs font-semibold text-on-surface-variant">Distance totale</p>
                                <p class="mt-1 font-display text-2xl font-bold text-forest-green">{{ number_format($produit->distance_totale, 2, ',', ' ') }} km</p>
                            </div>
                            <div class="rounded-2xl border border-outline-variant bg-surface-container-low p-5">
                                <p class="font-label text-xs font-semibold text-on-surface-variant">Empreinte carbone</p>
                                <p class="mt-1 font-display text-2xl font-bold text-forest-green">{{ number_format($produit->empreinte_totale, 2, ',', ' ') }} kg</p>
                            </div>
                        </div>
                    </div>

                    @can('delete', $produit)
                        <div class="mt-6 flex items-center gap-3 border-t border-surface-container pt-5">
                            <button type="button" onclick="document.getElementById('delete-produit-{{ $produit->id }}').showModal()" class="rounded-full border border-error/30 px-4 py-2 font-label text-sm font-semibold text-error transition-colors hover:bg-error-container">
                                Supprimer ce produit
                            </button>
                            <x-confirm-modal id="delete-produit-{{ $produit->id }}" title="Supprimer ce produit" message="Le produit et ses étapes seront supprimés définitivement après cette confirmation." :action="route('produits.destroy', $produit)" />
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low py-14">
        <div class="mx-auto max-w-[1280px] px-6 lg:px-8">
            <div class="mb-8 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1 font-label text-xs font-semibold text-on-primary-container">
                    Traçabilité vérifiée
                </span>
                <h2 class="mt-3 font-headline text-3xl font-bold text-on-surface">Le parcours du produit</h2>
                <p class="mt-2 text-base text-on-surface-variant">Chaque étape du circuit alimentaire est documentée avec sa distance et ses émissions mesurées.</p>
            </div>
            <x-timeline :etapes="$produit->etapes" />
        </div>
    </section>
@endsection
