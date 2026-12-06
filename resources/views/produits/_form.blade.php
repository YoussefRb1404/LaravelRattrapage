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
            <div class="flex items-center justify-between gap-2">
                <x-label for="description" value="Description" />
                <span id="produit-description-counter" class="font-mono text-xs text-on-surface-variant">0 / 2000</span>
            </div>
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
