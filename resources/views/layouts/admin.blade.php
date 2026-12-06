@php
    $currentUser = auth()->user();
    $initials = collect(preg_split('/\s+/', trim((string) $currentUser?->name)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'AD';
    $alertBadgeCount = $alertCount ?? ($pendingProducerCount ?? 0);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TraceVerte Backoffice — Suivi des lots & Traçabilité')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css'])
    @stack('head')
</head>
<body class="bg-surface-container-low font-body text-on-surface antialiased">
    <div class="flex min-h-screen">

        {{-- MOBILE BACKDROP --}}
        <div id="admin-sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-forest-green/40 lg:hidden" aria-hidden="true"></div>

        {{-- SIDEBAR --}}
        <aside id="admin-sidebar" class="tv-admin-sidebar flex flex-col justify-between border-r border-outline-variant bg-surface p-6 transition-transform duration-200">
            <div class="flex flex-col gap-8">
                {{-- Brand Logo --}}
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="Accueil TraceVerte">
                        <svg width="32" height="32" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M6 30C6 16 15 6 30 6C30 21 20 30 6 30Z" fill="#B7E4C7" stroke="#1B4332" stroke-width="2" stroke-linejoin="round" />
                            <path d="M7 29C12 24 16 19 20 15C23 12 26 9 29 7" stroke="#2D6A4F" stroke-width="2.2" stroke-linecap="round" />
                            <circle cx="13" cy="23" r="2.2" fill="#FFFFFF" stroke="#1B4332" stroke-width="1.8" />
                            <circle cx="20" cy="15" r="2.2" fill="#52B788" stroke="#1B4332" stroke-width="1.8" />
                        </svg>
                        <span class="font-display text-title-lg text-forest-green">Trace<span class="text-primary">Verte</span></span>
                    </a>
                    <span class="rounded-full bg-primary-container px-2.5 py-0.5 font-label text-label-sm text-on-primary-container">Pro</span>
                </div>

                {{-- Navigation Menu --}}
                <nav aria-label="Navigation backoffice" class="flex flex-col gap-1.5">
                    <a href="#dashboard" class="flex items-center gap-3 rounded-2xl bg-primary px-4 py-3 font-label text-label-lg text-on-primary transition-colors">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
                        <span>Tableau de bord</span>
                    </a>
                    <a href="#lots" class="flex items-center gap-3 rounded-2xl px-4 py-3 font-label text-label-lg text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-forest-green">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span>
                        <span>Lots &amp; Traçabilité</span>
                    </a>
                    <a href="#acteurs" class="flex items-center gap-3 rounded-2xl px-4 py-3 font-label text-label-lg text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-forest-green">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">agriculture</span>
                        <span>Acteurs de la filière</span>
                    </a>
                    <a href="{{ route('produits.manage') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 font-label text-label-lg text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-forest-green">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified</span>
                        <span>Catalogue produits</span>
                    </a>
                    <a href="#audits" class="flex items-center justify-between rounded-2xl px-4 py-3 font-label text-label-lg text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-forest-green">
                        <span class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">gpp_maybe</span>
                            <span>Anti-greenwashing</span>
                        </span>
                        @if ($alertBadgeCount > 0)
                            <span class="rounded-full bg-error-container px-2 py-0.5 font-label text-label-sm tabular-nums text-on-error-container">{{ $alertBadgeCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 font-label text-label-lg text-on-surface-variant transition-colors hover:bg-surface-container-low hover:text-forest-green">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
                        <span>Site public</span>
                    </a>
                </nav>
            </div>

            {{-- Profile Footer --}}
            <div class="flex flex-col gap-3 border-t border-surface-container pt-6">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-2xl p-2 transition-colors hover:bg-surface-container-low">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-container font-headline text-label-lg text-on-primary-container">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate font-label text-label-lg text-on-surface">{{ $currentUser?->name }}</p>
                        <p class="truncate font-body text-body-sm text-on-surface-variant">Administrateur</p>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-full border border-outline-variant px-4 py-2 font-label text-xs font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- MAIN CONTENT --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- TOP BAR --}}
            <header class="flex flex-wrap items-center justify-between gap-4 border-b border-outline-variant bg-surface px-6 py-5 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        id="admin-sidebar-toggle"
                        aria-label="Ouvrir le menu backoffice"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-outline-variant text-on-surface hover:bg-surface-container-low lg:hidden"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                    </button>
                    <div>
                        <h1 class="font-headline text-headline-md text-on-surface">Suivi des lots &amp; traçabilité</h1>
                        <p class="font-body text-body-sm text-on-surface-variant">Pilotage de la chaîne de la ferme à l'assiette et contrôle des allégations</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    <form method="GET" action="{{ route('dashboard.admin') }}" class="relative flex w-full items-center sm:w-72">
                        @if (request('role'))
                            <input type="hidden" name="role" value="{{ request('role') }}">
                        @endif
                        @if (request('cert'))
                            <input type="hidden" name="cert" value="{{ request('cert') }}">
                        @endif
                        <span aria-hidden="true" class="absolute left-3.5 flex items-center text-primary">
                            <span class="material-symbols-outlined text-[18px]">search</span>
                        </span>
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="Rechercher un lot ou acteur..."
                            aria-label="Rechercher un lot ou acteur"
                            class="w-full rounded-full border border-outline-variant bg-surface-container-low py-2.5 pr-4 pl-10 font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none"
                        >
                    </form>

                    <a
                        href="{{ route('produits.create') }}"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary shadow-sm transition-colors hover:bg-forest-green focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_circle</span>
                        <span>Déclarer un lot</span>
                    </a>
                </div>
            </header>

            <main id="dashboard" class="flex max-w-[1440px] flex-col gap-8 p-6 lg:p-8">
                @if (session('status'))
                    <x-alert>{{ session('status') }}</x-alert>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (() => {
            const btn = document.getElementById('admin-sidebar-toggle');
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            if (!btn || !sidebar || !backdrop) return;

            const close = () => {
                sidebar.classList.remove('is-open');
                backdrop.classList.add('hidden');
            };

            btn.addEventListener('click', () => {
                const isOpen = sidebar.classList.contains('is-open');
                sidebar.classList.toggle('is-open', !isOpen);
                backdrop.classList.toggle('hidden', isOpen);
            });

            backdrop.addEventListener('click', close);
            sidebar.querySelectorAll('a[href^="#"]').forEach((link) => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) close();
                });
            });
        })();
    </script>
</body>
</html>
