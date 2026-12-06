@extends('layouts.auth')
@section('title', 'Mon profil · TraceVerte')
@section('content')
    <div class="mb-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="font-label text-xs font-semibold uppercase text-primary">Mon compte</p>
                <h1 class="mt-1 font-headline text-2xl font-bold text-on-surface">Profil TraceVerte</h1>
            </div>
            <a href="{{ route('home') }}" class="rounded-full border border-outline-variant px-4 py-2 text-xs font-semibold text-on-surface hover:bg-surface-container-low">Accueil</a>
        </div>
    </div>

    @if (session('status'))
        <x-alert class="mb-5">{{ session('status') }}</x-alert>
    @endif

    @if ($errors->any())
        <x-alert type="error" class="mb-5">Veuillez corriger les informations indiquées ci-dessous.</x-alert>
    @endif

    <div class="space-y-5">
        <section class="rounded-xl border border-outline-variant p-5">
            <h2 class="font-headline text-lg font-bold text-on-surface">Informations personnelles</h2>
            <form method="POST" action="{{ route('user-profile-information.update') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-label for="name" value="Nom complet" />
                    <x-input id="name" name="name" value="{{ old('name', $user->name) }}" required class="mt-2" />
                    <x-input-error :messages="$errors->updateProfileInformation->get('name')" />
                </div>

                <div>
                    <x-label for="email" value="Adresse e-mail" />
                    <x-input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-2" />
                    <x-input-error :messages="$errors->updateProfileInformation->get('email')" />
                </div>

                @if ($user->isProducteur())
                    <div>
                        <x-label for="organization" value="Nom de l'exploitation" />
                        <x-input id="organization" name="organization" value="{{ old('organization', $user->organization) }}" required class="mt-2" />
                        <x-input-error :messages="$errors->updateProfileInformation->get('organization')" />
                    </div>
                    <div>
                        <x-label for="location" value="Localisation" />
                        <x-input id="location" name="location" value="{{ old('location', $user->location) }}" required class="mt-2" />
                        <x-input-error :messages="$errors->updateProfileInformation->get('location')" />
                    </div>
                    @if (! $user->is_approved)
                        <x-alert type="error">Votre espace producteur est en attente de validation. Vous ne pouvez pas encore publier de produits.</x-alert>
                    @endif
                @endif

                <x-button>Enregistrer les informations</x-button>
            </form>
        </section>

        <section class="rounded-xl border border-outline-variant p-5">
            <h2 class="font-headline text-lg font-bold text-on-surface">Changer le mot de passe</h2>
            <form method="POST" action="{{ route('user-password.update') }}" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <x-label for="current_password" value="Mot de passe actuel" />
                    <x-input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="mt-2" />
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" />
                </div>
                <div>
                    <x-label for="password" value="Nouveau mot de passe" />
                    <x-input id="password" name="password" type="password" required autocomplete="new-password" class="mt-2" />
                    <x-input-error :messages="$errors->updatePassword->get('password')" />
                </div>
                <div>
                    <x-label for="password_confirmation" value="Confirmation" />
                    <x-input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-2" />
                </div>
                <x-button>Mettre à jour le mot de passe</x-button>
            </form>
        </section>

        <section class="rounded-xl border border-outline-variant p-5">
            <h2 class="font-headline text-lg font-bold text-on-surface">Double authentification</h2>

            @if (! $twoFactorEnabled && ! $twoFactorPending)
                <p class="mt-2 text-sm text-on-surface-variant">Renforcez la sécurité de votre compte avec une application d'authentification.</p>
                <form method="POST" action="{{ route('two-factor.enable') }}" class="mt-4">
                    @csrf
                    <x-button>Activer la double authentification</x-button>
                </form>
            @elseif ($twoFactorPending)
                <p class="mt-2 text-sm text-on-surface-variant">Scannez le QR code, puis confirmez avec un code à 6 chiffres.</p>

                <div id="two-factor-data" data-qr-url="{{ route('two-factor.qr-code') }}" data-secret-url="{{ route('two-factor.secret-key') }}" class="mt-4 flex flex-col items-center gap-4 rounded-xl bg-surface-container-low p-4">
                    <div id="two-factor-qr" class="flex min-h-48 items-center justify-center"></div>
                    <div>
                        <p class="text-xs text-on-surface-variant">Clé secrète</p>
                        <code id="two-factor-secret" class="mt-1 block break-all rounded-lg bg-surface px-3 py-2 font-mono text-xs text-primary"></code>
                    </div>
                </div>

                <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <x-label for="code" value="Code de confirmation" />
                        <x-input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" required class="mt-2 font-mono" />
                        <x-input-error :messages="$errors->get('code')" />
                    </div>
                    <x-button>Confirmer la double authentification</x-button>
                </form>

                <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-3 space-y-3">
                    @csrf
                    @method('DELETE')
                    <x-label for="cancel_two_factor_password" value="Mot de passe pour annuler" />
                    <x-input id="cancel_two_factor_password" name="password" type="password" required autocomplete="current-password" class="mt-2" />
                    <button type="submit" class="w-full rounded-full border border-outline-variant px-5 py-3 text-sm font-semibold text-on-surface hover:bg-surface-container-low">Annuler</button>
                </form>

            @else
                <x-alert class="mt-3">La double authentification est activée.</x-alert>

                @if (! empty($recoveryCodes))
                    <div class="mt-4 rounded-xl bg-surface-container-low p-4">
                        <p class="font-label text-sm font-semibold text-on-surface">Codes de récupération</p>
                        <div class="mt-3 grid grid-cols-2 gap-2">
                            @foreach ($recoveryCodes as $code)
                                <code class="rounded-lg bg-surface px-3 py-2 text-center font-mono text-xs text-primary">{{ $code }}</code>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('two-factor.recovery-codes') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full rounded-full border border-primary px-5 py-3 text-sm font-semibold text-primary hover:bg-primary-container/30">Régénérer les codes de récupération</button>
                </form>

                <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-3 space-y-3">
                    @csrf
                    @method('DELETE')
                    <x-label for="two_factor_password" value="Mot de passe pour désactiver" />
                    <x-input id="two_factor_password" name="password" type="password" required autocomplete="current-password" class="mt-2" />
                    <button type="submit" class="w-full rounded-full border border-error/30 px-5 py-3 text-sm font-semibold text-error hover:bg-error-container">Désactiver la double authentification</button>
                </form>
            @endif
        </section>

        <section class="rounded-xl border border-error/20 p-5">
            <h2 class="font-headline text-lg font-bold text-error">Supprimer le compte</h2>
            <p class="mt-2 text-sm text-on-surface-variant">Cette action est définitive. Saisissez votre mot de passe pour confirmer.</p>

            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 space-y-4">
                @csrf
                @method('DELETE')
                <div>
                    <x-label for="delete_password" value="Mot de passe" />
                    <x-input id="delete_password" name="password" type="password" required autocomplete="current-password" class="mt-2" />
                    <x-input-error :messages="$errors->get('password')" />
                </div>
                <button type="submit" class="w-full rounded-full bg-error px-5 py-3 text-sm font-semibold text-on-primary hover:opacity-90">Supprimer définitivement mon compte</button>
            </form>
        </section>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full rounded-full border border-outline-variant px-5 py-3 text-sm font-semibold text-on-surface hover:bg-surface-container-low">Se déconnecter</button>
        </form>
    </div>
@endsection
