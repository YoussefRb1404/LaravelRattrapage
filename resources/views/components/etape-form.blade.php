@props([
    'action',
    'method' => 'POST',
    'etape' => null,
    'produit' => null,
    'produits',
    'types',
    'defaultOrdre' => 1,
    'nextOrderByProduit' => null,
])

@php
    $selectedProduitId = (int) old('produit_id', $etape?->produit_id ?? $produit?->id ?? 0);
    $ordreValue = old('ordre', $etape?->ordre ?? $defaultOrdre ?? 1);
@endphp

<form
    method="POST"
    action="{{ $action }}"
    class="mt-6 space-y-5 rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)] sm:p-8"
>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <x-alert type="error">
            <p class="font-semibold">Veuillez corriger les erreurs suivantes avant de continuer :</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <x-label for="produit_id" value="Produit parent" />
            <select
                id="produit_id"
                name="produit_id"
                required
                @if ($nextOrderByProduit !== null) data-next-orders='@json($nextOrderByProduit)' @endif
                class="mt-2 w-full rounded-xl border {{ $errors->has('produit_id') ? 'border-error focus:border-error focus:ring-error-container' : 'border-outline-variant focus:border-primary focus:ring-primary-container' }} bg-surface px-4 py-3 text-[15px] text-on-surface focus:ring-2 focus:outline-none"
            >
                <option value="">Sélectionner un produit</option>
                @foreach ($produits as $item)
                    <option value="{{ $item->id }}" @selected($selectedProduitId === (int) $item->id)>{{ $item->nom }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('produit_id')" />
        </div>

        <div>
            <x-label for="type" value="Type d'étape" />
            <select
                id="type"
                name="type"
                required
                class="mt-2 w-full rounded-xl border {{ $errors->has('type') ? 'border-error focus:border-error focus:ring-error-container' : 'border-outline-variant focus:border-primary focus:ring-primary-container' }} bg-surface px-4 py-3 text-[15px] text-on-surface focus:ring-2 focus:outline-none"
            >
                <option value="">Sélectionner un type</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(old('type', $etape?->type?->value) === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('type')" />
        </div>

        <div>
            <x-label for="ordre" value="Ordre dans le parcours" />
            <x-input id="ordre" name="ordre" type="number" min="1" max="50" value="{{ $ordreValue }}" required :invalid="$errors->has('ordre')" class="mt-2 font-mono" />
            <x-input-error :messages="$errors->get('ordre')" />
        </div>

        <div>
            <x-label for="acteur" value="Acteur (ferme, atelier, transporteur...)" />
            <x-input id="acteur" name="acteur" value="{{ old('acteur', $etape?->acteur) }}" required minlength="2" maxlength="120" :invalid="$errors->has('acteur')" class="mt-2" />
            <x-input-error :messages="$errors->get('acteur')" />
        </div>

        <div>
            <x-label for="lieu" value="Lieu" />
            <x-input id="lieu" name="lieu" value="{{ old('lieu', $etape?->lieu) }}" required minlength="2" maxlength="150" :invalid="$errors->has('lieu')" class="mt-2" />
            <x-input-error :messages="$errors->get('lieu')" />
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <x-label for="latitude" value="Latitude (optionnel)" />
                <x-input id="latitude" name="latitude" type="number" step="0.000001" min="-90" max="90" value="{{ old('latitude', $etape?->latitude) }}" :invalid="$errors->has('latitude')" class="mt-2 font-mono" />
                <x-input-error :messages="$errors->get('latitude')" />
            </div>
            <div>
                <x-label for="longitude" value="Longitude (optionnel)" />
                <x-input id="longitude" name="longitude" type="number" step="0.000001" min="-180" max="180" value="{{ old('longitude', $etape?->longitude) }}" :invalid="$errors->has('longitude')" class="mt-2 font-mono" />
                <x-input-error :messages="$errors->get('longitude')" />
            </div>
        </div>

        <div>
            <x-label for="date_etape" value="Date de l'étape" />
            <x-input id="date_etape" name="date_etape" type="date" min="2000-01-01" max="{{ now()->toDateString() }}" value="{{ old('date_etape', $etape?->date_etape?->format('Y-m-d')) }}" required :invalid="$errors->has('date_etape')" class="mt-2" />
            <x-input-error :messages="$errors->get('date_etape')" />
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <x-label for="distance_km" value="Distance (km)" />
                <x-input id="distance_km" name="distance_km" type="number" step="0.01" min="0" max="20000" value="{{ old('distance_km', $etape?->distance_km ?? '0') }}" required :invalid="$errors->has('distance_km')" class="mt-2 font-mono" />
                <x-input-error :messages="$errors->get('distance_km')" />
            </div>
            <div>
                <x-label for="co2_kg" value="CO₂ (kg)" />
                <x-input id="co2_kg" name="co2_kg" type="number" step="0.01" min="0" max="100000" value="{{ old('co2_kg', $etape?->co2_kg ?? '0') }}" required :invalid="$errors->has('co2_kg')" class="mt-2 font-mono" />
                <x-input-error :messages="$errors->get('co2_kg')" />
            </div>
        </div>

        <div class="sm:col-span-2">
            <div class="flex items-center justify-between gap-2">
                <x-label for="description" value="Description / preuves d'étape" />
                <span id="etape-description-counter" class="font-mono text-xs text-on-surface-variant">0 / 1000</span>
            </div>
            <textarea
                id="description"
                name="description"
                rows="4"
                maxlength="1000"
                class="mt-2 w-full rounded-xl border {{ $errors->has('description') ? 'border-error focus:border-error focus:ring-error-container' : 'border-outline-variant focus:border-primary focus:ring-primary-container' }} bg-surface px-4 py-3 text-[15px] text-on-surface focus:ring-2 focus:outline-none"
            >{{ old('description', $etape?->description) }}</textarea>
            <x-input-error :messages="$errors->get('description')" />
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-3 pt-2">
        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-3 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green">
            {{ $etape ? 'Mettre à jour l’étape' : 'Ajouter l’étape' }}
        </button>
        <a href="{{ $produit ? route('produits.etapes.index', $produit) : route('produits.index') }}" class="rounded-full border border-outline-variant px-5 py-3 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
            Annuler
        </a>
    </div>
</form>

<script>
    (() => {
        const desc = document.getElementById('description');
        const counter = document.getElementById('etape-description-counter');
        if (desc && counter) {
            const updateCounter = () => {
                counter.textContent = `${desc.value.length} / 1000`;
            };
            desc.addEventListener('input', updateCounter);
            updateCounter();
        }
    })();
</script>

@if ($nextOrderByProduit !== null)
    <script>
        (() => {
            const select = document.getElementById('produit_id');
            const ordreInput = document.getElementById('ordre');
            if (!select || !ordreInput || !select.dataset.nextOrders) return;
            const nextOrders = JSON.parse(select.dataset.nextOrders);
            select.addEventListener('change', () => {
                const next = nextOrders[select.value];
                if (next) {
                    ordreInput.value = next;
                }
            });
        })();
    </script>
@endif
