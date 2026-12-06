@php
    $categoriesLabels = [
        'fruits' => 'Fruits',
        'legumes' => 'Légumes',
        'cereales' => 'Céréales',
        'produits_laitiers' => 'Produits laitiers',
        'viandes' => 'Viandes',
        'poissons' => 'Poissons',
        'huiles' => 'Huiles',
        'miel' => 'Miel',
        'autres' => 'Autres',
    ];
    $selectedCategorie = old('categorie', $produit?->categorie);
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-6 space-y-5 rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)] sm:p-8">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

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
            <x-label for="nom" value="Nom du produit" />
            <x-input
                id="nom"
                name="nom"
                value="{{ old('nom', $produit?->nom) }}"
                required
                minlength="3"
                maxlength="100"
                pattern="[\p{L}\p{N}\s\-'’]+"
                :invalid="$errors->has('nom')"
                class="mt-2"
            />
            <x-input-error :messages="$errors->get('nom')" />
        </div>

        <div class="sm:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <x-label for="description" value="Description" />
                <span id="produit-description-counter" class="font-mono text-xs text-on-surface-variant">0 / 2000</span>
            </div>
            <div class="mt-2 flex flex-wrap items-center gap-2 rounded-2xl border border-outline-variant bg-surface-container-low p-3">
                <input
                    type="text"
                    id="ia-mots-cles"
                    maxlength="150"
                    placeholder="3 mots-clés (ex. bio, pressée à froid, Sfax)"
                    class="min-w-[200px] flex-1 rounded-full border border-outline-variant bg-surface px-3.5 py-2 text-xs text-on-surface focus:border-primary focus:outline-none"
                >
                <select id="ia-langue" class="rounded-full border border-outline-variant bg-surface px-3 py-2 text-xs text-on-surface">
                    <option value="fr">FR</option>
                    <option value="en">EN</option>
                    <option value="ar">AR</option>
                </select>
                <button
                    type="button"
                    id="btn-generer-description"
                    class="inline-flex items-center gap-1.5 rounded-full bg-primary px-4 py-2 font-label text-xs font-semibold text-on-primary transition-colors hover:bg-forest-green"
                >
                    <span class="material-symbols-outlined text-base" aria-hidden="true">auto_awesome</span>
                    <span>Générer une description</span>
                </button>
            </div>
            <p id="ia-description-feedback" class="mt-1 hidden text-xs text-error"></p>
            <textarea
                id="description"
                name="description"
                rows="5"
                required
                minlength="20"
                maxlength="2000"
                class="mt-2 w-full rounded-xl border {{ $errors->has('description') ? 'border-error focus:border-error focus:ring-error-container' : 'border-outline-variant focus:border-primary focus:ring-primary-container' }} px-4 py-3 text-sm text-on-surface focus:outline-none focus:ring-2"
            >{{ old('description', $produit?->description) }}</textarea>
            <x-input-error :messages="$errors->get('description')" />
        </div>

        <div>
            <x-label for="categorie" value="Catégorie" />
            <select
                id="categorie"
                name="categorie"
                required
                class="mt-2 w-full rounded-xl border {{ $errors->has('categorie') ? 'border-error focus:border-error focus:ring-error-container' : 'border-outline-variant focus:border-primary focus:ring-primary-container' }} bg-surface px-4 py-3 text-sm text-on-surface focus:outline-none focus:ring-2"
            >
                <option value="">Sélectionner une catégorie</option>
                @foreach ($categoriesLabels as $value => $labelText)
                    <option value="{{ $value }}" @selected($selectedCategorie === $value)>{{ $labelText }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('categorie')" />
        </div>

        <div>
            <x-label for="origine" value="Origine" />
            <x-input
                id="origine"
                name="origine"
                value="{{ old('origine', $produit?->origine) }}"
                required
                minlength="2"
                maxlength="100"
                :invalid="$errors->has('origine')"
                class="mt-2"
            />
            <x-input-error :messages="$errors->get('origine')" />
        </div>

        <div>
            <x-label for="prix" value="Prix (DT)" />
            <x-input
                id="prix"
                name="prix"
                type="number"
                step="0.01"
                min="0.01"
                max="99999.99"
                value="{{ old('prix', $produit?->prix) }}"
                required
                :invalid="$errors->has('prix')"
                class="mt-2 font-mono"
            />
            <x-input-error :messages="$errors->get('prix')" />
        </div>

        <div>
            <x-label for="label" value="Label" />
            <select
                id="label"
                name="label"
                required
                class="mt-2 w-full rounded-xl border {{ $errors->has('label') ? 'border-error focus:border-error focus:ring-error-container' : 'border-outline-variant focus:border-primary focus:ring-primary-container' }} bg-surface px-4 py-3 text-sm text-on-surface focus:outline-none focus:ring-2"
            >
                <option value="">Sélectionner</option>
                @foreach ($labels as $label)
                    <option value="{{ $label->value }}" @selected(old('label', $produit?->label?->value) === $label->value)>{{ $label->label() }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('label')" />
        </div>

        <div>
            <x-label for="statut" value="Statut" />
            <select
                id="statut"
                name="statut"
                required
                class="mt-2 w-full rounded-xl border {{ $errors->has('statut') ? 'border-error focus:border-error focus:ring-error-container' : 'border-outline-variant focus:border-primary focus:ring-primary-container' }} bg-surface px-4 py-3 text-sm text-on-surface focus:outline-none focus:ring-2"
            >
                <option value="brouillon" @selected(old('statut', $produit?->statut ?? 'brouillon') === 'brouillon')>Brouillon</option>
                <option value="publie" @selected(old('statut', $produit?->statut) === 'publie')>Publié</option>
            </select>
            <x-input-error :messages="$errors->get('statut')" />
        </div>

        <div>
            <x-label for="image" value="{{ $produit ? 'Image (facultative)' : 'Image (obligatoire)' }}" />
            <input
                id="image"
                name="image"
                type="file"
                accept="image/jpeg,image/png,image/webp,image/*"
                @if (! $produit) required @endif
                class="mt-2 block w-full rounded-xl border {{ $errors->has('image') ? 'border-error' : 'border-outline-variant' }} p-2 text-sm"
            >
            <p id="produit-image-client-error" class="mt-1 hidden text-xs text-error"></p>
            <x-input-error :messages="$errors->get('image')" />
            <img
                id="produit-image-preview"
                src="{{ $produit?->image ? asset('storage/'.$produit->image) : '' }}"
                alt="Aperçu du produit"
                class="{{ $produit?->image ? '' : 'hidden' }} mt-3 h-36 w-full rounded-xl border border-outline-variant object-cover"
            >
        </div>
    </div>

    <x-button>{{ $produit ? 'Mettre à jour' : 'Créer le produit' }}</x-button>
</form>

<script>
    (() => {
        const desc = document.getElementById('description');
        const counter = document.getElementById('produit-description-counter');
        if (desc && counter) {
            const updateCounter = () => {
                counter.textContent = `${desc.value.length} / 2000`;
            };
            desc.addEventListener('input', updateCounter);
            updateCounter();
        }

        const btnIa = document.getElementById('btn-generer-description');
        const motsClesInput = document.getElementById('ia-mots-cles');
        const langueSelect = document.getElementById('ia-langue');
        const nomInput = document.getElementById('nom');
        const iaFeedback = document.getElementById('ia-description-feedback');
        if (btnIa && desc && nomInput && motsClesInput && langueSelect && iaFeedback) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
            btnIa.addEventListener('click', async () => {
                iaFeedback.classList.add('hidden');
                btnIa.disabled = true;
                try {
                    const res = await fetch('{{ route('produits.generer-description') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({
                            nom: nomInput.value,
                            mots_cles: motsClesInput.value,
                            langue: langueSelect.value,
                        }),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        iaFeedback.textContent = data.message ?? 'Impossible de générer la description.';
                        iaFeedback.classList.remove('hidden');
                        return;
                    }
                    desc.value = data.description ?? '';
                    desc.dispatchEvent(new Event('input'));
                } catch {
                    iaFeedback.textContent = 'Erreur réseau lors de la génération.';
                    iaFeedback.classList.remove('hidden');
                } finally {
                    btnIa.disabled = false;
                }
            });
        }

        const fileInput = document.getElementById('image');
        const preview = document.getElementById('produit-image-preview');
        const clientError = document.getElementById('produit-image-client-error');
        if (fileInput && preview && clientError) {
            fileInput.addEventListener('change', () => {
                clientError.classList.add('hidden');
                clientError.textContent = '';
                const file = fileInput.files?.[0];
                if (!file) return;

                const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowedTypes.includes(file.type)) {
                    clientError.textContent = 'Format non supporté : utilisez JPG, PNG ou WEBP.';
                    clientError.classList.remove('hidden');
                    fileInput.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    clientError.textContent = 'L’image dépasse la taille maximale autorisée de 2 Mo.';
                    clientError.classList.remove('hidden');
                    fileInput.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    preview.src = String(e.target?.result ?? '');
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            });
        }
    })();
</script>
