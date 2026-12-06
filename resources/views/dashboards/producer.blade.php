@extends('layouts.dashboard')
@section('title', 'Espace producteur · TraceVerte')
@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="font-label text-xs font-semibold uppercase text-primary">Espace professionnel</p>
            <h1 class="mt-1 font-headline text-3xl font-bold text-on-surface">Mes produits</h1>
        </div>
        @if (! $approved)
            <span class="rounded-full bg-error-container px-4 py-2 text-xs font-semibold text-on-error-container">Compte en attente de validation</span>
        @else
            <a href="{{ route('home') }}#scanner" class="rounded-full bg-primary px-5 py-3 text-sm font-semibold text-on-primary hover:bg-forest-green">Déclarer un lot</a>
        @endif
    </div>

    @if (! $approved)
        <x-alert type="error" class="mb-6">Votre compte producteur doit être validé par un administrateur avant toute publication ou modification de produit.</x-alert>
    @endif

    <section class="overflow-hidden rounded-2xl border border-outline-variant bg-surface">
        <div class="grid grid-cols-12 gap-4 border-b border-surface-container px-5 py-3 text-xs font-semibold text-on-surface-variant">
            <span class="col-span-4">Produit</span>
            <span class="col-span-3">Code</span>
            <span class="col-span-3">Certifications</span>
            <span class="col-span-2 text-right">Action</span>
        </div>

        @forelse ($products as $product)
            <div class="grid grid-cols-12 items-center gap-4 px-5 py-4">
                <div class="col-span-4">
                    <p class="font-label text-sm font-semibold text-on-surface">{{ $product->name }}</p>
                    <p class="mt-1 text-xs text-on-surface-variant">{{ $product->region }}</p>
                </div>
                <p class="col-span-3 font-mono text-xs text-primary">{{ $product->code }}</p>
                <p class="col-span-3 text-xs text-on-surface-variant">{{ implode(', ', $product->certifications ?? []) }}</p>
                <div class="col-span-2 text-right">
                    @if ($approved)
                        <form method="POST" action="{{ route('producer.products.destroy', $product) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-error">Supprimer</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="px-5 py-8 text-sm text-on-surface-variant">Aucun lot publié pour le moment.</p>
        @endforelse
    </section>
@endsection
