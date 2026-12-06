@extends('layouts.dashboard')
@section('title', 'Mon profil · TraceVerte')

@push('head')
    @vite(['resources/js/profile.js'])
@endpush

@section('content')
    {{-- Page Hero Banner --}}
    <section class="relative overflow-hidden border-b border-surface-container bg-surface py-12">
        <svg class="pointer-events-none absolute -top-24 -right-24 h-[420px] w-[420px] text-pale-green opacity-90" viewBox="0 0 500 500" fill="currentColor" aria-hidden="true">
            <path d="M415,289Q392,378,308,421Q224,464,142,415Q60,366,57,264Q54,162,135,98Q216,34,312,67Q408,100,423,190Q438,280,415,289Z" />
        </svg>

        <div class="relative z-10 mx-auto flex max-w-[1280px] flex-col gap-5 px-6 sm:flex-row sm:items-end sm:justify-between lg:px-8">
            <div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-primary-container px-3.5 py-1.5 font-label text-xs font-semibold text-on-primary-container">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">verified_user</span>
                    <span>Mon compte · {{ ucfirst($user->role?->value ?? 'utilisateur') }}</span>
                </span>
                <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-on-surface lg:text-4xl">Profil TraceVerte</h1>
                <p class="mt-2 max-w-2xl font-body text-base text-on-surface-variant">
                    Gérez vos informations personnelles, votre mot de passe et la sécurité de votre espace.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('home.redirect') }}" class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-2.5 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">dashboard</span>
                    <span>Tableau de bord</span>
                </a>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-outline-variant bg-surface px-5 py-2.5 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                    Accueil
                </a>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-[1280px] px-6 py-10 lg:px-8">
        @if ($errors->any())
            <x-alert type="error" class="mb-6">Veuillez corriger les informations indiquées ci-dessous.</x-alert>
        @endif

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Informations personnelles --}}
            <section class="rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)] sm:p-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                        <span class="material-symbols-outlined text-2xl" aria-hidden="true">person</span>
                    </div>
                    <div>
                        <h2 class="font-headline text-xl font-bold text-on-surface">Informations personnelles</h2>
                        <p class="text-xs text-on-surface-variant">Identité et coordonnées de votre compte</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('user-profile-information.update') }}" class="mt-6 space-y-4">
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

                    <div class="pt-2">
                        <x-button>Enregistrer les informations</x-button>
                    </div>
                </form>
            </section>

            {{-- Mot de passe --}}
            <section class="rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)] sm:p-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                        <span class="material-symbols-outlined text-2xl" aria-hidden="true">lock</span>
                    </div>
                    <div>
                        <h2 class="font-headline text-xl font-bold text-on-surface">Changer le mot de passe</h2>
                        <p class="text-xs text-on-surface-variant">Sécurisez votre accès régulièrement</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('user-password.update') }}" class="mt-6 space-y-4">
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
                    <div class="pt-2">
                        <x-button>Mettre à jour le mot de passe</x-button>
                    </div>
                </form>
            </section>

            {{-- Double authentification --}}
            <section class="rounded-3xl border border-outline-variant bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)] sm:p-8">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                        <span class="material-symbols-outlined text-2xl" aria-hidden="true">security</span>
                    </div>
                    <div>
                        <h2 class="font-headline text-xl font-bold text-on-surface">Double authentification</h2>
                        <p class="text-xs text-on-surface-variant">Protection renforcée par code TOTP</p>
                    </div>
                </div>

                @if (! $twoFactorEnabled && ! $twoFactorPending)
                    <p class="mt-4 text-sm leading-6 text-on-surface-variant">Renforcez la sécurité de votre compte avec une application d'authentification.</p>
                    <form method="POST" action="{{ route('two-factor.enable') }}" class="mt-5">
                        @csrf
                        <x-button>Activer la double authentification</x-button>
                    </form>
                @elseif ($twoFactorPending)
                    <p class="mt-4 text-sm leading-6 text-on-surface-variant">Scannez le QR code, puis confirmez avec un code à 6 chiffres.</p>

                    <div id="two-factor-data" data-qr-url="{{ route('two-factor.qr-code') }}" data-secret-url="{{ route('two-factor.secret-key') }}" class="mt-4 flex flex-col items-center gap-4 rounded-2xl border border-outline-variant bg-surface-container-low p-4">
                        <div id="two-factor-qr" class="flex min-h-48 items-center justify-center"></div>
                        <div class="w-full text-center">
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
                    <x-alert class="mt-4">La double authentification est activée.</x-alert>

                    @if (! empty($recoveryCodes))
                        <div class="mt-4 rounded-2xl border border-outline-variant bg-surface-container-low p-4">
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
                        <button type="submit" class="w-full rounded-full border border-primary px-5 py-3 text-sm font-semibold text-primary transition-colors hover:bg-primary-container/30">Régénérer les codes de récupération</button>
                    </form>

                    <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-3 space-y-3">
                        @csrf
                        @method('DELETE')
                        <x-label for="two_factor_password" value="Mot de passe pour désactiver" />
                        <x-input id="two_factor_password" name="password" type="password" required autocomplete="current-password" class="mt-2" />
                        <button type="submit" class="w-full rounded-full border border-error/30 px-5 py-3 text-sm font-semibold text-error transition-colors hover:bg-error-container">Désactiver la double authentification</button>
                    </form>
                @endif
            </section>

            {{-- Suppression du compte --}}
            <section class="flex flex-col justify-between rounded-3xl border border-error/25 bg-surface p-6 shadow-[0_10px_30px_rgba(27,67,50,0.06)] sm:p-8">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-error-container text-error">
                            <span class="material-symbols-outlined text-2xl" aria-hidden="true">warning</span>
                        </div>
                        <div>
                            <h2 class="font-headline text-xl font-bold text-error">Supprimer le compte</h2>
                            <p class="text-xs text-on-surface-variant">Zone de danger · Action irréversible</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-6 text-on-surface-variant">
                        Cette action est définitive. Toutes vos données personnelles associées seront effacées après confirmation par mot de passe.
                    </p>
                </div>

                <form method="POST" action="{{ route('profile.destroy') }}" class="mt-6 space-y-4">
                    @csrf
                    @method('DELETE')
                    <div>
                        <x-label for="delete_password" value="Mot de passe" />
                        <x-input id="delete_password" name="password" type="password" required autocomplete="current-password" class="mt-2" />
                        <x-input-error :messages="$errors->get('password')" />
                    </div>
                    <button type="submit" class="w-full rounded-full bg-error px-5 py-3 font-label text-sm font-semibold text-on-primary transition-opacity hover:opacity-90">Supprimer définitivement mon compte</button>
                </form>
            </section>
        </div>
    </div>
@endsection
