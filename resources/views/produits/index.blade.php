@extends('layouts.app')
@php
    $isManage = request()->routeIs('produits.manage');
    $filterAction = $isManage ? route('produits.manage') : route('produits.index');
@endphp
@section('title', ($isManage ? 'Gestion des produits' : 'Produits tracés').' · TraceVerte')

@section('content')
    {{-- Hero Header --}}
    <section class="relative overflow-hidden border-b border-surface-container bg-surface py-12">
        <svg class="pointer-events-none absolute -top-24 -right-24 h-[460px] w-[460px] text-pale-green opacity-90" viewBox="0 0 500 500" fill="currentColor" aria-hidden="true">
            <path d="M415,289Q392,378,308,421Q224,464,142,415Q60,366,57,264Q54,162,135,98Q216,34,312,67Q408,100,423,190Q438,280,415,289Z" />
        </svg>

        <div class="relative z-10 mx-auto flex max-w-[1280px] flex-col gap-6 px-6 lg:flex-row lg:items-end lg:justify-between lg:px-8">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1.5 font-label text-xs font-semibold text-on-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">verified</span>
                    <span>{{ $isManage ? 'Espace gestion' : 'Catalogue vérifié' }}</span>
                </span>
                <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-on-surface lg:text-5xl">
                    {{ $isManage ? 'Gérer mes produits' : 'Produits tracés' }}
                </h1>
                <p class="mt-3 font-body text-lg leading-7 text-on-surface-variant">
                    {{ $isManage
                        ? 'Créez, modifiez et publiez vos fiches produits avec leurs étapes de traçabilité et bilans carbone.'
                        : 'Suivez l’origine, les étapes de transformation et l’empreinte carbone mesurée de chaque lot.' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                @can('create', App\Models\Produit::class)
                    @if ($isManage)
                        <a href="{{ route('produits.index') }}" class="rounded-full border border-outline-variant bg-surface px-5 py-3 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                            Catalogue public
                        </a>
                    @else
                        <a href="{{ route('produits.manage') }}" class="rounded-full border border-outline-variant bg-surface px-5 py-3 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                            Gérer mes produits
                        </a>
                    @endif
                    <a href="{{ route('produits.create') }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                        <span>Ajouter un produit</span>
                    </a>
                @else
                    <a href="{{ route('home') }}#scanner" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green">
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">qr_code_scanner</span>
                        <span>Scanner un code</span>
                    </a>
                @endcan
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low py-12">
        <div class="mx-auto max-w-[1280px] px-6 lg:px-8">
            {{-- Filter Bar --}}
            <form method="GET" action="{{ $filterAction }}" class="mb-8 grid gap-3 rounded-3xl border border-outline-variant bg-surface p-4 shadow-[0_10px_30px_rgba(27,67,50,0.06)] md:grid-cols-12">
                <div class="relative md:col-span-4">
                    <span class="material-symbols-outlined pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-xl text-primary" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher un produit, origine..." class="w-full rounded-full border border-outline-variant bg-surface py-3 pr-4 pl-11 text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none">
                </div>

                <select name="label" class="rounded-full border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none md:col-span-2">
                    <option value="">Tous les labels</option>
                    @foreach ($labels as $label)
                        <option value="{{ $label->value }}" @selected(request('label') === $label->value)>{{ $label->label() }}</option>
                    @endforeach
                </select>

                <select name="categorie" class="rounded-full border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none md:col-span-2">
                    <option value="">Toutes catégories</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie }}" @selected(request('categorie') === $categorie)>{{ $categorie }}</option>
                    @endforeach
                </select>

                @if ($isManage)
                    <select name="statut" class="rounded-full border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none md:col-span-2">
                        <option value="">Tous statuts</option>
                        <option value="publie" @selected(request('statut') === 'publie')>Publié</option>
                        <option value="brouillon" @selected(request('statut') === 'brouillon')>Brouillon</option>
                    </select>
                @else
                    <select name="tri" class="rounded-full border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none md:col-span-2">
                        <option value="">Plus récents</option>
                        <option value="prix_asc" @selected(request('tri') === 'prix_asc')>Prix croissant</option>
                        <option value="prix_desc" @selected(request('tri') === 'prix_desc')>Prix décroissant</option>
                    </select>
                @endif

                <div class="flex items-center gap-2 md:col-span-2">
                    <button type="submit" class="w-full rounded-full bg-primary px-5 py-3 font-label text-sm font-semibold text-on-primary transition-colors hover:bg-forest-green">Filtrer</button>
                    @if (request()->hasAny(['q', 'label', 'categorie', 'tri', 'statut']))
                        <a href="{{ $filterAction }}" title="Réinitialiser" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-outline-variant text-on-surface-variant hover:bg-surface-container-low">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">close</span>
                        </a>
                    @endif
                </div>
            </form>

            {{-- Product Grid --}}
            @if ($produits->count())
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($produits as $produit)
                        <x-produit-card :produit="$produit" />
                    @endforeach
                </div>
                <x-pagination :paginator="$produits" class="mt-10" />
            @else
                <div class="rounded-3xl border border-outline-variant bg-surface p-12 text-center shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                        <span class="material-symbols-outlined text-3xl" aria-hidden="true">eco</span>
                    </div>
                    <h2 class="mt-4 font-headline text-xl font-bold text-on-surface">Aucun produit pour le moment</h2>
                    <p class="mt-2 text-sm text-on-surface-variant">Aucun produit ne correspond à vos critères pour le moment.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
