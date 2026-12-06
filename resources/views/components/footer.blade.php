<footer class="bg-forest-green pt-16 pb-10 text-pure-white">
    <div class="mx-auto max-w-[1280px] px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 border-b border-primary pb-12 md:grid-cols-12">
            <div class="flex flex-col gap-4 md:col-span-5">
                <a href="{{ route('home') }}" class="flex w-fit items-center gap-2.5">
                    <svg width="32" height="32" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M6 30C6 16 15 6 30 6C30 21 20 30 6 30Z" fill="#52B788" stroke="#FFFFFF" stroke-width="2" stroke-linejoin="round" />
                        <path d="M7 29C12 24 16 19 20 15C23 12 26 9 29 7" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span class="font-display text-[22px] font-semibold text-pure-white">TraceVerte</span>
                </a>
                <p class="max-w-sm font-body text-[15px] leading-6 text-mint">
                    La plateforme indépendante de traçabilité alimentaire « de la ferme à l'assiette », contre le greenwashing.
                </p>
            </div>

            <div class="flex flex-col gap-3 md:col-span-2">
                <h3 class="font-label text-sm font-semibold text-pure-white">Plateforme</h3>
                <a href="{{ route('home') }}" class="font-body text-[13px] text-mint transition-colors hover:text-pure-white">Accueil</a>
                <a href="{{ route('produits.index') }}" class="font-body text-[13px] text-mint transition-colors hover:text-pure-white">Catalogue produits</a>
                <a href="{{ route('home') }}#scanner" class="font-body text-[13px] text-mint transition-colors hover:text-pure-white">Scanner un produit</a>
                <a href="{{ route('home') }}#parcours" class="font-body text-[13px] text-mint transition-colors hover:text-pure-white">Le parcours</a>
            </div>

            <div class="flex flex-col gap-3 md:col-span-2">
                <h3 class="font-label text-sm font-semibold text-pure-white">Confiance</h3>
                <a href="{{ route('home') }}#certifications" class="font-body text-[13px] text-mint transition-colors hover:text-pure-white">Certifications</a>
                <a href="{{ route('home') }}#anti-greenwashing" class="font-body text-[13px] text-mint transition-colors hover:text-pure-white">Stop au greenwashing</a>
            </div>

            <div class="flex flex-col gap-3 md:col-span-3">
                <h3 class="font-label text-sm font-semibold text-pure-white">Espace professionnels</h3>
                <p class="font-body text-[13px] text-mint">
                    Producteurs, transformateurs et distributeurs : déclarez vos lots en toute transparence.
                </p>
                @auth
                    <a href="{{ route('home.redirect') }}" class="mt-1 self-start rounded-full bg-fresh-green px-4 py-2 font-label text-xs font-semibold text-forest-green transition-colors hover:bg-mint whitespace-nowrap">
                        Accéder à mon espace
                    </a>
                @else
                    <a href="{{ route('login') }}" class="mt-1 self-start rounded-full bg-fresh-green px-4 py-2 font-label text-xs font-semibold text-forest-green transition-colors hover:bg-mint whitespace-nowrap">
                        Accéder à l’espace pro
                    </a>
                @endauth
            </div>
        </div>

        <div class="flex flex-col items-center justify-between gap-4 pt-8 font-body text-[13px] text-mint sm:flex-row">
            <p>© 2026 TraceVerte. Tous droits réservés.</p>
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}#certifications" class="transition-colors hover:text-pure-white">Transparence & audits</a>
                <a href="{{ route('home') }}#anti-greenwashing" class="transition-colors hover:text-pure-white">Méthodologie carbone</a>
            </div>
        </div>
    </div>
</footer>
