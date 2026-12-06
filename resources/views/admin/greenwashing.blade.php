@extends('layouts.admin')
@section('title', 'Analyses Anti-Greenwashing · TraceVerte')

@section('content')
    <section class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-title-lg text-on-surface">Analyses anti-greenwashing</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Contrôle des allégations et validation des produits à risque élevé</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @foreach (['' => 'Tous', 'eleve' => 'Risque élevé', 'moyen' => 'Risque moyen', 'faible' => 'Risque faible'] as $val => $label)
                <a
                    href="{{ route('admin.greenwashing', array_filter(['niveau' => $val])) }}"
                    class="rounded-full px-3.5 py-1.5 font-label text-label-sm transition-colors {{ $niveauFilter === $val ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface text-on-surface-variant hover:bg-surface-container-low' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </section>

    <div class="overflow-x-auto rounded-xl border border-outline-variant bg-surface shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
        <table class="w-full min-w-[820px] border-collapse text-left">
            <thead class="border-b border-outline-variant bg-surface-container-low text-xs font-semibold uppercase text-on-surface-variant">
                <tr>
                    <th class="px-6 py-4">Produit</th>
                    <th class="px-6 py-4">Score de risque</th>
                    <th class="px-6 py-4">Niveau</th>
                    <th class="px-6 py-4">Résumé &amp; Alertes</th>
                    <th class="px-6 py-4">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-container">
                @forelse ($analyses as $analyse)
                    <tr class="hover:bg-surface-container-low/40">
                        <td class="px-6 py-4">
                            @if ($analyse->produit)
                                <a href="{{ route('produits.show', $analyse->produit) }}" class="font-label text-sm font-semibold text-primary hover:underline">
                                    {{ $analyse->produit->nom }}
                                </a>
                                <p class="text-xs text-on-surface-variant">{{ $analyse->produit->user?->organization ?: $analyse->produit->user?->name }}</p>
                            @else
                                <span class="text-xs text-on-surface-variant">Produit supprimé</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-mono text-sm font-semibold text-on-surface">{{ $analyse->score_risque }}/100</td>
                        <td class="px-6 py-4">
                            @php
                                $badgeClass = match ($analyse->niveau) {
                                    'eleve' => 'bg-error-container text-on-error-container',
                                    'moyen' => 'bg-warning text-on-warning',
                                    default => 'bg-primary-container text-on-primary-container',
                                };
                            @endphp
                            <span class="rounded-full px-3 py-1 font-label text-xs font-semibold {{ $badgeClass }}">
                                {{ ucfirst($analyse->niveau) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs text-on-surface-variant">
                            <p class="font-medium text-on-surface">{{ $analyse->resume }}</p>
                            @if (! empty($analyse->alertes))
                                <ul class="mt-1 list-disc pl-4">
                                    @foreach ($analyse->alertes as $alerte)
                                        <li>{{ $alerte['message'] ?? '' }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-on-surface-variant">
                            {{ $analyse->analyse_le?->translatedFormat('d/m/Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-sm text-on-surface-variant">
                            Aucune analyse anti-greenwashing enregistrée.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-surface-container px-6 py-4"><x-pagination :paginator="$analyses" class="mt-0" /></div>
    </div>
@endsection
