@extends('layouts.app')
@section('title', 'Ajouter une étape · TraceVerte')

@section('content')
    <section class="bg-surface-container-low py-12">
        <div class="mx-auto max-w-3xl px-6 lg:px-8">
            <a
                href="{{ $produit ? route('produits.etapes.index', $produit) : route('produits.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-xs font-semibold text-primary transition-colors hover:bg-surface-container-low"
            >
                ← {{ $produit ? 'Retour aux étapes de '.$produit->nom : 'Retour aux produits' }}
            </a>

            <div class="mt-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1 font-label text-xs font-semibold text-on-primary-container">
                    Nouvelle étape de traçabilité
                </span>
                <h1 class="mt-3 font-display text-3xl font-bold text-on-surface">Ajouter une étape</h1>
            </div>

            @if ($produits->isEmpty())
                <div class="mt-6 rounded-3xl border border-outline-variant bg-surface p-8 text-center">
                    <p class="text-sm text-on-surface-variant">Créez d’abord un produit avant d’ajouter une étape de traçabilité.</p>
                    <a href="{{ route('produits.create') }}" class="mt-4 inline-flex rounded-full bg-primary px-5 py-2.5 font-label text-sm font-semibold text-on-primary hover:bg-forest-green">
                        Ajouter un produit
                    </a>
                </div>
            @else
                @include('etapes._form', [
                    'etape' => null,
                    'produit' => $produit,
                    'produits' => $produits,
                    'types' => $types,
                    'defaultOrdre' => $defaultOrdre,
                    'nextOrderByProduit' => $nextOrderByProduit,
                    'action' => $produit ? route('produits.etapes.store', $produit) : route('etapes.store'),
                    'method' => 'POST',
                ])
            @endif
        </div>
    </section>
@endsection
