<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="mt-6 space-y-5 rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)] sm:p-8">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div class="sm:col-span-2"><x-label for="nom" value="Nom du produit" /><x-input id="nom" name="nom" value="{{ old('nom', $produit?->nom) }}" required class="mt-2" /><x-input-error :messages="$errors->get('nom')" /></div>
        <div class="sm:col-span-2"><x-label for="description" value="Description" /><textarea id="description" name="description" rows="5" required class="mt-2 w-full rounded-xl border border-outline-variant px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary-container">{{ old('description', $produit?->description) }}</textarea><x-input-error :messages="$errors->get('description')" /></div>
        <div><x-label for="categorie" value="Catégorie" /><x-input id="categorie" name="categorie" value="{{ old('categorie', $produit?->categorie) }}" required class="mt-2" /><x-input-error :messages="$errors->get('categorie')" /></div>
        <div><x-label for="origine" value="Origine" /><x-input id="origine" name="origine" value="{{ old('origine', $produit?->origine) }}" required class="mt-2" /><x-input-error :messages="$errors->get('origine')" /></div>
        <div><x-label for="prix" value="Prix (DT)" /><x-input id="prix" name="prix" type="number" step="0.01" min="0" value="{{ old('prix', $produit?->prix) }}" required class="mt-2" /><x-input-error :messages="$errors->get('prix')" /></div>
        <div><x-label for="label" value="Label" /><select id="label" name="label" required class="mt-2 w-full rounded-xl border border-outline-variant px-4 py-3 text-sm"><option value="">Sélectionner</option>@foreach ($labels as $label)<option value="{{ $label->value }}" @selected(old('label', $produit?->label?->value) === $label->value)>{{ $label->label() }}</option>@endforeach</select><x-input-error :messages="$errors->get('label')" /></div>
        <div><x-label for="statut" value="Statut" /><select id="statut" name="statut" required class="mt-2 w-full rounded-xl border border-outline-variant px-4 py-3 text-sm"><option value="brouillon" @selected(old('statut', $produit?->statut ?? 'brouillon') === 'brouillon')>Brouillon</option><option value="publie" @selected(old('statut', $produit?->statut) === 'publie')>Publié</option></select><x-input-error :messages="$errors->get('statut')" /></div>
        <div><x-label for="image" value="Image" /><input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-2 block w-full text-sm"><x-input-error :messages="$errors->get('image')" />@if ($produit?->image)<img src="{{ asset('storage/'.$produit->image) }}" alt="Image actuelle" class="mt-3 h-32 w-full rounded-xl object-cover">@endif</div>
    </div>

    <x-button>{{ $produit ? 'Mettre à jour' : 'Créer le produit' }}</x-button>
</form>
