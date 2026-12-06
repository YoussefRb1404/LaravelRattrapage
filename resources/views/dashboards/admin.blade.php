@extends('layouts.admin')
@section('title', 'TraceVerte Backoffice — Suivi des lots & Traçabilité')

@section('content')
    @if (! auth()->user()->two_factor_confirmed_at)
        <x-alert type="error">Sécurité recommandée : activez la double authentification sur votre profil administrateur.</x-alert>
    @endif

    @if ($errors->any())
        <x-alert type="error">{{ $errors->first() }}</x-alert>
    @endif

    {{-- KPI CARDS ROW --}}
    <section aria-label="Indicateurs clés" class="tv-admin-kpi-grid grid grid-cols-1 items-stretch gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <article class="flex flex-col justify-between gap-3 rounded-lg border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-on-surface-variant">Lots actifs tracés</span>
                <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">inventory_2</span>
            </div>
            <p class="font-display text-headline-lg tabular-nums text-forest-green">{{ number_format($totalLotsCount, 0, ',', ' ') }}</p>
            <span class="font-label text-label-sm text-primary">{{ $catalogueCount }} fiches catalogue · {{ $totalLotsCount - $catalogueCount }} passeports QR</span>
        </article>

        <article class="flex flex-col justify-between gap-3 rounded-lg border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-on-surface-variant">Conformité labels</span>
                <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">verified</span>
            </div>
            <p class="font-display text-headline-lg tabular-nums text-forest-green">{{ number_format($complianceRate, 1, ',', ' ') }} %</p>
            <span class="font-label text-label-sm text-on-surface-variant">Bio, Local &amp; Équitable</span>
        </article>

        <article class="flex flex-col justify-between gap-3 rounded-lg border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-on-surface-variant">Empreinte moyenne</span>
                <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">co2</span>
            </div>
            <p class="font-display text-headline-lg tabular-nums text-forest-green">{{ number_format($avgCarbon, 2, ',', ' ') }} kg</p>
            <span class="font-label text-label-sm text-primary">CO₂e / kg mesuré sur passeports</span>
        </article>

        <article class="flex flex-col justify-between gap-3 rounded-lg border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
            <div class="flex items-center justify-between">
                <span class="font-label text-label-sm text-on-surface-variant">Alertes &amp; validations</span>
                <span class="material-symbols-outlined text-[22px] text-error" aria-hidden="true">gpp_maybe</span>
            </div>
            <p class="font-display text-headline-lg tabular-nums text-error">{{ $alertCount }}</p>
            <span class="font-label text-label-sm text-on-error-container">{{ $pendingProducerCount }} producteur(s) en attente · {{ $producerCount }} inscrits</span>
        </article>
    </section>

    {{-- Statistiques Chart.js --}}
    @if (isset($stats))
        <x-stats-charts :stats="$stats" :is-admin="true" />
    @endif

    {{-- VINE PIPELINE SUMMARY --}}
    <section id="lots" class="rounded-xl border border-outline-variant bg-surface p-6 shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-headline text-title-lg text-on-surface">Chaîne de traçabilité active</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Répartition en temps réel des lots sur les 4 maillons</p>
            </div>
            <span class="rounded-full border border-outline-variant bg-surface-container-low px-3 py-1 font-label text-label-sm text-primary">Synchronisé en direct</span>
        </div>

        <div class="relative">
            <svg class="tv-admin-pipeline-vine pointer-events-none absolute top-7 left-[10%] z-0 hidden h-8 w-[80%] md:block" viewBox="0 0 900 32" fill="none" preserveAspectRatio="none" aria-hidden="true">
                <path d="M 0 16 C 110 4, 190 28, 300 16 C 410 4, 490 28, 600 16 C 710 4, 790 28, 900 16" stroke="#52B788" stroke-width="3" stroke-linecap="round"></path>
            </svg>

            <div class="tv-admin-pipeline-grid relative z-10 grid grid-cols-1 gap-4 sm:grid-cols-2 md:grid-cols-4">
                <div class="flex items-center gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2 border-secondary bg-surface text-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">agriculture</span>
                    </div>
                    <div>
                        <p class="font-label text-label-sm text-on-surface-variant">1. Producteur</p>
                        <p class="font-headline text-title-lg tabular-nums text-on-surface">{{ $stageCounts['producteur'] }} lots</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2 border-secondary bg-surface text-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">factory</span>
                    </div>
                    <div>
                        <p class="font-label text-label-sm text-on-surface-variant">2. Transformateur</p>
                        <p class="font-headline text-title-lg tabular-nums text-on-surface">{{ $stageCounts['transformateur'] }} lots</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2 border-secondary bg-surface text-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">local_shipping</span>
                    </div>
                    <div>
                        <p class="font-label text-label-sm text-on-surface-variant">3. Distributeur</p>
                        <p class="font-headline text-title-lg tabular-nums text-on-surface">{{ $stageCounts['distributeur'] }} lots</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 rounded-lg border border-outline-variant bg-surface-container-low p-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border-2 border-forest-green bg-primary text-on-primary">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">restaurant</span>
                    </div>
                    <div>
                        <p class="font-label text-label-sm text-on-surface-variant">4. Consommateur</p>
                        <p class="font-headline text-title-lg tabular-nums text-on-surface">{{ $stageCounts['consommateur'] }} lots</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- RECENT LOTS TABLE --}}
    <section id="audits" class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-headline text-title-lg text-on-surface">Derniers lots contrôlés</h2>
            <div class="flex flex-wrap items-center gap-2">
                @php
                    $certPills = [
                        '' => 'Tous ('.$allLotsCount.')',
                        'Bio' => 'Bio',
                        'Local' => 'Local',
                        'Équitable' => 'Équitable',
                        'Alertes' => 'Alertes',
                    ];
                @endphp
                @foreach ($certPills as $certKey => $certLabel)
                    @php
                        $isActive = $certFilter === $certKey;
                        $pillUrl = route('dashboard.admin', array_filter([
                            'role' => $roleFilter,
                            'q' => $search,
                            'cert' => $certKey,
                        ], fn ($v) => $v !== ''));
                    @endphp
                    <a
                        href="{{ $pillUrl }}#audits"
                        class="rounded-full px-3.5 py-1.5 font-label text-label-sm transition-colors {{ $isActive ? 'bg-primary text-on-primary' : 'border border-outline-variant bg-surface text-on-surface-variant hover:bg-surface-container-low hover:text-forest-green' }}"
                    >
                        {{ $certLabel }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-outline-variant bg-surface shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
            <table class="w-full min-w-[820px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container-low">
                    <tr>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">ID Lot</span></th>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Produit &amp; Origine</span></th>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Étape actuelle</span></th>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Certifications</span></th>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Bilan CO₂</span></th>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Audit</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container">
                    @forelse ($lots as $lot)
                        <tr class="transition-colors hover:bg-surface-container-low">
                            <td class="px-6 py-4">
                                @if ($lot['url'])
                                    <a href="{{ $lot['url'] }}" class="font-mono text-mono-md tabular-nums text-primary hover:underline">{{ $lot['code'] }}</a>
                                @else
                                    <span class="font-mono text-mono-md tabular-nums text-primary">{{ $lot['code'] }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-title text-title-md text-on-surface">{{ $lot['name'] }}</p>
                                <p class="font-body text-body-sm text-on-surface-variant">{{ $lot['origin'] }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-body text-body-md text-on-surface">{{ $lot['stage'] }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @forelse ($lot['certifications'] as $cert)
                                        <span class="rounded-full bg-primary-container px-2.5 py-0.5 font-label text-label-sm text-on-primary-container">{{ $cert }}</span>
                                    @empty
                                        <span class="rounded-full bg-surface-container-low px-2.5 py-0.5 font-label text-label-sm text-on-surface-variant">Sans label</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-body text-body-md tabular-nums text-on-surface">{{ number_format($lot['carbon_kg'], 2, ',', ' ') }} kg CO₂e</span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($lot['verified'])
                                    <span class="inline-flex items-center gap-1 rounded-full bg-primary-container px-3 py-1 font-label text-label-sm text-on-primary-container">
                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">verified</span>
                                        <span>Vérifié</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-error-container px-3 py-1 font-label text-label-sm text-on-error-container">
                                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">warning</span>
                                        <span>Preuve requise</span>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center font-body text-body-md text-on-surface-variant">
                                Aucun lot correspondant aux critères actuels.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ACTEURS & UTILISATEURS TRACEVERTE --}}
    <section id="acteurs" class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-headline text-title-lg text-on-surface">Acteurs de la filière &amp; utilisateurs</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Validation des producteurs, attribution des rôles et gestion des comptes ({{ $users->total() }} affichés)</p>
            </div>

            <form method="GET" action="{{ route('dashboard.admin') }}#acteurs" class="flex flex-wrap items-center gap-2.5">
                @if ($search !== '')
                    <input type="hidden" name="q" value="{{ $search }}">
                @endif
                @if ($certFilter !== '')
                    <input type="hidden" name="cert" value="{{ $certFilter }}">
                @endif
                <label class="sr-only" for="role-filter">Filtrer par rôle</label>
                <select id="role-filter" name="role" class="rounded-full border border-outline-variant bg-surface px-4 py-2 text-sm text-on-surface focus:border-primary focus:outline-none">
                    <option value="">Tous les rôles</option>
                    @foreach (['admin' => 'Administrateur', 'producteur' => 'Producteur', 'consommateur' => 'Consommateur'] as $value => $label)
                        <option value="{{ $value }}" @selected($roleFilter === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="rounded-full bg-primary px-4 py-2 font-label text-label-sm text-on-primary transition-colors hover:bg-forest-green">Appliquer</button>
                @if ($roleFilter !== '' || $search !== '')
                    <a href="{{ route('dashboard.admin') }}#acteurs" class="rounded-full border border-outline-variant bg-surface px-4 py-2 font-label text-label-sm text-on-surface-variant hover:bg-surface-container-low">Réinitialiser</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto rounded-xl border border-outline-variant bg-surface shadow-[0_8px_24px_rgba(27,67,50,0.05)]">
            <table class="w-full min-w-[900px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container-low">
                    <tr>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Utilisateur</span></th>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Rôle</span></th>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">E-mail</span></th>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">2FA</span></th>
                        <th scope="col" class="px-6 py-4"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">État</span></th>
                        <th scope="col" class="px-6 py-4 text-right"><span class="font-label text-label-sm uppercase tracking-wider text-on-surface-variant">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container">
                    @foreach ($users as $user)
                        <tr class="transition-colors hover:bg-surface-container-low">
                            <td class="px-6 py-4">
                                <p class="font-title text-title-md text-on-surface">{{ $user->name }}</p>
                                <p class="font-body text-body-sm text-on-surface-variant">
                                    {{ $user->organization ?: $user->email }}
                                    @if ($user->isProducteur())
                                        · {{ $user->is_approved ? 'Agréé' : 'En attente' }}
                                    @endif
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="role" class="rounded-full border border-outline-variant bg-surface px-3 py-1.5 text-xs text-on-surface">
                                        @foreach (['admin' => 'Administrateur', 'producteur' => 'Producteur', 'consommateur' => 'Consommateur'] as $value => $label)
                                            <option value="{{ $value }}" @selected($user->role?->value === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="rounded-full border border-outline-variant px-3 py-1 font-label text-label-sm text-primary transition-colors hover:bg-surface-container-low">Changer</button>
                                </form>
                            </td>
                            <td class="px-6 py-4 font-body text-body-sm text-on-surface-variant">
                                {{ $user->email_verified_at ? 'Vérifié' : 'Non vérifié' }}
                            </td>
                            <td class="px-6 py-4 font-body text-body-sm text-on-surface-variant">
                                {{ $user->two_factor_confirmed_at ? 'Activée' : 'Inactive' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="rounded-full px-3 py-1 font-label text-label-sm {{ $user->is_suspended ? 'bg-error-container text-on-error-container' : 'bg-primary-container text-on-primary-container' }}">
                                    {{ $user->is_suspended ? 'Suspendu' : 'Actif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-2">
                                    @if ($user->isProducteur())
                                        <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                            @csrf @method('PATCH')
                                            <button class="rounded-full bg-primary-container px-3 py-1 font-label text-label-sm text-on-primary-container transition-colors hover:bg-mint">Valider</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.reject', $user) }}">
                                            @csrf @method('PATCH')
                                            <button class="rounded-full border border-outline-variant px-3 py-1 font-label text-label-sm text-warning transition-colors hover:bg-surface-container-low">Refuser</button>
                                        </form>
                                    @endif
                                    @if (! auth()->user()->is($user))
                                        <form method="POST" action="{{ route('admin.users.suspension', $user) }}">
                                            @csrf @method('PATCH')
                                            <button class="rounded-full border border-outline-variant px-3 py-1 font-label text-label-sm {{ $user->is_suspended ? 'text-primary' : 'text-error' }} transition-colors hover:bg-surface-container-low">
                                                {{ $user->is_suspended ? 'Réactiver' : 'Suspendre' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="border-t border-surface-container px-6 py-4">{{ $users->links() }}</div>
        </div>
    </section>
@endsection
