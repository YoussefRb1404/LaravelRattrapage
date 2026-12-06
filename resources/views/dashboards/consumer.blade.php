@extends('layouts.dashboard')
@section('title', 'Mon tableau de bord · TraceVerte')
@section('content')
    <div class="mb-8">
        <p class="font-label text-xs font-semibold uppercase text-primary">Espace consommateur</p>
        <h1 class="mt-1 font-headline text-3xl font-bold text-on-surface">Bonjour {{ auth()->user()->name }}</h1>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-2xl border border-outline-variant bg-surface p-6">
            <h2 class="font-headline text-xl font-bold text-on-surface">Produits consultés</h2>
            <div class="mt-4 space-y-3">
                @forelse ($history as $product)
                    <article class="flex items-center justify-between gap-4 rounded-xl border border-surface-container p-4">
                        <div>
                            <p class="font-label text-sm font-semibold text-on-surface">{{ $product->name }}</p>
                            <p class="mt-1 text-xs text-on-surface-variant">{{ $product->producer }} · {{ $product->code }}</p>
                        </div>
                        <span class="font-mono text-xs text-primary">{{ $product->carbonKg ?? number_format($product->carbon_kg, 2, ',', '') }} kg CO₂e</span>
                    </article>
                @empty
                    <p class="text-sm text-on-surface-variant">Aucun produit consulté pour le moment.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-outline-variant bg-surface p-6">
            <h2 class="font-headline text-xl font-bold text-on-surface">Favoris</h2>
            <div class="mt-4 space-y-3">
                @forelse ($favorites as $product)
                    <article class="flex items-center justify-between gap-4 rounded-xl border border-surface-container p-4">
                        <div>
                            <p class="font-label text-sm font-semibold text-on-surface">{{ $product->name }}</p>
                            <p class="mt-1 text-xs text-on-surface-variant">{{ $product->producer }} · {{ $product->region }}</p>
                        </div>
                        <span class="rounded-full bg-primary-container px-3 py-1 text-xs font-semibold text-on-primary-container">{{ $product->score_letter }}</span>
                    </article>
                @empty
                    <p class="text-sm text-on-surface-variant">Vous n'avez pas encore ajouté de favoris.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
