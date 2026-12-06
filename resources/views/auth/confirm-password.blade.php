@extends('layouts.auth')
@section('title', 'Confirmer le mot de passe · TraceVerte')
@section('content')
    <div class="mb-6">
        <h1 class="font-headline text-2xl font-bold text-on-surface">Confirmation sécurisée</h1>
        <p class="mt-1 text-sm text-on-surface-variant">Veuillez confirmer votre mot de passe avant de continuer.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm.store') }}" class="space-y-5">
        @csrf
        <div>
            <x-label for="password" value="Mot de passe" />
            <x-input id="password" name="password" type="password" required autofocus autocomplete="current-password" class="mt-2" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <x-button>Confirmer</x-button>
    </form>
@endsection
