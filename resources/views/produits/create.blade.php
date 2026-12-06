@extends('layouts.app')
@section('title', 'Ajouter un produit · TraceVerte')
@section('content')
    <section class="bg-surface-container-low py-12">
        <div class="mx-auto max-w-3xl px-6 lg:px-8">
            <a href="{{ route('produits.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-xs font-semibold text-primary transition-colors hover:bg-surface-container-low">
                ← Retour aux produits
            </a>
            <div class="mt-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1 font-label text-xs font-semibold text-on-primary-container">Nouvelle fiche</span>
                <h1 class="mt-3 font-display text-3xl font-bold text-on-surface">Ajouter un produit</h1>
            </div>
            @include('produits._form', ['produit' => null, 'labels' => $labels, 'action' => route('produits.store'), 'method' => 'POST'])
        </div>
    </section>
@endsection
