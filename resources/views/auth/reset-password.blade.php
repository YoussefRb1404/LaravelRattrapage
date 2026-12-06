@extends('layouts.auth')
@section('title', 'Nouveau mot de passe · TraceVerte')
@section('content')
    <div class="mb-6">
        <h1 class="font-headline text-2xl font-bold text-on-surface">Choisir un nouveau mot de passe</h1>
    </div>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-label for="email" value="Adresse e-mail" />
            <x-input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="email" class="mt-2" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div>
            <x-label for="password" value="Nouveau mot de passe" />
            <x-input id="password" name="password" type="password" required autocomplete="new-password" class="mt-2" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div>
            <x-label for="password_confirmation" value="Confirmation" />
            <x-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-2" />
        </div>
        <x-button>Mettre à jour le mot de passe</x-button>
    </form>
@endsection
