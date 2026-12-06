@extends('layouts.app')
@section('title', $produit->nom.' · TraceVerte')

@section('content')
    <section class="relative overflow-hidden border-b border-surface-container bg-surface py-12">
        <svg class="pointer-events-none absolute -top-24 -right-24 h-[420px] w-[420px] text-pale-green opacity-80" viewBox="0 0 500 500" fill="currentColor" aria-hidden="true">
            <path d="M415,289Q392,378,308,421Q224,464,142,415Q60,366,57,264Q54,162,135,98Q216,34,312,67Q408,100,423,190Q438,280,415,289Z" />
        </svg>

        <div class="relative z-10 mx-auto max-w-[1280px] px-6 lg:px-8">
            <a href="{{ route('produits.index') }}" class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-xs font-semibold text-primary transition-colors hover:bg-surface-container-low">
                <span>← Tous les produits</span>
            </a>

            <div class="mt-6 grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl border border-outline-variant bg-surface-container-low p-3 shadow-[0_20px_48px_rgba(27,67,50,0.08)]">
                        @if ($produit->image)
                            <img src="{{ asset('storage/'.$produit->image) }}" alt="{{ $produit->nom }}" class="h-[380px] w-full rounded-2xl object-cover">
                        @else
                            <div class="flex h-[380px] items-center justify-center rounded-2xl bg-surface text-primary">
                                <span class="material-symbols-outlined text-7xl" aria-hidden="true">eco</span>
                            </div>
                        @endif
                        <div class="mt-3 flex items-center justify-between gap-3 rounded-2xl border border-outline-variant bg-surface px-4 py-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <x-badge-label :label="$produit->label" />
                                <x-eco-badge :grade="$produit->eco_grade" :score="$produit->eco_score" />
                            </div>
                            <span class="font-mono text-xs font-medium text-primary">
                                {{ number_format($produit->empreinte_totale, 2, ',', ' ') }} kg CO₂e
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col justify-between lg:col-span-7">
                    <div>
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1 font-label text-xs font-semibold text-on-primary-container">
                                    {{ $produit->categorie }} · {{ $produit->origine }}
                                </span>
                                <h1 class="mt-3 font-display text-3xl font-bold tracking-tight text-on-surface lg:text-4xl">{{ $produit->nom }}</h1>
                                @if ($produit->user)
                                    <p class="mt-2 text-sm text-on-surface-variant">
                                        Producteur : <span class="font-semibold text-on-surface">{{ $produit->user->organization ?: $produit->user->name }}</span>
                                    </p>
                                @endif
                            </div>

                            @can('update', $produit)
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('produits.etapes.index', $produit) }}" class="rounded-full bg-primary-container px-4 py-2 font-label text-sm font-semibold text-on-primary-container transition-colors hover:bg-mint">
                                        Gérer les étapes
                                    </a>
                                    <a href="{{ route('produits.edit', $produit) }}" class="rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                                        Modifier
                                    </a>
                                </div>
                            @endcan
                        </div>

                        <p class="mt-5 text-base leading-7 text-on-surface-variant lg:text-lg">{{ $produit->description }}</p>

                        <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <div class="rounded-2xl border border-outline-variant bg-surface-container-low p-5">
                                <p class="font-label text-xs font-semibold text-on-surface-variant">Prix</p>
                                <p class="mt-1 font-display text-2xl font-bold text-forest-green">{{ number_format((float) $produit->prix, 2, ',', ' ') }} DT</p>
                            </div>
                            <div class="rounded-2xl border border-outline-variant bg-surface-container-low p-5">
                                <p class="font-label text-xs font-semibold text-on-surface-variant">Distance totale</p>
                                <p class="mt-1 font-display text-2xl font-bold text-forest-green">{{ number_format($produit->distance_totale, 2, ',', ' ') }} km</p>
                            </div>
                            <div class="rounded-2xl border border-outline-variant bg-surface-container-low p-5">
                                <p class="font-label text-xs font-semibold text-on-surface-variant">Empreinte carbone</p>
                                <p class="mt-1 font-display text-2xl font-bold text-forest-green">{{ number_format($produit->empreinte_totale, 2, ',', ' ') }} kg</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-surface-container pt-5">
                        <a href="{{ route('produits.pdf', $produit) }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-2.5 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green">
                            <span class="material-symbols-outlined text-lg" aria-hidden="true">picture_as_pdf</span>
                            <span>Fiche de traçabilité PDF</span>
                        </a>

                        @can('update', $produit)
                            <button
                                type="button"
                                onclick="document.getElementById('qr-modal-{{ $produit->id }}').classList.toggle('hidden')"
                                class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface px-5 py-2.5 font-label text-sm font-semibold text-primary transition-colors hover:bg-surface-container-low"
                            >
                                <span class="material-symbols-outlined text-lg" aria-hidden="true">qr_code_2</span>
                                <span>Générer le QR code</span>
                            </button>
                        @endcan

                        @can('update', $produit)
                            <form method="POST" action="{{ route('produits.greenwashing', $produit) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface px-5 py-2.5 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                                    <span class="material-symbols-outlined text-lg" aria-hidden="true">gpp_maybe</span>
                                    <span>Analyser</span>
                                </button>
                            </form>
                        @endcan

                        @can('delete', $produit)
                            <button type="button" onclick="document.getElementById('delete-produit-{{ $produit->id }}').showModal()" class="rounded-full border border-error/30 px-4 py-2.5 font-label text-sm font-semibold text-error transition-colors hover:bg-error-container">
                                Supprimer ce produit
                            </button>
                            <x-confirm-modal id="delete-produit-{{ $produit->id }}" title="Supprimer ce produit" message="Le produit et ses étapes seront supprimés définitivement après cette confirmation." :action="route('produits.destroy', $produit)" />
                        @endcan
                    </div>

                    @if ($produit->analyseGreenwashing)
                        @php
                            $gw = $produit->analyseGreenwashing;
                            $gwClasses = match ($gw->niveau) {
                                'eleve' => 'border-error/30 bg-error-container/50 text-on-error-container',
                                'moyen' => 'border-warning/30 bg-surface-container-low text-on-surface',
                                default => 'border-outline-variant bg-primary-container/30 text-on-primary-container',
                            };
                        @endphp
                        <div class="mt-5 rounded-2xl border p-4 {{ $gwClasses }}">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-label text-xs font-semibold uppercase">Analyse anti-greenwashing · Risque {{ $gw->niveau }} ({{ $gw->score_risque }}/100)</span>
                                <span class="font-mono text-xs">{{ $gw->analyse_le?->translatedFormat('d/m/Y H:i') }}</span>
                            </div>
                            <p class="mt-1 text-sm">{{ $gw->resume }}</p>
                            @if (! empty($gw->alertes))
                                <ul class="mt-2 list-disc space-y-1 pl-5 text-xs">
                                    @foreach ($gw->alertes as $alerte)
                                        <li>{{ $alerte['message'] ?? '' }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif

                    @can('update', $produit)
                        <div id="qr-modal-{{ $produit->id }}" class="mt-4 hidden rounded-2xl border border-outline-variant bg-surface-container-low p-5">
                            <div class="flex flex-col items-center gap-4 sm:flex-row">
                                <img src="{{ route('produits.qrcode', $produit) }}" alt="QR Code {{ $produit->nom }}" class="h-36 w-36 rounded-xl border border-outline-variant bg-surface p-2">
                                <div class="space-y-2 text-center sm:text-left">
                                    <p class="font-headline text-base font-bold text-on-surface">QR Code TraceVerte</p>
                                    <p class="text-xs text-on-surface-variant">Pointe vers la fiche publique : <span class="font-mono text-primary">{{ route('produits.show', $produit) }}</span></p>
                                    <a href="{{ route('produits.qrcode', [$produit, 'download' => 1]) }}" class="inline-flex items-center gap-1.5 rounded-full bg-primary px-4 py-2 font-label text-xs font-semibold text-on-primary hover:bg-forest-green">
                                        Télécharger le QR code (SVG)
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface-container-low py-14">
        <div class="mx-auto max-w-[1280px] px-6 lg:px-8">
            <div class="mb-8 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1 font-label text-xs font-semibold text-on-primary-container">
                    Traçabilité vérifiée
                </span>
                <h2 class="mt-3 font-headline text-3xl font-bold text-on-surface">Le parcours du produit</h2>
                <p class="mt-2 text-base text-on-surface-variant">Chaque étape du circuit alimentaire est documentée avec sa distance et ses émissions mesurées.</p>
            </div>
            <x-timeline :etapes="$produit->etapes" />

            @php
                $etapesGeo = $produit->etapes->filter(fn ($e) => $e->latitude !== null && $e->longitude !== null)->values();
            @endphp

            @if ($etapesGeo->isNotEmpty())
                <div class="mt-10 rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)]">
                    <h3 class="font-headline text-xl font-bold text-on-surface">Carte interactive du parcours</h3>
                    <p class="mt-1 text-xs text-on-surface-variant">Visualisation géographique des étapes géolocalisées.</p>
                    <div id="tv-leaflet-map" class="mt-4 h-80 w-full rounded-2xl border border-outline-variant"></div>
                </div>

                @php
                    $mapPoints = $etapesGeo->map(fn ($e): array => [
                        'lat' => (float) $e->latitude,
                        'lng' => (float) $e->longitude,
                        'label' => "Étape {$e->ordre} · {$e->type->label()} — {$e->lieu}",
                    ]);
                @endphp
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                <script>
                    (() => {
                        if (typeof L === 'undefined') return;
                        const points = @json($mapPoints);
                        if (!points.length) return;

                        const map = L.map('tv-leaflet-map').setView([points[0].lat, points[0].lng], 6);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap',
                        }).addTo(map);

                        const latlngs = points.map((p) => [p.lat, p.lng]);
                        latlngs.forEach((coord, idx) => {
                            L.marker(coord).addTo(map).bindPopup(points[idx].label);
                        });
                        if (latlngs.length > 1) {
                            const line = L.polyline(latlngs, { color: '#2D6A4F', weight: 4 }).addTo(map);
                            map.fitBounds(line.getBounds(), { padding: [24, 24] });
                        }
                    })();
                </script>
            @endif
        </div>
    </section>
@endsection
