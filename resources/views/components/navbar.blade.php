@php
    $user = auth()->user();
    $dashboardRoute = match (true) {
        $user?->isAdmin() => route('dashboard.admin'),
        $user?->isProducteur() => route('dashboard.producer'),
        default => route('dashboard.consumer'),
    };
    $dashboardLabel = match (true) {
        $user?->isAdmin() => 'Administration',
        $user?->isProducteur() => 'Espace producteur',
        default => 'Mon tableau de bord',
    };
    $isDashboardActive = request()->routeIs('dashboard.*');
    $isProduitsActive = request()->routeIs('produits.*');
    $isProfileActive = request()->routeIs('profile.*');
@endphp

<header class="sticky top-0 z-30 border-b border-surface-container bg-surface">
    <div class="mx-auto flex h-20 max-w-[1280px] items-center justify-between gap-6 px-6 lg:px-8">
        {{-- Brand Logo --}}
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-primary" aria-label="Accueil TraceVerte">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M6 30C6 16 15 6 30 6C30 21 20 30 6 30Z" fill="#B7E4C7" stroke="#1B4332" stroke-width="2" stroke-linejoin="round" />
                <path d="M7 29C12 24 16 19 20 15C23 12 26 9 29 7" stroke="#2D6A4F" stroke-width="2.2" stroke-linecap="round" />
                <circle cx="13" cy="23" r="2.2" fill="#FFFFFF" stroke="#1B4332" stroke-width="1.8" />
                <circle cx="20" cy="15" r="2.2" fill="#52B788" stroke="#1B4332" stroke-width="1.8" />
            </svg>
            <span class="font-display text-[22px] font-semibold leading-[30px] tracking-tight text-forest-green whitespace-nowrap">
                Trace<span class="text-primary">Verte</span>
            </span>
        </a>

        {{-- Desktop Navigation --}}
        <nav aria-label="Navigation principale" class="hidden items-center gap-7 lg:flex">
            <a href="{{ route('home') }}" class="whitespace-nowrap shrink-0 font-label text-sm font-semibold text-on-surface-variant transition-colors hover:text-forest-green">
                Accueil
            </a>
            <a href="{{ route('home') }}#scanner" class="whitespace-nowrap shrink-0 font-label text-sm font-semibold text-on-surface-variant transition-colors hover:text-forest-green">
                Scanner un produit
            </a>
            <a href="{{ route('produits.index') }}" class="whitespace-nowrap shrink-0 font-label text-sm font-semibold transition-colors {{ $isProduitsActive && ! request()->routeIs('produits.manage') ? 'text-primary' : 'text-on-surface-variant hover:text-forest-green' }}">
                Produits
            </a>
            <a href="{{ route('home') }}#certifications" class="whitespace-nowrap shrink-0 font-label text-sm font-semibold text-on-surface-variant transition-colors hover:text-forest-green">
                Certifications
            </a>
            @auth
                <a href="{{ $dashboardRoute }}" class="whitespace-nowrap shrink-0 font-label text-sm font-semibold transition-colors {{ $isDashboardActive ? 'text-primary' : 'text-on-surface-variant hover:text-forest-green' }}">
                    {{ $dashboardLabel }}
                </a>
                @can('create', App\Models\Produit::class)
                    <a href="{{ route('produits.manage') }}" class="whitespace-nowrap shrink-0 font-label text-sm font-semibold transition-colors {{ request()->routeIs('produits.manage') ? 'text-primary' : 'text-on-surface-variant hover:text-forest-green' }}">
                        Gestion catalogue
                    </a>
                @endcan
            @else
                <a href="{{ route('home') }}#anti-greenwashing" class="whitespace-nowrap shrink-0 font-label text-sm font-semibold text-on-surface-variant transition-colors hover:text-forest-green">
                    À propos
                </a>
            @endauth
        </nav>

        {{-- Primary Actions --}}
        <div class="flex shrink-0 items-center gap-2.5 sm:gap-3">
            @auth
                <a href="{{ $dashboardRoute }}" class="hidden items-center justify-center gap-2 rounded-full bg-primary px-4 py-2.5 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green whitespace-nowrap sm:inline-flex">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span class="max-w-[140px] truncate">{{ $user->name }}</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="hidden items-center justify-center rounded-full border border-outline-variant px-4 py-2.5 font-label text-sm font-semibold transition-colors whitespace-nowrap sm:inline-flex {{ $isProfileActive ? 'bg-surface-container-low text-primary border-primary' : 'text-on-surface hover:bg-surface-container-low' }}">
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center rounded-full border border-outline-variant px-4 py-2.5 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low whitespace-nowrap">
                        Déconnexion
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-outline-variant px-4 py-2.5 font-label text-sm font-semibold text-on-surface transition-colors hover:bg-surface-container-low whitespace-nowrap">
                    Se connecter
                </a>
                <a href="{{ route('register') }}" class="hidden items-center justify-center rounded-full bg-primary px-4 py-2.5 font-label text-sm font-semibold text-on-primary shadow-sm transition-colors hover:bg-forest-green whitespace-nowrap sm:inline-flex">
                    S'inscrire
                </a>
            @endauth

            <button
                type="button"
                id="tv-mobile-menu-btn"
                aria-label="Ouvrir le menu"
                aria-expanded="false"
                aria-controls="tv-mobile-drawer"
                class="flex h-10 w-10 items-center justify-center rounded-full border border-outline-variant text-on-surface transition-colors hover:bg-surface-container-low lg:hidden"
            >
                <svg id="tv-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" x2="20" y1="12" y2="12" />
                    <line x1="4" x2="20" y1="6" y2="6" />
                    <line x1="4" x2="20" y1="18" y2="18" />
                </svg>
                <svg id="tv-icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 6 6 18" />
                    <path d="m6 6 12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div id="tv-mobile-drawer" class="hidden border-t border-surface-container bg-surface px-6 py-4 lg:hidden">
        <div class="flex flex-col gap-3">
            <a href="{{ route('home') }}" class="py-1.5 font-label text-sm font-semibold text-on-surface-variant hover:text-primary">Accueil</a>
            <a href="{{ route('home') }}#scanner" class="py-1.5 font-label text-sm font-semibold text-on-surface-variant hover:text-primary">Scanner un produit</a>
            <a href="{{ route('produits.index') }}" class="py-1.5 font-label text-sm font-semibold {{ $isProduitsActive ? 'text-primary' : 'text-on-surface-variant' }}">Produits</a>
            <a href="{{ route('home') }}#certifications" class="py-1.5 font-label text-sm font-semibold text-on-surface-variant hover:text-primary">Certifications</a>
            <a href="{{ route('home') }}#anti-greenwashing" class="py-1.5 font-label text-sm font-semibold text-on-surface-variant hover:text-primary">À propos</a>

            @auth
                <div class="my-1 border-t border-surface-container pt-2"></div>
                <a href="{{ $dashboardRoute }}" class="py-1.5 font-label text-sm font-semibold text-primary">{{ $dashboardLabel }}</a>
                @can('create', App\Models\Produit::class)
                    <a href="{{ route('produits.manage') }}" class="py-1.5 font-label text-sm font-semibold text-on-surface-variant">Gestion catalogue</a>
                @endcan
                <a href="{{ route('profile.edit') }}" class="py-1.5 font-label text-sm font-semibold text-on-surface-variant">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="py-1.5 font-label text-sm font-semibold text-error">Déconnexion</button>
                </form>
            @else
                <div class="my-1 border-t border-surface-container pt-2"></div>
                <a href="{{ route('login') }}" class="py-1.5 font-label text-sm font-semibold text-on-surface-variant">Se connecter</a>
                <a href="{{ route('register') }}" class="py-1.5 font-label text-sm font-semibold text-primary">Créer un compte</a>
            @endauth
        </div>
    </div>

    <script>
        (() => {
            const btn = document.getElementById('tv-mobile-menu-btn');
            const drawer = document.getElementById('tv-mobile-drawer');
            const iconOpen = document.getElementById('tv-icon-open');
            const iconClose = document.getElementById('tv-icon-close');
            if (!btn || !drawer) return;
            btn.addEventListener('click', () => {
                const isOpen = !drawer.classList.contains('hidden');
                drawer.classList.toggle('hidden', isOpen);
                btn.setAttribute('aria-expanded', String(!isOpen));
                btn.setAttribute('aria-label', isOpen ? 'Ouvrir le menu' : 'Fermer le menu');
                iconOpen?.classList.toggle('hidden', !isOpen);
                iconClose?.classList.toggle('hidden', isOpen);
            });
        })();
    </script>
</header>
