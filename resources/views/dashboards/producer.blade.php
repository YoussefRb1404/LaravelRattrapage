@extends('layouts.dashboard')
@section('title', 'Espace producteur · TraceVerte')

@section('content')
    {{-- Hero Header --}}
    <section class="relative overflow-hidden border-b border-surface-container bg-surface py-12">
        <svg class="pointer-events-none absolute -top-24 -right-24 h-[440px] w-[440px] text-pale-green opacity-90" viewBox="0 0 500 500" fill="currentColor" aria-hidden="true">
            <path d="M415,289Q392,378,308,421Q224,464,142,415Q60,366,57,264Q54,162,135,98Q216,34,312,67Q408,100,423,190Q438,280,415,289Z" />
        </svg>

        <div class="relative z-10 mx-auto flex max-w-[1280px] flex-col gap-6 px-6 lg:flex-row lg:items-end lg:justify-between lg:px-8">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1.5 font-label text-xs font-semibold text-on-primary-container">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">agriculture</span>
                        <span>Espace professionnel</span>
                    </span>
                    @if ($approved)
                        <span class="inline-flex items-center gap-1 rounded-full bg-surface-container-low px-3 py-1.5 font-label text-xs font-semibold text-primary border border-outline-variant">
                            <span class="material-symbols-outlined text-sm" aria-hidden="true">check_circle</span>
                            <span>Producteur validé</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-error-container px-3.5 py-1.5 font-label text-xs font-semibold text-on-error-container">
                            Compte en attente de validation
                        </span>
                    @endif
                </div>

                <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-on-surface lg:text-4xl">
                    {{ auth()->user()->organization ?: 'Mes produits & lots tracés' }}
                </h1>
                <p class="mt-2 max-w-2xl font-body text-base leading-7 text-on-surface-variant">
                    Publiez vos passeports produit, suivez vos étapes de traçabilité et valorisez vos certifications auditées.
                    @if (auth()->user()->location)
                        · <span class="font-medium text-on-surface">{{ auth()->user()->location }}</span>
                    @endif
                </p>
            </div>

            @if ($approved)
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('produits.create') }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                        <span>Ajouter un produit</span>
                    </a>
                    <a href="{{ route('produits.manage') }}" class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface px-5 py-3 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                        Mes produits
                    </a>
                    <a href="{{ route('home') }}#scanner" class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface px-5 py-3 font-label text-sm font-semibold text-primary transition-colors hover:bg-surface-container-low">
                        Déclarer un lot QR
                    </a>
                </div>
            @endif
        </div>
    </section>

    <div class="mx-auto max-w-[1280px] space-y-8 px-6 py-10 lg:px-8">
        @if (! $approved)
            <x-alert type="error">
                Votre compte producteur doit être validé par un administrateur avant toute publication ou modification de produit.
            </x-alert>
        @endif

        {{-- KPI Stat Cards --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <article class="flex flex-col gap-2 rounded-3xl border border-outline-variant bg-surface p-7 shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                <div class="mb-1 flex h-12 w-12 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">qr_code_2</span>
                </div>
                <p class="font-display text-4xl font-bold tabular-nums text-forest-green">{{ $products->count() }}</p>
                <h2 class="font-headline text-lg font-semibold text-on-surface">Lots passeport QR</h2>
                <p class="font-body text-sm text-on-surface-variant">Lots déclarés avec empreinte carbone et code TraceVerte.</p>
            </article>

            <article class="flex flex-col gap-2 rounded-3xl border border-outline-variant bg-surface p-7 shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                <div class="mb-1 flex h-12 w-12 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">inventory_2</span>
                </div>
                <p class="font-display text-4xl font-bold tabular-nums text-forest-green">{{ $catalogueCount ?? 0 }}</p>
                <h2 class="font-headline text-lg font-semibold text-on-surface">Fiches catalogue</h2>
                <p class="font-body text-sm text-on-surface-variant">Produits enregistrés dans le catalogue détaillé.</p>
            </article>

            <article class="flex flex-col gap-2 rounded-3xl border border-outline-variant bg-surface p-7 shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                <div class="mb-1 flex h-12 w-12 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">verified</span>
                </div>
                <p class="font-display text-4xl font-bold text-forest-green">{{ $approved ? 'Actif' : 'En attente' }}</p>
                <h2 class="font-headline text-lg font-semibold text-on-surface">Statut d'agrément</h2>
                <p class="font-body text-sm text-on-surface-variant">Contrôle et validation par l'administration TraceVerte.</p>
            </article>
        </div>

        {{-- Statistiques Chart.js --}}
        @if (isset($stats))
            <x-stats-charts :stats="$stats" :is-admin="false" />
        @endif

        {{-- Lots Passeports Table --}}
        <section class="overflow-hidden rounded-3xl border border-outline-variant bg-surface shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-surface-container px-6 py-5">
                <div>
                    <p class="font-label text-xs font-semibold uppercase text-primary">Traçabilité QR</p>
                    <h2 class="mt-0.5 font-headline text-xl font-bold text-on-surface">Mes lots passeport</h2>
                </div>
                @if ($approved)
                    <a href="{{ route('home') }}#scanner" class="rounded-full border border-outline-variant px-4 py-2 font-label text-xs font-semibold text-primary transition-colors hover:bg-surface-container-low">
                        + Déclarer un lot
                    </a>
                @endif
            </div>

            <div class="hidden grid-cols-12 gap-4 border-b border-surface-container bg-surface-container-low/60 px-6 py-3 text-xs font-semibold text-on-surface-variant md:grid">
                <span class="col-span-4">Produit</span>
                <span class="col-span-3">Code</span>
                <span class="col-span-3">Certifications</span>
                <span class="col-span-2 text-right">Action</span>
            </div>

            <div class="divide-y divide-surface-container">
                @forelse ($products as $product)
                    <div class="grid grid-cols-1 items-center gap-3 px-6 py-4 md:grid-cols-12 md:gap-4">
                        <div class="md:col-span-4">
                            <p class="font-label text-sm font-semibold text-on-surface">{{ $product->name }}</p>
                            <p class="mt-0.5 text-xs text-on-surface-variant">{{ $product->region }} · {{ number_format((float) $product->carbon_kg, 2, ',', '') }} kg CO₂e</p>
                        </div>
                        <p class="font-mono text-xs font-medium text-primary md:col-span-3">{{ $product->code }}</p>
                        <div class="flex flex-wrap gap-1.5 md:col-span-3">
                            @foreach ($product->certifications ?? [] as $cert)
                                <span class="rounded-full bg-primary-container px-2.5 py-0.5 text-xs font-semibold text-on-primary-container">{{ $cert }}</span>
                            @endforeach
                        </div>
                        <div class="md:col-span-2 md:text-right">
                            @if ($approved)
                                <form method="POST" action="{{ route('producer.products.destroy', $product) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-full border border-error/25 px-3 py-1 text-xs font-semibold text-error transition-colors hover:bg-error-container">Supprimer</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-sm text-on-surface-variant">
                        Aucun lot publié pour le moment.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Catalogue Produits Section --}}
        @if (isset($catalogueProduits))
            <section class="overflow-hidden rounded-3xl border border-outline-variant bg-surface shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-surface-container px-6 py-5">
                    <div>
                        <p class="font-label text-xs font-semibold uppercase text-primary">Catalogue détaillé</p>
                        <h2 class="mt-0.5 font-headline text-xl font-bold text-on-surface">Mes fiches produits</h2>
                    </div>
                    <a href="{{ route('produits.manage') }}" class="font-label text-xs font-semibold text-primary hover:underline">Tout gérer →</a>
                </div>

                <div class="divide-y divide-surface-container">
                    @forelse ($catalogueProduits as $produit)
                        <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4">
                            <div>
                                <p class="font-label text-sm font-semibold text-on-surface">{{ $produit->nom }}</p>
                                <p class="mt-0.5 text-xs text-on-surface-variant">{{ $produit->categorie }} · {{ $produit->origine }} · {{ ucfirst($produit->statut) }}</p>
                            </div>
                            <div class="flex items-center gap-3">
                                <x-badge-label :label="$produit->label" />
                                <a href="{{ route('produits.show', $produit) }}" class="rounded-full border border-outline-variant px-3.5 py-1.5 text-xs font-semibold text-on-surface hover:bg-surface-container-low">Voir</a>
                                @can('update', $produit)
                                    <a href="{{ route('produits.edit', $produit) }}" class="rounded-full bg-primary px-3.5 py-1.5 text-xs font-semibold text-on-primary hover:bg-forest-green">Modifier</a>
                                @endcan
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-10 text-center text-sm text-on-surface-variant">
                            Aucune fiche produit dans votre catalogue pour le moment.
                        </div>
                    @endforelse
                </div>
            </section>
        @endif
    </div>
@endsection
