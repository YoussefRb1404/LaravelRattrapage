@extends('layouts.app')
@section('title', 'Toutes les étapes · TraceVerte')

@section('content')
    <section class="relative overflow-hidden border-b border-surface-container bg-surface py-12">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-6 px-6 lg:flex-row lg:items-end lg:justify-between lg:px-8">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1.5 font-label text-xs font-semibold text-on-primary-container">
                    Administration · Vue globale
                </span>
                <h1 class="mt-4 font-display text-3xl font-bold text-on-surface lg:text-4xl">Toutes les étapes de traçabilité</h1>
                <p class="mt-2 font-body text-base text-on-surface-variant">Vue consolidée par produit avec filtrage rapide.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('dashboard.admin') }}" class="rounded-full border border-outline-variant bg-surface px-5 py-3 font-label text-sm font-semibold text-on-surface hover:bg-surface-container-low">
                    Backoffice Admin
                </a>
                <a href="{{ route('etapes.create') }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 font-label text-sm font-semibold text-on-primary shadow-sm hover:bg-forest-green">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                    <span>Ajouter une étape</span>
                </a>
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low py-12">
        <div class="mx-auto max-w-[1280px] space-y-6 px-6 lg:px-8">
            <form method="GET" action="{{ route('etapes.index') }}" class="grid gap-3 rounded-3xl border border-outline-variant bg-surface p-4 shadow-[0_10px_30px_rgba(27,67,50,0.06)] md:grid-cols-12">
                <select name="produit_id" class="rounded-full border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface md:col-span-5">
                    <option value="">Tous les produits</option>
                    @foreach ($produits as $prod)
                        <option value="{{ $prod->id }}" @selected($selectedProduitId === (int) $prod->id)>{{ $prod->nom }}</option>
                    @endforeach
                </select>

                <select name="type" class="rounded-full border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface md:col-span-4">
                    <option value="">Tous les types d’étape</option>
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}" @selected($selectedType === $type->value)>{{ $type->label() }}</option>
                    @endforeach
                </select>

                <div class="flex items-center gap-2 md:col-span-3">
                    <button type="submit" class="w-full rounded-full bg-primary px-5 py-3 font-label text-sm font-semibold text-on-primary hover:bg-forest-green">Filtrer</button>
                    @if ($selectedProduitId > 0 || $selectedType !== '')
                        <a href="{{ route('etapes.index') }}" class="rounded-full border border-outline-variant px-4 py-3 text-xs font-semibold text-on-surface-variant hover:bg-surface-container-low">Réinitialiser</a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto rounded-3xl border border-outline-variant bg-surface shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                <table class="w-full min-w-[920px] border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low text-xs font-semibold uppercase text-on-surface-variant">
                        <tr>
                            <th class="px-6 py-4">Produit</th>
                            <th class="px-6 py-4">Ordre</th>
                            <th class="px-6 py-4">Type</th>
                            <th class="px-6 py-4">Acteur &amp; Lieu</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Distance / CO₂</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container">
                        @forelse ($etapes as $etape)
                            <tr class="hover:bg-surface-container-low/40">
                                <td class="px-6 py-4">
                                    <a href="{{ route('produits.etapes.index', $etape->produit_slug) }}" class="font-label text-sm font-semibold text-primary hover:underline">
                                        {{ $etape->produit_nom }}
                                    </a>
                                    <p class="text-xs text-on-surface-variant">{{ $etape->produit_origine }}</p>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-on-surface">#{{ $etape->ordre }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-primary-container px-3 py-1 font-label text-xs font-semibold text-on-primary-container">
                                        {{ $etape->type->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-label text-sm font-semibold text-on-surface">{{ $etape->acteur }}</p>
                                    <p class="text-xs text-on-surface-variant">{{ $etape->lieu }}</p>
                                </td>
                                <td class="px-6 py-4 font-mono text-xs text-on-surface-variant">{{ $etape->date_etape->translatedFormat('d/m/Y') }}</td>
                                <td class="px-6 py-4 font-mono text-xs text-on-surface">
                                    {{ number_format((float) $etape->distance_km, 2, ',', ' ') }} km · {{ number_format((float) $etape->co2_kg, 2, ',', ' ') }} kg CO₂e
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('etapes.edit', $etape) }}" class="rounded-full border border-outline-variant px-3 py-1 text-xs font-semibold text-on-surface hover:bg-surface-container-low">Modifier</a>
                                        <button type="button" onclick="document.getElementById('delete-global-etape-{{ $etape->id }}').showModal()" class="rounded-full border border-error/30 px-3 py-1 text-xs font-semibold text-error hover:bg-error-container">Supprimer</button>
                                        <x-confirm-modal id="delete-global-etape-{{ $etape->id }}" title="Supprimer cette étape" message="L’étape sera définitivement supprimée." :action="route('etapes.destroy', $etape)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-on-surface-variant">
                                    Aucune étape enregistrée pour le moment.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="border-t border-surface-container px-6 py-4"><x-pagination :paginator="$etapes" class="mt-0" /></div>
            </div>
        </div>
    </section>
@endsection
