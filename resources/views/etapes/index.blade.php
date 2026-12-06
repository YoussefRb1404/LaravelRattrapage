@extends('layouts.app')
@section('title', 'Étapes de '.$produit->nom.' · TraceVerte')

@section('content')
    <section class="relative overflow-hidden border-b border-surface-container bg-surface py-12">
        <svg class="pointer-events-none absolute -top-24 -right-24 h-[420px] w-[420px] text-pale-green opacity-90" viewBox="0 0 500 500" fill="currentColor" aria-hidden="true">
            <path d="M415,289Q392,378,308,421Q224,464,142,415Q60,366,57,264Q54,162,135,98Q216,34,312,67Q408,100,423,190Q438,280,415,289Z" />
        </svg>

        <div class="relative z-10 mx-auto flex max-w-[1280px] flex-col gap-6 px-6 lg:flex-row lg:items-end lg:justify-between lg:px-8">
            <div>
                <a href="{{ route('produits.show', $produit) }}" class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-xs font-semibold text-primary transition-colors hover:bg-surface-container-low">
                    ← Fiche de {{ $produit->nom }}
                </a>
                <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-on-surface lg:text-4xl">
                    Étapes de traçabilité · {{ $produit->nom }}
                </h1>
                <p class="mt-2 font-body text-base text-on-surface-variant">
                    Réordonnez les maillons par glisser-déposer ou avec les flèches, puis ajustez chaque étape.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('etapes.index') }}" class="rounded-full border border-outline-variant bg-surface px-5 py-3 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                        Toutes les étapes (Admin)
                    </a>
                @endif
                <a href="{{ route('produits.etapes.create', $produit) }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">add</span>
                    <span>Ajouter une étape</span>
                </a>
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low py-12">
        <div class="mx-auto max-w-[1280px] space-y-6 px-6 lg:px-8">
            {{-- Résumé du produit --}}
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-outline-variant bg-surface p-5">
                    <p class="font-label text-xs font-semibold text-on-surface-variant">Nombre d’étapes</p>
                    <p class="mt-1 font-display text-2xl font-bold text-forest-green">{{ $etapes->count() }}</p>
                </div>
                <div class="rounded-2xl border border-outline-variant bg-surface p-5">
                    <p class="font-label text-xs font-semibold text-on-surface-variant">Distance totale</p>
                    <p class="mt-1 font-display text-2xl font-bold text-forest-green">{{ number_format((float) $etapes->sum('distance_km'), 2, ',', ' ') }} km</p>
                </div>
                <div class="rounded-2xl border border-outline-variant bg-surface p-5">
                    <p class="font-label text-xs font-semibold text-on-surface-variant">Empreinte totale</p>
                    <p class="mt-1 font-display text-2xl font-bold text-forest-green">{{ number_format((float) $etapes->sum('co2_kg'), 2, ',', ' ') }} kg CO₂e</p>
                </div>
            </div>

            <div id="reorder-feedback" class="hidden rounded-xl border border-outline-variant bg-primary-container/35 px-4 py-3 text-sm text-on-primary-container"></div>

            @if ($etapes->isNotEmpty())
                <div
                    id="etapes-sortable"
                    data-reorder-url="{{ route('produits.etapes.reorder', $produit) }}"
                    class="space-y-4"
                >
                    @foreach ($etapes as $etape)
                        <article
                            draggable="true"
                            data-etape-id="{{ $etape->id }}"
                            class="flex flex-col justify-between gap-4 rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)] transition-colors hover:border-primary md:flex-row md:items-center"
                        >
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 cursor-grab items-center justify-center rounded-full border-2 border-secondary bg-surface-container-low text-primary" title="Glisser pour réordonner">
                                    <span class="material-symbols-outlined text-xl" aria-hidden="true">{{ $etape->type->icone() }}</span>
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="etape-order-badge rounded-full bg-primary-container px-3 py-0.5 font-label text-xs font-semibold text-on-primary-container">
                                            Étape {{ $etape->ordre }}
                                        </span>
                                        <span class="font-label text-xs font-semibold text-primary">{{ $etape->type->label() }}</span>
                                        <span class="text-xs text-on-surface-variant">· {{ $etape->produit_nom }}</span>
                                    </div>
                                    <h2 class="mt-1 font-headline text-lg font-bold text-on-surface">{{ $etape->acteur }}</h2>
                                    <p class="mt-0.5 text-sm text-on-surface-variant">{{ $etape->lieu }} · {{ $etape->date_etape->translatedFormat('d/m/Y') }}</p>
                                    @if ($etape->description)
                                        <p class="mt-2 text-sm text-on-surface-variant">{{ $etape->description }}</p>
                                    @endif
                                    <div class="mt-2 flex flex-wrap gap-3 font-mono text-xs text-primary">
                                        <span>{{ number_format((float) $etape->distance_km, 2, ',', ' ') }} km</span>
                                        <span>{{ number_format((float) $etape->co2_kg, 2, ',', ' ') }} kg CO₂e</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 self-end md:self-center">
                                @if (! $loop->first)
                                    <form method="POST" action="{{ route('etapes.move', $etape) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit" title="Monter" class="flex h-9 w-9 items-center justify-center rounded-full border border-outline-variant text-on-surface hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_upward</span>
                                        </button>
                                    </form>
                                @endif

                                @if (! $loop->last)
                                    <form method="POST" action="{{ route('etapes.move', $etape) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit" title="Descendre" class="flex h-9 w-9 items-center justify-center rounded-full border border-outline-variant text-on-surface hover:bg-surface-container-low">
                                            <span class="material-symbols-outlined text-lg" aria-hidden="true">arrow_downward</span>
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('etapes.edit', $etape) }}" class="rounded-full border border-outline-variant px-4 py-2 font-label text-xs font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                                    Modifier
                                </a>

                                <button
                                    type="button"
                                    onclick="document.getElementById('delete-etape-{{ $etape->id }}').showModal()"
                                    class="rounded-full border border-error/30 px-4 py-2 font-label text-xs font-semibold text-error transition-colors hover:bg-error-container"
                                >
                                    Supprimer
                                </button>
                                <x-confirm-modal
                                    id="delete-etape-{{ $etape->id }}"
                                    title="Supprimer cette étape"
                                    message="Cette étape de traçabilité sera définitivement supprimée et l’ordre des étapes restantes sera recalculé."
                                    :action="route('etapes.destroy', $etape)"
                                />
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl border border-outline-variant bg-surface p-10 text-center">
                    <p class="text-sm text-on-surface-variant">Aucune étape enregistrée pour ce produit pour le moment.</p>
                    <a href="{{ route('produits.etapes.create', $produit) }}" class="mt-4 inline-flex rounded-full bg-primary px-5 py-2.5 font-label text-sm font-semibold text-on-primary hover:bg-forest-green">
                        Ajouter la première étape
                    </a>
                </div>
            @endif
        </div>
    </section>

    <script>
        (() => {
            const list = document.getElementById('etapes-sortable');
            const feedback = document.getElementById('reorder-feedback');
            if (!list) return;

            let draggedItem = null;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

            const persistOrder = async () => {
                const items = Array.from(list.querySelectorAll('[data-etape-id]'));
                items.forEach((item, idx) => {
                    const badge = item.querySelector('.etape-order-badge');
                    if (badge) badge.textContent = `Étape ${idx + 1}`;
                });

                const ordres = items.map((item) => Number(item.dataset.etapeId));
                const response = await fetch(list.dataset.reorderUrl, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ ordres }),
                });

                if (response.ok && feedback) {
                    feedback.textContent = 'Ordre des étapes mis à jour.';
                    feedback.classList.remove('hidden');
                }
            };

            list.querySelectorAll('[data-etape-id]').forEach((item) => {
                item.addEventListener('dragstart', () => {
                    draggedItem = item;
                    item.classList.add('opacity-60');
                });
                item.addEventListener('dragend', async () => {
                    item.classList.remove('opacity-60');
                    if (draggedItem) {
                        await persistOrder();
                        draggedItem = null;
                    }
                });
                item.addEventListener('dragover', (event) => {
                    event.preventDefault();
                    if (!draggedItem || draggedItem === item) return;
                    const rect = item.getBoundingClientRect();
                    const insertAfter = event.clientY > rect.top + rect.height / 2;
                    list.insertBefore(draggedItem, insertAfter ? item.nextSibling : item);
                });
            });
        })();
    </script>
@endsection
