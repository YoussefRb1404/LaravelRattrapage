@extends('layouts.app')
@section('title', 'Modifier l’étape · TraceVerte')

@section('content')
    <section class="bg-surface-container-low py-12">
        <div class="mx-auto max-w-3xl px-6 lg:px-8">
            <a
                href="{{ route('produits.etapes.index', $produit) }}"
                class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-xs font-semibold text-primary transition-colors hover:bg-surface-container-low"
            >
                ← Retour aux étapes de {{ $produit->nom }}
            </a>

            <div class="mt-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1 font-label text-xs font-semibold text-on-primary-container">
                    Étape {{ $etape->ordre }} · {{ $etape->type->label() }}
                </span>
                <h1 class="mt-3 font-display text-3xl font-bold text-on-surface">Modifier l’étape</h1>
            </div>

            @include('etapes._form', [
                'etape' => $etape,
                'produit' => $produit,
                'produits' => $produits,
                'types' => $types,
                'action' => route('etapes.update', $etape),
                'method' => 'PUT',
            ])
        </div>
    </section>
@endsection
