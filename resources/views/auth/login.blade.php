@extends('layouts.auth')
@section('title', 'Connexion · TraceVerte')
@section('content')
    <div class="mb-6">
        <h1 class="font-headline text-2xl font-bold text-on-surface">Bon retour</h1>
        <p class="mt-1 text-sm text-on-surface-variant">Connectez-vous à votre espace TraceVerte.</p>
    </div>

    @if (session('status'))
        <x-alert class="mb-5">{{ session('status') }}</x-alert>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf
        <div>
            <x-label for="email" value="Adresse e-mail" />
            <x-input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="mt-2" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-label for="password" value="Mot de passe" />
            <x-input id="password" name="password" type="password" required autocomplete="current-password" class="mt-2" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex items-center justify-between gap-4 text-sm">
            <label class="flex items-center gap-2 text-on-surface-variant">
                <input type="checkbox" name="remember" class="rounded border-outline-variant text-primary focus:ring-primary-container">
                Se souvenir de moi
            </label>
            <a href="{{ route('password.request') }}" class="font-semibold text-primary hover:text-forest-green">Mot de passe oublié ?</a>
        </div>

        <x-button>Se connecter</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-on-surface-variant">
        Nouveau sur TraceVerte ?
        <a href="{{ route('register') }}" class="font-semibold text-primary hover:text-forest-green">Créer un compte</a>
    </p>
@endsection
