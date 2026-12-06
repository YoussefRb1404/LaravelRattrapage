@extends('layouts.dashboard')
@section('title', 'Mon tableau de bord · TraceVerte')

@section('content')
    {{-- Hero Header --}}
    <section class="relative overflow-hidden border-b border-surface-container bg-surface py-12">
        <svg class="pointer-events-none absolute -top-24 -right-24 h-[440px] w-[440px] text-pale-green opacity-90" viewBox="0 0 500 500" fill="currentColor" aria-hidden="true">
            <path d="M415,289Q392,378,308,421Q224,464,142,415Q60,366,57,264Q54,162,135,98Q216,34,312,67Q408,100,423,190Q438,280,415,289Z" />
        </svg>

        <div class="relative z-10 mx-auto flex max-w-[1280px] flex-col gap-6 px-6 lg:flex-row lg:items-end lg:justify-between lg:px-8">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1.5 font-label text-xs font-semibold text-on-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">verified_user</span>
                    <span>Espace consommateur</span>
                </span>
                <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-on-surface lg:text-4xl">
                    Bonjour {{ auth()->user()->name }}
                </h1>
                <p class="mt-2 max-w-2xl font-body text-base leading-7 text-on-surface-variant">
                    Retrouvez vos produits scannés, vos lots favoris et accédez aux passeports vérifiés de la ferme à l'assiette.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('home') }}#scanner" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">qr_code_scanner</span>
                    <span>Scanner un produit</span>
                </a>
                <a href="{{ route('produits.index') }}" class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface px-5 py-3 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                    Explorer le catalogue
                </a>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-[1280px] space-y-8 px-6 py-10 lg:px-8">
        {{-- KPI Stat Cards --}}
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            <article class="flex flex-col gap-2 rounded-3xl border border-outline-variant bg-surface p-7 shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                <div class="mb-1 flex h-12 w-12 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">history</span>
                </div>
                <p class="font-display text-4xl font-bold tabular-nums text-forest-green">{{ $history->count() }}</p>
                <h2 class="font-headline text-lg font-semibold text-on-surface">Produits consultés</h2>
                <p class="font-body text-sm text-on-surface-variant">Historique récent de vos scans et fiches vérifiées.</p>
            </article>

            <article class="flex flex-col gap-2 rounded-3xl border border-outline-variant bg-surface p-7 shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                <div class="mb-1 flex h-12 w-12 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">favorite</span>
                </div>
                <p class="font-display text-4xl font-bold tabular-nums text-forest-green">{{ $favorites->count() }}</p>
                <h2 class="font-headline text-lg font-semibold text-on-surface">Favoris enregistrés</h2>
                <p class="font-body text-sm text-on-surface-variant">Lots et producteurs engagés que vous suivez.</p>
            </article>

            <article class="flex flex-col gap-2 rounded-3xl border border-outline-variant bg-surface p-7 shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                <div class="mb-1 flex h-12 w-12 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                    <span class="material-symbols-outlined text-2xl" aria-hidden="true">eco</span>
                </div>
                <p class="font-display text-4xl font-bold tabular-nums text-forest-green">{{ ($passportCount ?? 0) + ($catalogueCount ?? 0) }}</p>
                <h2 class="font-headline text-lg font-semibold text-on-surface">Produits tracés</h2>
                <p class="font-body text-sm text-on-surface-variant">Passeports et produits disponibles sur TraceVerte.</p>
            </article>
        </div>

        {{-- Two-Column Activity Grid --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)] sm:p-8">
                <div class="flex items-center justify-between gap-4 border-b border-surface-container pb-4">
                    <div>
                        <p class="font-label text-xs font-semibold uppercase text-primary">Activité récente</p>
                        <h2 class="mt-1 font-headline text-xl font-bold text-on-surface">Produits consultés</h2>
                    </div>
                    <a href="{{ route('home') }}#scanner" class="font-label text-xs font-semibold text-primary hover:underline">Nouveau scan →</a>
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($history as $product)
                        <article class="flex items-center justify-between gap-4 rounded-2xl border border-surface-container bg-surface-container-low/40 p-4 transition-colors hover:border-outline-variant">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-container text-on-primary-container">
                                    <span class="material-symbols-outlined text-xl" aria-hidden="true">eco</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate font-label text-sm font-semibold text-on-surface">{{ $product->name }}</p>
                                    <p class="mt-0.5 truncate text-xs text-on-surface-variant">
                                        {{ $product->producer }} · <span class="font-mono text-primary">{{ $product->code }}</span>
                                    </p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full bg-surface px-3 py-1 font-mono text-xs font-medium text-primary border border-outline-variant">
                                {{ number_format((float) $product->carbon_kg, 2, ',', '') }} kg CO₂e
                            </span>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low/50 p-6 text-center">
                            <p class="text-sm text-on-surface-variant">Aucun produit consulté pour le moment.</p>
                            <a href="{{ route('produits.index') }}" class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-primary px-4 py-2 font-label text-xs font-semibold text-on-primary hover:bg-forest-green">
                                Découvrir le catalogue
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)] sm:p-8">
                <div class="flex items-center justify-between gap-4 border-b border-surface-container pb-4">
                    <div>
                        <p class="font-label text-xs font-semibold uppercase text-primary">Sélection personnelle</p>
                        <h2 class="mt-1 font-headline text-xl font-bold text-on-surface">Favoris</h2>
                    </div>
                    <a href="{{ route('produits.index') }}" class="font-label text-xs font-semibold text-primary hover:underline">Catalogue →</a>
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($favorites as $product)
                        <article class="flex items-center justify-between gap-4 rounded-2xl border border-surface-container bg-surface-container-low/40 p-4 transition-colors hover:border-outline-variant">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-container text-on-primary-container">
                                    <span class="material-symbols-outlined text-xl" aria-hidden="true">favorite</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate font-label text-sm font-semibold text-on-surface">{{ $product->name }}</p>
                                    <p class="mt-0.5 truncate text-xs text-on-surface-variant">{{ $product->producer }} · {{ $product->region }}</p>
                                </div>
                            </div>
                            <span class="shrink-0 rounded-full bg-primary-container px-3 py-1 font-label text-xs font-semibold text-on-primary-container">
                                Score {{ $product->score_letter }}
                            </span>
                        </article>
                    @empty
                        <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-low/50 p-6 text-center">
                            <p class="text-sm text-on-surface-variant">Vous n'avez pas encore ajouté de favoris.</p>
                            <a href="{{ route('home') }}#scanner" class="mt-3 inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-xs font-semibold text-on-surface hover:bg-surface-container-low">
                                Scanner un passeport
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
