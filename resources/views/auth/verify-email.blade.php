@extends('layouts.auth')
@section('title', 'Vérification e-mail · TraceVerte')
@section('content')
    <div class="mb-6">
        <h1 class="font-headline text-2xl font-bold text-on-surface">Vérifiez votre adresse e-mail</h1>
        <p class="mt-2 text-sm leading-6 text-on-surface-variant">Un lien de vérification a été envoyé à votre adresse. Consultez votre boîte mail avant de poursuivre.</p>
    </div>

    @if (session('status') === 'verification-link-sent')
        <x-alert class="mb-5">Un nouveau lien de vérification vient d'être envoyé.</x-alert>
    @endif

    <div class="space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-button>Renvoyer l'e-mail de vérification</x-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full rounded-full border border-outline-variant px-5 py-3 text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">Se déconnecter</button>
        </form>
    </div>
@endsection
