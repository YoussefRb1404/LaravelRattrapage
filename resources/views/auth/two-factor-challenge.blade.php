@extends('layouts.auth')
@section('title', 'Double authentification · TraceVerte')
@section('content')
    <div class="mb-6">
        <h1 class="font-headline text-2xl font-bold text-on-surface">Double authentification</h1>
        <p id="otp-copy" class="mt-1 text-sm text-on-surface-variant">Saisissez le code fourni par votre application d'authentification.</p>
        <p id="recovery-copy" class="mt-1 hidden text-sm text-on-surface-variant">Saisissez l'un de vos codes de récupération.</p>
    </div>

    <form method="POST" action="{{ route('two-factor.login.store') }}" class="space-y-5">
        @csrf
        <div id="otp-field">
            <x-label for="code" value="Code à 6 chiffres" />
            <x-input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" class="mt-2 font-mono" />
            <x-input-error :messages="$errors->get('code')" />
        </div>

        <div id="recovery-field" class="hidden">
            <x-label for="recovery_code" value="Code de récupération" />
            <x-input id="recovery_code" name="recovery_code" autocomplete="off" class="mt-2 font-mono" />
            <x-input-error :messages="$errors->get('recovery_code')" />
        </div>

        <x-button>Vérifier</x-button>
    </form>

    <button type="button" id="toggle-code" class="mt-5 w-full text-center text-sm font-semibold text-primary hover:text-forest-green">
        Utiliser un code de récupération
    </button>

    <script>
        const toggle = document.getElementById('toggle-code');
        const otpField = document.getElementById('otp-field');
        const recoveryField = document.getElementById('recovery-field');
        const otpCopy = document.getElementById('otp-copy');
        const recoveryCopy = document.getElementById('recovery-copy');

        toggle.addEventListener('click', () => {
            const recoveryMode = recoveryField.classList.toggle('hidden') === false;
            otpField.classList.toggle('hidden', recoveryMode);
            otpCopy.classList.toggle('hidden', recoveryMode);
            recoveryCopy.classList.toggle('hidden', !recoveryMode);
            toggle.textContent = recoveryMode ? 'Utiliser le code OTP' : 'Utiliser un code de récupération';
        });
    </script>
@endsection
