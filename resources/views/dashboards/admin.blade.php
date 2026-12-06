@extends('layouts.dashboard')
@section('title', 'Administration · TraceVerte')
@section('content')
    @if (! auth()->user()->two_factor_confirmed_at)
        <x-alert type="error" class="mb-6">Sécurité recommandée : activez la double authentification sur votre profil administrateur.</x-alert>
    @endif

    <div class="mb-8">
        <p class="font-label text-xs font-semibold uppercase text-primary">Espace administration</p>
        <h1 class="mt-1 font-headline text-3xl font-bold text-on-surface">Utilisateurs TraceVerte</h1>
    </div>

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-outline-variant bg-surface p-5"><p class="text-xs text-on-surface-variant">Producteurs</p><p class="mt-1 font-headline text-2xl font-bold text-forest-green">{{ $producerCount }}</p></div>
        <div class="rounded-2xl border border-outline-variant bg-surface p-5"><p class="text-xs text-on-surface-variant">Demandes en attente</p><p class="mt-1 font-headline text-2xl font-bold text-warning">{{ $pendingProducerCount }}</p></div>
        <div class="rounded-2xl border border-outline-variant bg-surface p-5"><p class="text-xs text-on-surface-variant">Utilisateurs affichés</p><p class="mt-1 font-headline text-2xl font-bold text-forest-green">{{ $users->total() }}</p></div>
    </div>

    <form method="GET" action="{{ route('dashboard.admin') }}" class="mb-4 flex flex-wrap items-center gap-3">
        <label class="text-sm font-semibold text-on-surface" for="role-filter">Filtrer par rôle</label>
        <select id="role-filter" name="role" class="rounded-full border border-outline-variant bg-surface px-4 py-2 text-sm text-on-surface">
            <option value="">Tous les rôles</option>
            @foreach (["admin" => "Administrateur", "producteur" => "Producteur", "consommateur" => "Consommateur"] as $value => $label)
                <option value="{{ $value }}" @selected($roleFilter === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-full bg-primary px-4 py-2 text-sm font-semibold text-on-primary">Appliquer</button>
    </form>

    @if ($errors->any())
        <x-alert type="error" class="mb-4">{{ $errors->first() }}</x-alert>
    @endif

    <section class="overflow-x-auto rounded-2xl border border-outline-variant bg-surface">
        <table class="w-full min-w-[900px] text-left">
            <thead class="border-b border-surface-container text-xs text-on-surface-variant">
                <tr><th class="px-5 py-3">Utilisateur</th><th class="px-5 py-3">Rôle</th><th class="px-5 py-3">E-mail</th><th class="px-5 py-3">2FA</th><th class="px-5 py-3">État</th><th class="px-5 py-3 text-right">Actions</th></tr>
            </thead>
            <tbody class="divide-y divide-surface-container">
                @foreach ($users as $user)
                    <tr>
                        <td class="px-5 py-4"><p class="font-label text-sm font-semibold text-on-surface">{{ $user->name }}</p><p class="text-xs text-on-surface-variant">{{ $user->organization ?: '—' }}</p></td>
                        <td class="px-5 py-4">
                            <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex items-center gap-2">
                                @csrf @method('PATCH')
                                <select name="role" class="rounded-full border border-outline-variant bg-surface px-3 py-1.5 text-xs">
                                    @foreach (["admin" => "Administrateur", "producteur" => "Producteur", "consommateur" => "Consommateur"] as $value => $label)
                                        <option value="{{ $value }}" @selected($user->role?->value === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="text-xs font-semibold text-primary">Changer</button>
                            </form>
                        </td>
                        <td class="px-5 py-4 text-xs text-on-surface-variant"><span>{{ $user->email_verified_at ? 'Vérifié' : 'Non vérifié' }}</span></td>
                        <td class="px-5 py-4 text-xs">{{ $user->two_factor_confirmed_at ? 'Activée' : 'Inactive' }}</td>
                        <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->is_suspended ? 'bg-error-container text-on-error-container' : 'bg-primary-container text-on-primary-container' }}">{{ $user->is_suspended ? 'Suspendu' : 'Actif' }}</span></td>
                        <td class="px-5 py-4">
                            <div class="flex justify-end gap-2">
                                @if ($user->isProducteur())
                                    <form method="POST" action="{{ route('admin.users.approve', $user) }}">@csrf @method('PATCH')<button class="text-xs font-semibold text-primary">Valider</button></form>
                                    <form method="POST" action="{{ route('admin.users.reject', $user) }}">@csrf @method('PATCH')<button class="text-xs font-semibold text-warning">Refuser</button></form>
                                @endif
                                @if (! auth()->user()->is($user))
                                    <form method="POST" action="{{ route('admin.users.suspension', $user) }}">@csrf @method('PATCH')<button class="text-xs font-semibold {{ $user->is_suspended ? 'text-primary' : 'text-error' }}">{{ $user->is_suspended ? 'Réactiver' : 'Suspendre' }}</button></form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="border-t border-surface-container px-5 py-4">{{ $users->links() }}</div>
    </section>
@endsection
