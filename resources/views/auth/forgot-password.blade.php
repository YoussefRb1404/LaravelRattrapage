@extends('layouts.auth')
@section('title', 'Mot de passe oublié · TraceVerte')
@section('content')
    <div class="mb-6">
        <h1 class="font-headline text-2xl font-bold text-on-surface">Réinitialiser votre mot de passe</h1>
        <p class="mt-1 text-sm leading-6 text-on-surface-variant">Saisissez votre e-mail. Nous vous enverrons un lien sécurisé.</p>
    </div>

    @if (session('status'))
        <x-alert class="mb-5">{{ session('status') }}</x-alert>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <x-label for="email" value="Adresse e-mail" />
            <x-input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="mt-2" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <x-button>Envoyer le lien</x-button>
    </form>

    <a href="{{ route('login') }}" class="mt-6 block text-center text-sm font-semibold text-primary hover:text-forest-green">Retour à la connexion</a>
@endsection
