@extends('layouts.auth')
@section('title', 'Inscription · TraceVerte')
@section('content')
    <div class="mb-6">
        <h1 class="font-headline text-2xl font-bold text-on-surface">Créer votre compte</h1>
        <p class="mt-1 text-sm text-on-surface-variant">Choisissez le profil adapté à votre usage.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
        @csrf

        <div>
            <x-label for="name" value="Nom complet" />
            <x-input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-2" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-label for="email" value="Adresse e-mail" />
            <x-input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-2" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <fieldset class="space-y-2">
            <legend class="mb-2 font-label text-sm font-semibold text-on-surface">Je suis</legend>
            <div class="grid gap-3 sm:grid-cols-2">
                <x-role-card value="consommateur" title="Consommateur" description="Scanner, comparer et suivre vos produits." :checked="old('role', 'consommateur') === 'consommateur'" />
                <x-role-card value="producteur" title="Producteur" description="Déclarer vos lots et leur traçabilité." :checked="old('role') === 'producteur'" />
            </div>
            <x-input-error :messages="$errors->get('role')" />
        </fieldset>

        <div id="producer-fields" class="hidden space-y-4 rounded-xl border border-outline-variant bg-surface-container-low p-4">
            <div>
                <x-label for="organization" value="Nom de l'exploitation" />
                <x-input id="organization" name="organization" type="text" value="{{ old('organization') }}" autocomplete="organization" class="mt-2" />
                <x-input-error :messages="$errors->get('organization')" />
            </div>
            <div>
                <x-label for="location" value="Localisation" />
                <x-input id="location" name="location" type="text" value="{{ old('location') }}" placeholder="Ex. Drôme (26)" class="mt-2" />
                <x-input-error :messages="$errors->get('location')" />
            </div>
            <p class="text-xs leading-5 text-on-surface-variant">Votre compte producteur sera publié après validation par un administrateur.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-label for="password" value="Mot de passe" />
                <x-input id="password" name="password" type="password" required autocomplete="new-password" class="mt-2" />
                <x-input-error :messages="$errors->get('password')" />
            </div>
            <div>
                <x-label for="password_confirmation" value="Confirmation" />
                <x-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-2" />
            </div>
        </div>

        <x-button>Créer mon compte</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-on-surface-variant">
        Déjà inscrit ?
        <a href="{{ route('login') }}" class="font-semibold text-primary hover:text-forest-green">Se connecter</a>
    </p>

    <script>
        const producerFields = document.getElementById('producer-fields');
        const producerRadio = document.querySelector('input[name="role"][value="producteur"]');

        function toggleProducerFields() {
            producerFields.classList.toggle('hidden', !producerRadio.checked);
        }

        document.querySelectorAll('input[name="role"]').forEach((radio) => radio.addEventListener('change', toggleProducerFields));
        toggleProducerFields();
    </script>
@endsection
