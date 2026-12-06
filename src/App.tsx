import { useMemo, useRef, useState } from 'react';
import {
  AlertTriangle,
  ArrowRight,
  CheckCircle2,
  CloudOff,
  Factory,
  Handshake,
  Leaf,
  MapPin,
  Menu,
  QrCode,
  Search,
  ShieldCheck,
  Tractor,
  Truck,
  User,
  Utensils,
  X,
  XCircle,
} from 'lucide-react';
import { AuthAndProducerModal } from './components/AuthAndProducerModal';
import { CatalogueModal } from './components/CatalogueModal';
import { InfoModal } from './components/InfoModal';
import { PassportModal } from './components/PassportModal';
import { ResilientImage } from './components/ResilientImage';
import { ScannerModal } from './components/ScannerModal';
import {
  CONSUMER_AVATAR_IMG,
  FARMER_AVATAR_IMG,
  HERO_CRATE_IMG,
  INITIAL_PRODUCTS,
} from './data/products';
import { CertificationType, ProductPassport, UserSession } from './types/traceability';

type StageKey = 'producteur' | 'transformateur' | 'distributeur' | 'consommateur';

interface AppProps {
  initialProducts?: ProductPassport[];
  initialSession?: UserSession | null;
}

export default function App({ initialProducts, initialSession }: AppProps) {
  const [products, setProducts] = useState<ProductPassport[]>(initialProducts?.length ? initialProducts : INITIAL_PRODUCTS);
  const [searchQuery, setSearchQuery] = useState('');
  const [searchFocused, setSearchFocused] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  // Interactive modals & active selections
  const [selectedPassport, setSelectedPassport] = useState<ProductPassport | null>(null);
  const [scannerOpen, setScannerOpen] = useState(false);
  const [catalogueOpen, setCatalogueOpen] = useState(false);
  const [catalogueFilter, setCatalogueFilter] = useState<'Tous' | CertificationType>('Tous');
  const [authModalOpen, setAuthModalOpen] = useState(false);
  const [infoTopic, setInfoTopic] = useState<'mentions' | 'methodologie' | null>(null);

  // Session & interactive page states
  const [session, setSession] = useState<UserSession | null>(initialSession ?? null);
  const [activeStage, setActiveStage] = useState<StageKey>('producteur');
  const [comparedProductId, setComparedProductId] = useState<string>(INITIAL_PRODUCTS[0].id);

  const searchInputRef = useRef<HTMLInputElement | null>(null);

  const heroProduct = products[0];

  const comparedProduct = useMemo(
    () => products.find((p) => p.id === comparedProductId) ?? products[0],
    [products, comparedProductId]
  );

  const searchResults = useMemo(() => {
    const q = searchQuery.trim().toLowerCase();
    if (!q) return products.slice(0, 4);
    return products.filter(
      (p) =>
        p.name.toLowerCase().includes(q) ||
        p.code.toLowerCase().includes(q) ||
        p.producer.toLowerCase().includes(q) ||
        p.region.toLowerCase().includes(q)
    );
  }, [products, searchQuery]);

  const tracedCount = 14820 + (products.length - INITIAL_PRODUCTS.length);

  function openCatalogue(filter: 'Tous' | CertificationType = 'Tous') {
    setCatalogueFilter(filter);
    setCatalogueOpen(true);
    setMobileMenuOpen(false);
  }

  function handleSearchSubmit(e: React.FormEvent) {
    e.preventDefault();
    if (searchResults.length > 0) {
      setSelectedPassport(searchResults[0]);
      setSearchFocused(false);
    } else {
      setScannerOpen(true);
    }
  }

  function handleCreateLot(newLot: ProductPassport) {
    setProducts((prev) => [newLot, ...prev]);
    setComparedProductId(newLot.id);
    setAuthModalOpen(false);
    setSelectedPassport(newLot);
  }

  function formatNumberFr(value: number) {
    return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
  }

  const journeyStages: Array<{
    key: StageKey;
    badge: string;
    title: string;
    description: string;
    icon: typeof Tractor;
    isFinal?: boolean;
  }> = [
    {
      key: 'producteur',
      badge: 'Étape 1 · Ferme',
      title: 'Producteur',
      description: "Identification de la parcelle, date de récolte, pratiques agricoles et certificats d'origine.",
      icon: Tractor,
    },
    {
      key: 'transformateur',
      badge: 'Étape 2 · Atelier',
      title: 'Transformateur',
      description: "Contrôle de la recette, absence d'additifs cachés et bilan énergétique de la transformation.",
      icon: Factory,
    },
    {
      key: 'distributeur',
      badge: 'Étape 3 · Transport',
      title: 'Distributeur',
      description: 'Calcul exact des kilomètres parcourus, respect de la chaîne du froid et mise en rayon.',
      icon: Truck,
    },
    {
      key: 'consommateur',
      badge: 'Étape 4 · Assiette',
      title: 'Consommateur',
      description: 'Un simple scan affiche le passeport complet du produit pour choisir en toute confiance.',
      icon: Utensils,
      isFinal: true,
    },
  ];

  const activeStageDetail = heroProduct.journey[activeStage];

  return (
    <div className="min-h-screen flex flex-col relative overflow-x-hidden bg-surface text-on-surface">
      {/* 1. NAVBAR */}
      <header className="sticky top-0 z-30 bg-surface border-b border-surface-container">
        <div className="max-w-[1280px] mx-auto px-6 lg:px-8 h-20 flex items-center justify-between gap-8">
          {/* Brand Logo */}
          <a
            href="#accueil"
            className="flex items-center gap-2.5 shrink-0 focus-visible:outline-2 focus-visible:outline-primary rounded-lg"
          >
            <svg
              width="36"
              height="36"
              viewBox="0 0 36 36"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
              aria-hidden="true"
            >
              <path
                d="M6 30C6 16 15 6 30 6C30 21 20 30 6 30Z"
                fill="#B7E4C7"
                stroke="#1B4332"
                strokeWidth="2"
                strokeLinejoin="round"
              />
              <path
                d="M7 29C12 24 16 19 20 15C23 12 26 9 29 7"
                stroke="#2D6A4F"
                strokeWidth="2.2"
                strokeLinecap="round"
              />
              <circle cx="13" cy="23" r="2.2" fill="#FFFFFF" stroke="#1B4332" strokeWidth="1.8" />
              <circle cx="20" cy="15" r="2.2" fill="#52B788" stroke="#1B4332" strokeWidth="1.8" />
            </svg>
            <span className="font-display text-[22px] leading-[30px] font-semibold text-forest-green tracking-tight whitespace-nowrap">
              Trace<span className="text-primary">Verte</span>
            </span>
          </a>

          {/* Navigation Links */}
          <nav aria-label="Navigation principale" className="hidden lg:flex items-center gap-7">
            <a
              href="#accueil"
              className="font-label text-sm font-semibold text-primary hover:text-forest-green transition-colors whitespace-nowrap shrink-0"
            >
              Accueil
            </a>
            <button
              type="button"
              onClick={() => setScannerOpen(true)}
              className="font-label text-sm font-semibold text-on-surface-variant hover:text-forest-green transition-colors whitespace-nowrap shrink-0"
            >
              Scanner un produit
            </button>
            <a
              href="/produits"
              className="font-label text-sm font-semibold text-on-surface-variant hover:text-forest-green transition-colors whitespace-nowrap shrink-0"
            >
              Produits
            </a>
            <button
              type="button"
              onClick={() => openCatalogue('Tous')}
              className="font-label text-sm font-semibold text-on-surface-variant hover:text-forest-green transition-colors whitespace-nowrap shrink-0"
            >
              Producteurs
            </button>
            <a
              href="#certifications"
              className="font-label text-sm font-semibold text-on-surface-variant hover:text-forest-green transition-colors whitespace-nowrap shrink-0"
            >
              Certifications
            </a>
            <a
              href="#anti-greenwashing"
              className="font-label text-sm font-semibold text-on-surface-variant hover:text-forest-green transition-colors whitespace-nowrap shrink-0"
            >
              À propos
            </a>
          </nav>

          {/* Primary Action */}
          <div className="flex items-center gap-3 shrink-0">
            {session ? (
              <>
                <a
                  href={session.role === 'admin' ? '/admin/dashboard' : session.role === 'producteur' ? '/producteur/dashboard' : '/dashboard'}
                  className="hidden sm:inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full bg-primary text-on-primary font-label text-sm font-semibold shadow-sm hover:bg-forest-green transition-colors whitespace-nowrap"
                >
                  <User className="w-4 h-4" aria-hidden="true" />
                  <span className="max-w-[140px] truncate">{session.name}</span>
                </a>
                <form method="POST" action="/logout">
                  <input type="hidden" name="_token" value={document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? ''} />
                  <button
                    type="submit"
                    className="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full border border-outline-variant text-on-surface font-label text-sm font-semibold hover:bg-surface-container-low transition-colors whitespace-nowrap"
                  >
                    Déconnexion
                  </button>
                </form>
              </>
            ) : (
              <>
                <a
                  href="/login"
                  className="inline-flex items-center justify-center px-4 py-2.5 rounded-full border border-outline-variant text-on-surface font-label text-sm font-semibold hover:bg-surface-container-low transition-colors whitespace-nowrap"
                >
                  Se connecter
                </a>
                <a
                  href="/register"
                  className="hidden sm:inline-flex items-center justify-center px-4 py-2.5 rounded-full bg-primary text-on-primary font-label text-sm font-semibold shadow-sm hover:bg-forest-green transition-colors whitespace-nowrap"
                >
                  S&apos;inscrire
                </a>
              </>
            )}

            <button
              type="button"
              onClick={() => setMobileMenuOpen((prev) => !prev)}
              aria-label={mobileMenuOpen ? 'Fermer le menu' : 'Ouvrir le menu'}
              aria-expanded={mobileMenuOpen}
              className="lg:hidden w-10 h-10 rounded-full border border-outline-variant flex items-center justify-center text-on-surface hover:bg-surface-container-low transition-colors"
            >
              {mobileMenuOpen ? (
                <X className="w-5 h-5" aria-hidden="true" />
              ) : (
                <Menu className="w-5 h-5" aria-hidden="true" />
              )}
            </button>
          </div>
        </div>

        {/* Mobile Drawer Navigation */}
        {mobileMenuOpen && (
          <div className="lg:hidden border-t border-surface-container bg-surface px-6 py-4 flex flex-col gap-3">
            <a
              href="#accueil"
              onClick={() => setMobileMenuOpen(false)}
              className="font-label text-sm font-semibold text-primary py-1.5"
            >
              Accueil
            </a>
            <button
              type="button"
              onClick={() => {
                setMobileMenuOpen(false);
                setScannerOpen(true);
              }}
              className="text-left font-label text-sm font-semibold text-on-surface-variant py-1.5"
            >
              Scanner un produit
            </button>
            <a
              href="/produits"
              onClick={() => setMobileMenuOpen(false)}
              className="font-label text-sm font-semibold text-on-surface-variant py-1.5"
            >
              Produits
            </a>
            <button
              type="button"
              onClick={() => openCatalogue('Tous')}
              className="text-left font-label text-sm font-semibold text-on-surface-variant py-1.5"
            >
              Producteurs
            </button>
            <a
              href="#certifications"
              onClick={() => setMobileMenuOpen(false)}
              className="font-label text-sm font-semibold text-on-surface-variant py-1.5"
            >
              Certifications
            </a>
            {session ? (
              <>
                <a
                  href={session.role === 'admin' ? '/admin/dashboard' : session.role === 'producteur' ? '/producteur/dashboard' : '/dashboard'}
                  onClick={() => setMobileMenuOpen(false)}
                  className="font-label text-sm font-semibold text-primary py-1.5"
                >
                  {session.role === 'admin' ? 'Administration' : session.role === 'producteur' ? 'Espace producteur' : 'Mon tableau de bord'}
                </a>
                <a href="/profile" onClick={() => setMobileMenuOpen(false)} className="font-label text-sm font-semibold text-on-surface-variant py-1.5">
                  Profil
                </a>
                <form method="POST" action="/logout">
                  <input type="hidden" name="_token" value={document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]')?.content ?? ''} />
                  <button type="submit" className="font-label text-sm font-semibold text-error py-1.5">Déconnexion</button>
                </form>
              </>
            ) : (
              <>
                <a href="/login" onClick={() => setMobileMenuOpen(false)} className="font-label text-sm font-semibold text-on-surface-variant py-1.5">Se connecter</a>
                <a href="/register" onClick={() => setMobileMenuOpen(false)} className="font-label text-sm font-semibold text-primary py-1.5">Créer un compte</a>
              </>
            )}
            <a
              href="#anti-greenwashing"
              onClick={() => setMobileMenuOpen(false)}
              className="font-label text-sm font-semibold text-on-surface-variant py-1.5"
            >
              À propos
            </a>
          </div>
        )}
      </header>

      <main className="flex-1">
        {/* 2. HERO SECTION */}
        <section id="accueil" className="relative pt-14 pb-20 overflow-hidden">
          {/* Organic background blob */}
          <svg
            className="pointer-events-none absolute -top-24 -right-24 w-[540px] h-[540px] text-pale-green opacity-90"
            viewBox="0 0 500 500"
            fill="currentColor"
            aria-hidden="true"
          >
            <path d="M415,289Q392,378,308,421Q224,464,142,415Q60,366,57,264Q54,162,135,98Q216,34,312,67Q408,100,423,190Q438,280,415,289Z" />
          </svg>

          <div className="max-w-[1280px] mx-auto px-6 lg:px-8 relative z-10">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
              {/* Hero Left Column */}
              <div className="lg:col-span-7 flex flex-col gap-6">
                <div>
                  <span
                    role="status"
                    className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-primary-container text-on-primary-container font-label text-xs font-semibold"
                  >
                    <ShieldCheck className="w-4 h-4" aria-hidden="true" />
                    <span>Transparence de la ferme à l&apos;assiette</span>
                  </span>
                </div>

                <h1 className="font-display text-[32px] leading-[38px] lg:text-[52px] lg:leading-[60px] tracking-[-0.75px] font-bold text-on-surface text-balance">
                  Sachez enfin ce qu&apos;il y a dans votre assiette
                </h1>

                <p className="font-body text-lg leading-7 text-on-surface-variant text-pretty max-w-prose">
                  Suivez le parcours complet de chaque produit alimentaire — du producteur au consommateur — avec son empreinte carbone mesurée et ses certifications auditées pour dire stop au greenwashing.
                </p>

                {/* Search Bar + QR CTA */}
                <div id="scanner" className="relative pt-2 max-w-2xl">
                  <form
                    onSubmit={handleSearchSubmit}
                    className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3"
                  >
                    <label className="relative flex-1 flex items-center">
                      <span aria-hidden="true" className="absolute left-4 text-primary flex items-center">
                        <Search className="w-5 h-5" />
                      </span>
                      <input
                        ref={searchInputRef}
                        type="search"
                        value={searchQuery}
                        onFocus={() => setSearchFocused(true)}
                        onBlur={() => window.setTimeout(() => setSearchFocused(false), 180)}
                        onChange={(e) => {
                          setSearchQuery(e.target.value);
                          setSearchFocused(true);
                        }}
                        placeholder="Rechercher un produit ou scanner un code"
                        aria-label="Rechercher un produit ou scanner un code"
                        className="w-full pl-11 pr-4 py-3.5 rounded-full bg-surface border border-outline-variant text-on-surface placeholder:text-on-surface-variant font-body text-[15px] shadow-[0_6px_20px_rgba(27,67,50,0.06)] focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none"
                      />
                    </label>

                    <button
                      type="button"
                      onClick={() => setScannerOpen(true)}
                      className="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-full bg-primary text-on-primary font-label text-sm font-semibold shadow-sm hover:bg-forest-green focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition-colors whitespace-nowrap shrink-0"
                    >
                      <QrCode className="w-5 h-5" aria-hidden="true" />
                      <span>Scanner un produit</span>
                    </button>
                  </form>

                  {/* Live Search Results Dropdown */}
                  {searchFocused && (
                    <div className="absolute left-0 right-0 sm:right-48 mt-2 bg-surface rounded-2xl border border-outline-variant shadow-[0_16px_40px_rgba(27,67,50,0.14)] overflow-hidden z-30">
                      <div className="px-4 py-2.5 bg-surface-container-low border-b border-surface-container flex items-center justify-between text-xs text-on-surface-variant">
                        <span>{searchQuery.trim() ? 'Lots correspondants' : 'Recherches populaires'}</span>
                        <button
                          type="button"
                          onMouseDown={(e) => {
                            e.preventDefault();
                            openCatalogue('Tous');
                          }}
                          className="font-semibold text-primary hover:underline"
                        >
                          Tout voir ({products.length})
                        </button>
                      </div>
                      {searchResults.length === 0 ? (
                        <div className="p-4 text-sm text-on-surface-variant">
                          Aucun lot trouvé pour « {searchQuery} ». Essayez « Tomates », « Lait » ou « Miel ».
                        </div>
                      ) : (
                        <ul className="divide-y divide-surface-container">
                          {searchResults.map((item) => (
                            <li key={item.id}>
                              <button
                                type="button"
                                onMouseDown={(e) => {
                                  e.preventDefault();
                                  setSelectedPassport(item);
                                  setSearchFocused(false);
                                }}
                                className="w-full px-4 py-3 text-left hover:bg-surface-container-low transition-colors flex items-center justify-between gap-3"
                              >
                                <div className="min-w-0">
                                  <p className="font-label text-sm font-semibold text-on-surface truncate">
                                    {item.name}
                                  </p>
                                  <p className="font-body text-xs text-on-surface-variant truncate">
                                    {item.producer} · {item.distanceKm} km ·{' '}
                                    <span className="font-mono text-primary">{item.code}</span>
                                  </p>
                                </div>
                                <span className="font-mono text-xs font-medium text-primary bg-surface-container-low px-2.5 py-1 rounded-full tabular-nums shrink-0">
                                  {item.carbonKg.toFixed(2).replace('.', ',')} kg CO₂e
                                </span>
                              </button>
                            </li>
                          ))}
                        </ul>
                      )}
                    </div>
                  )}
                </div>

                {/* Quick Trust Micro-row */}
                <div className="flex flex-wrap items-center gap-6 pt-2 text-on-surface-variant">
                  <div className="flex items-center gap-2">
                    <CheckCircle2 className="w-5 h-5 text-secondary shrink-0" aria-hidden="true" />
                    <span className="font-body text-[13px]">Données auditées indépendamment</span>
                  </div>
                  <div className="flex items-center gap-2">
                    <CheckCircle2 className="w-5 h-5 text-secondary shrink-0" aria-hidden="true" />
                    <span className="font-body text-[13px]">Accès gratuit pour tous les consommateurs</span>
                  </div>
                </div>
              </div>

              {/* Hero Right Column: Illustration */}
              <div className="lg:col-span-5 relative flex items-center justify-center">
                <div className="relative w-full rounded-3xl bg-surface-container-low p-4 border border-outline-variant shadow-[0_20px_48px_rgba(27,67,50,0.08)]">
                  <ResilientImage
                    src={HERO_CRATE_IMG}
                    alt="Smartphone scannant le QR code d'un cageot de légumes biologiques entouré de feuilles vertes"
                    fallbackLabel="Scan QR TraceVerte — Ferme du Val Vert"
                    className="w-full h-[360px] object-cover rounded-[20px]"
                  />

                  {/* Traceability Preview Bar (clickable to inspect passport) */}
                  <button
                    type="button"
                    onClick={() => setSelectedPassport(heroProduct)}
                    className="w-full mt-3 bg-surface rounded-2xl px-4 py-3 border border-outline-variant hover:border-primary transition-colors flex items-center justify-between gap-4 text-left group"
                  >
                    <div className="flex items-center gap-3 min-w-0">
                      <div className="w-9 h-9 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                        <Leaf className="w-5 h-5" aria-hidden="true" />
                      </div>
                      <div className="min-w-0">
                        <p className="font-label text-sm font-semibold text-on-surface truncate group-hover:text-primary transition-colors">
                          {heroProduct.name}
                        </p>
                        <p className="font-body text-[13px] text-on-surface-variant truncate">
                          {heroProduct.producer} · {heroProduct.distanceKm} km
                        </p>
                      </div>
                    </div>
                    <span className="font-mono text-[13px] font-medium text-primary bg-surface-container-low px-3 py-1 rounded-full tabular-nums shrink-0">
                      {heroProduct.carbonKg.toFixed(2).replace('.', ',')} kg CO₂e
                    </span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* 3. LE PARCOURS DE VOTRE PRODUIT (Continuous Vine Timeline) */}
        <section id="parcours" className="py-16 bg-surface-container-low relative overflow-hidden">
          <div className="max-w-[1280px] mx-auto px-6 lg:px-8">
            <div className="max-w-2xl mb-14">
              <h2 className="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[44px] font-bold tracking-[-0.5px] text-on-surface mb-3 text-balance">
                Le parcours de votre produit
              </h2>
              <p className="font-body text-lg leading-7 text-on-surface-variant text-pretty">
                Une liane continue relie chaque maillon de la chaîne alimentaire pour garantir une traçabilité sans zone d&apos;ombre.
              </p>
            </div>

            {/* Vine Container */}
            <div className="relative">
              {/* Continuous Flowing Green Vine SVG (Desktop) */}
              <svg
                className="hidden lg:block absolute top-11 left-[8%] w-[84%] h-20 pointer-events-none z-0"
                viewBox="0 0 1000 80"
                fill="none"
                preserveAspectRatio="none"
                aria-hidden="true"
              >
                <path
                  d="M 0 40 C 120 10, 210 70, 333 40 C 455 10, 545 70, 666 40 C 788 10, 880 70, 1000 40"
                  stroke="#52B788"
                  strokeWidth="4"
                  strokeLinecap="round"
                  className="vine-animated"
                />
                <path
                  d="M165 24 C172 10, 188 12, 182 26 C174 28, 168 27, 165 24 Z"
                  fill="#B7E4C7"
                  stroke="#2D6A4F"
                  strokeWidth="1.5"
                />
                <path
                  d="M500 56 C508 70, 524 66, 516 52 C508 50, 503 52, 500 56 Z"
                  fill="#B7E4C7"
                  stroke="#2D6A4F"
                  strokeWidth="1.5"
                />
                <path
                  d="M830 24 C838 10, 854 12, 846 26 C838 28, 833 27, 830 24 Z"
                  fill="#B7E4C7"
                  stroke="#2D6A4F"
                  strokeWidth="1.5"
                />
              </svg>

              {/* 4 Journey Stages */}
              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10 items-stretch">
                {journeyStages.map((stage) => {
                  const Icon = stage.icon;
                  const isSelected = activeStage === stage.key;
                  return (
                    <button
                      key={stage.key}
                      type="button"
                      onClick={() => setActiveStage(stage.key)}
                      aria-pressed={isSelected}
                      className={`bg-surface rounded-3xl p-6 border transition-all flex flex-col items-center text-center gap-4 h-full focus-visible:outline-2 focus-visible:outline-primary ${
                        isSelected
                          ? 'border-primary shadow-[0_12px_32px_rgba(27,67,50,0.12)]'
                          : 'border-outline-variant shadow-[0_8px_24px_rgba(27,67,50,0.05)] hover:border-secondary'
                      }`}
                    >
                      <div
                        className={`w-20 h-20 rounded-full flex items-center justify-center shadow-sm border-2 ${
                          stage.isFinal
                            ? 'bg-primary text-on-primary border-forest-green'
                            : 'bg-surface-container-low text-primary border-secondary'
                        }`}
                      >
                        <Icon className="w-8 h-8" aria-hidden="true" />
                      </div>
                      <span className="font-label text-xs font-semibold px-3 py-1 rounded-full bg-primary-container text-on-primary-container">
                        {stage.badge}
                      </span>
                      <h3 className="font-headline text-lg font-semibold text-on-surface">{stage.title}</h3>
                      <p className="font-body text-[15px] leading-6 text-on-surface-variant text-pretty">
                        {stage.description}
                      </p>
                    </button>
                  );
                })}
              </div>

              {/* Interactive Stage Proof Strip */}
              <div className="mt-8 bg-surface rounded-2xl p-5 border border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div className="flex flex-col gap-1">
                  <div className="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
                    <span className="font-semibold text-primary">{heroProduct.name}</span>
                    <span aria-hidden="true">·</span>
                    <span>{activeStageDetail.actor}</span>
                    <span aria-hidden="true">·</span>
                    <span className="font-mono text-primary">{activeStageDetail.verificationCode}</span>
                  </div>
                  <p className="font-body text-sm text-on-surface">{activeStageDetail.summary}</p>
                  <p className="font-body text-xs text-on-surface-variant">
                    {activeStageDetail.location} · {activeStageDetail.date}
                  </p>
                </div>
                <div className="flex items-center gap-3 shrink-0">
                  <button
                    type="button"
                    onClick={() => openCatalogue('Tous')}
                    className="px-4 py-2 rounded-full border border-outline-variant text-on-surface font-label text-xs font-semibold hover:bg-surface-container-low transition-colors whitespace-nowrap"
                  >
                    Annuaire producteurs
                  </button>
                  <button
                    type="button"
                    onClick={() => setSelectedPassport(heroProduct)}
                    className="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary text-on-primary font-label text-xs font-semibold hover:bg-forest-green transition-colors whitespace-nowrap"
                  >
                    Voir le passeport
                    <ArrowRight className="w-3.5 h-3.5" aria-hidden="true" />
                  </button>
                </div>
              </div>
            </div>
          </div>
        </section>

        {/* 4. KEY STATS IN WHITE CARDS */}
        <section className="py-16 bg-surface">
          <div className="max-w-[1280px] mx-auto px-6 lg:px-8">
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
              <article className="bg-surface rounded-3xl p-8 border border-outline-variant shadow-[0_10px_30px_rgba(27,67,50,0.06)] flex flex-col gap-2">
                <div className="w-12 h-12 rounded-2xl bg-surface-container-low text-primary flex items-center justify-center mb-2">
                  <QrCode className="w-6 h-6" aria-hidden="true" />
                </div>
                <p className="font-display text-4xl font-bold text-forest-green tabular-nums">
                  {formatNumberFr(tracedCount)}
                </p>
                <h3 className="font-headline text-lg font-semibold text-on-surface">Produits tracés</h3>
                <p className="font-body text-[15px] leading-6 text-on-surface-variant">
                  Lots alimentaires suivis de bout en bout avec preuves horodatées.
                </p>
              </article>

              <article className="bg-surface rounded-3xl p-8 border border-outline-variant shadow-[0_10px_30px_rgba(27,67,50,0.06)] flex flex-col gap-2">
                <div className="w-12 h-12 rounded-2xl bg-surface-container-low text-primary flex items-center justify-center mb-2">
                  <ShieldCheck className="w-6 h-6" aria-hidden="true" />
                </div>
                <p className="font-display text-4xl font-bold text-forest-green tabular-nums">640</p>
                <h3 className="font-headline text-lg font-semibold text-on-surface">Producteurs vérifiés</h3>
                <p className="font-body text-[15px] leading-6 text-on-surface-variant">
                  Fermes, coopératives et artisans contrôlés sur place chaque année.
                </p>
              </article>

              <article className="bg-surface rounded-3xl p-8 border border-outline-variant shadow-[0_10px_30px_rgba(27,67,50,0.06)] flex flex-col gap-2">
                <div className="w-12 h-12 rounded-2xl bg-surface-container-low text-primary flex items-center justify-center mb-2">
                  <CloudOff className="w-6 h-6" aria-hidden="true" />
                </div>
                <p className="font-display text-4xl font-bold text-forest-green tabular-nums">312 t</p>
                <h3 className="font-headline text-lg font-semibold text-on-surface">CO₂ économisé</h3>
                <p className="font-body text-[15px] leading-6 text-on-surface-variant">
                  Grâce au choix des circuits courts et de la saisonnalité réelle.
                </p>
              </article>
            </div>
          </div>
        </section>

        {/* 5. CERTIFICATIONS SECTION */}
        <section id="certifications" className="py-16 bg-surface-container-low">
          <div className="max-w-[1280px] mx-auto px-6 lg:px-8">
            <div className="text-center max-w-2xl mx-auto mb-12">
              <h2 className="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[44px] font-bold tracking-[-0.5px] text-on-surface mb-3 text-balance">
                Des certifications vérifiées, jamais auto-proclamées
              </h2>
              <p className="font-body text-lg leading-7 text-on-surface-variant text-pretty">
                Chaque label affiché sur TraceVerte est adossé à un numéro d&apos;agrément officiel et à un audit indépendant.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
              {/* Bio */}
              <button
                type="button"
                onClick={() => openCatalogue('Bio')}
                className="text-left bg-surface rounded-3xl p-8 border border-outline-variant hover:border-primary shadow-[0_8px_24px_rgba(27,67,50,0.06)] transition-all flex flex-col gap-4 h-full group"
              >
                <div className="flex items-center justify-between gap-3 w-full">
                  <div className="w-14 h-14 rounded-[20px] bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                    <Leaf className="w-7 h-7" aria-hidden="true" />
                  </div>
                  <span className="font-label text-xs font-semibold px-3 py-1 rounded-full bg-surface-container-low text-primary border border-outline-variant">
                    Label AB &amp; Eurofeuille
                  </span>
                </div>
                <h3 className="font-headline text-[22px] leading-[30px] font-semibold text-on-surface group-hover:text-primary transition-colors">
                  Bio
                </h3>
                <p className="font-body text-[15px] leading-6 text-on-surface-variant text-pretty flex-1">
                  Cultures sans pesticides chimiques de synthèse ni OGM, avec contrôle annuel des sols et de la biodiversité.
                </p>
                <span className="inline-flex items-center gap-1.5 font-label text-xs font-semibold text-primary">
                  Explorer les lots Bio
                  <ArrowRight className="w-3.5 h-3.5" aria-hidden="true" />
                </span>
              </button>

              {/* Local */}
              <button
                type="button"
                onClick={() => openCatalogue('Local')}
                className="text-left bg-surface rounded-3xl p-8 border border-outline-variant hover:border-primary shadow-[0_8px_24px_rgba(27,67,50,0.06)] transition-all flex flex-col gap-4 h-full group"
              >
                <div className="flex items-center justify-between gap-3 w-full">
                  <div className="w-14 h-14 rounded-[20px] bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                    <MapPin className="w-7 h-7" aria-hidden="true" />
                  </div>
                  <span className="font-label text-xs font-semibold px-3 py-1 rounded-full bg-surface-container-low text-primary border border-outline-variant">
                    &lt; 150 km
                  </span>
                </div>
                <h3 className="font-headline text-[22px] leading-[30px] font-semibold text-on-surface group-hover:text-primary transition-colors">
                  Local
                </h3>
                <p className="font-body text-[15px] leading-6 text-on-surface-variant text-pretty flex-1">
                  Distance réelle calculée entre la parcelle de production, l&apos;atelier de transformation et votre point de vente.
                </p>
                <span className="inline-flex items-center gap-1.5 font-label text-xs font-semibold text-primary">
                  Explorer les lots Locaux
                  <ArrowRight className="w-3.5 h-3.5" aria-hidden="true" />
                </span>
              </button>

              {/* Équitable */}
              <button
                type="button"
                onClick={() => openCatalogue('Équitable')}
                className="text-left bg-surface rounded-3xl p-8 border border-outline-variant hover:border-primary shadow-[0_8px_24px_rgba(27,67,50,0.06)] transition-all flex flex-col gap-4 h-full group"
              >
                <div className="flex items-center justify-between gap-3 w-full">
                  <div className="w-14 h-14 rounded-[20px] bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                    <Handshake className="w-7 h-7" aria-hidden="true" />
                  </div>
                  <span className="font-label text-xs font-semibold px-3 py-1 rounded-full bg-surface-container-low text-primary border border-outline-variant">
                    Juste rémunération
                  </span>
                </div>
                <h3 className="font-headline text-[22px] leading-[30px] font-semibold text-on-surface group-hover:text-primary transition-colors">
                  Équitable
                </h3>
                <p className="font-body text-[15px] leading-6 text-on-surface-variant text-pretty flex-1">
                  Contrats pluriannuels garantissant un prix rémunérateur aux agriculteurs et des conditions de travail dignes.
                </p>
                <span className="inline-flex items-center gap-1.5 font-label text-xs font-semibold text-primary">
                  Explorer les lots Équitables
                  <ArrowRight className="w-3.5 h-3.5" aria-hidden="true" />
                </span>
              </button>
            </div>
          </div>
        </section>

        {/* 6. STOP AU GREENWASHING (Split Comparison) */}
        <section id="anti-greenwashing" className="py-16 bg-surface">
          <div className="max-w-[1280px] mx-auto px-6 lg:px-8">
            <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
              <div className="max-w-2xl">
                <h2 className="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[44px] font-bold tracking-[-0.5px] text-on-surface mb-3 text-balance">
                  Stop au greenwashing
                </h2>
                <p className="font-body text-lg leading-7 text-on-surface-variant text-pretty">
                  Les mentions marketing floues masquent souvent la réalité. Comparez une promesse vague avec un score TraceVerte vérifié.
                </p>
              </div>

              {/* Interactive Product Comparison Selector */}
              <div className="flex items-center gap-1 p-1 bg-surface-container-low rounded-full border border-outline-variant self-start overflow-x-auto max-w-full">
                {products.slice(0, 3).map((item) => (
                  <button
                    key={item.id}
                    type="button"
                    onClick={() => setComparedProductId(item.id)}
                    className={`px-3.5 py-1.5 rounded-full font-label text-xs font-semibold transition-colors whitespace-nowrap shrink-0 ${
                      comparedProduct.id === item.id
                        ? 'bg-primary text-on-primary'
                        : 'text-on-surface-variant hover:text-forest-green'
                    }`}
                  >
                    {item.name}
                  </button>
                ))}
              </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
              {/* Left: Vague Eco Claim */}
              <article className="bg-surface-container-low rounded-3xl p-8 border border-outline-variant flex flex-col justify-between gap-6">
                <div className="flex flex-col gap-4">
                  <div className="flex items-center justify-between gap-3">
                    <span className="font-headline text-lg font-semibold text-on-surface">
                      Promesse marketing floue
                    </span>
                    <span
                      role="status"
                      className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container font-label text-xs font-semibold shrink-0"
                    >
                      <AlertTriangle className="w-3.5 h-3.5" aria-hidden="true" />
                      <span>Allégation non prouvée</span>
                    </span>
                  </div>

                  <div className="bg-surface rounded-[20px] p-6 border border-outline-variant">
                    <p className="font-headline text-[22px] leading-[30px] font-semibold text-on-surface-variant italic mb-3">
                      {comparedProduct.vagueClaimContrast}
                    </p>
                    <p className="font-body text-[15px] leading-6 text-on-surface-variant">
                      Aucune mention de l&apos;origine exacte des ingrédients, aucun bilan carbone chiffré et aucun certificat vérifiable.
                    </p>
                  </div>
                </div>

                <ul className="flex flex-col gap-3 font-body text-[15px] leading-6 text-on-surface-variant">
                  <li className="flex items-center gap-2.5">
                    <XCircle className="w-5 h-5 text-error shrink-0" aria-hidden="true" />
                    <span>Origine réelle des matières premières masquée</span>
                  </li>
                  <li className="flex items-center gap-2.5">
                    <XCircle className="w-5 h-5 text-error shrink-0" aria-hidden="true" />
                    <span>Empreinte CO₂ absente ou estimée sans méthode</span>
                  </li>
                  <li className="flex items-center gap-2.5">
                    <XCircle className="w-5 h-5 text-error shrink-0" aria-hidden="true" />
                    <span>Auto-déclaration sans audit tiers</span>
                  </li>
                </ul>
              </article>

              {/* Right: Verified TraceVerte Score */}
              <article className="bg-surface rounded-3xl p-8 border-2 border-primary shadow-[0_16px_40px_rgba(27,67,50,0.08)] flex flex-col justify-between gap-6">
                <div className="flex flex-col gap-4">
                  <div className="flex items-center justify-between gap-3">
                    <span className="font-headline text-lg font-semibold text-forest-green">
                      Score vérifié TraceVerte
                    </span>
                    <span className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary text-on-primary font-label text-xs font-semibold shrink-0">
                      <ShieldCheck className="w-3.5 h-3.5" aria-hidden="true" />
                      <span>
                        Score {comparedProduct.scoreLetter} · {comparedProduct.scoreNumeric}/100
                      </span>
                    </span>
                  </div>

                  <div className="bg-surface-container-low rounded-[20px] p-6 border border-outline-variant grid grid-cols-3 gap-4">
                    <div>
                      <p className="font-label text-xs font-semibold text-on-surface-variant">Empreinte</p>
                      <p className="font-headline text-[22px] leading-[30px] font-semibold text-forest-green tabular-nums">
                        {comparedProduct.carbonKg.toFixed(2).replace('.', ',')} kg
                      </p>
                      <p className="font-body text-[13px] text-on-surface-variant">
                        {comparedProduct.carbonUnit}
                      </p>
                    </div>
                    <div>
                      <p className="font-label text-xs font-semibold text-on-surface-variant">Distance</p>
                      <p className="font-headline text-[22px] leading-[30px] font-semibold text-forest-green tabular-nums">
                        {comparedProduct.distanceKm} km
                      </p>
                      <p className="font-body text-[13px] text-on-surface-variant">Circuit court</p>
                    </div>
                    <div>
                      <p className="font-label text-xs font-semibold text-on-surface-variant">Agrément</p>
                      <p className="font-mono text-[13px] font-medium text-primary mt-1">
                        {comparedProduct.agrement}
                      </p>
                      <p className="font-body text-[13px] text-on-surface-variant">
                        Audit {comparedProduct.auditYear}
                      </p>
                    </div>
                  </div>
                </div>

                <div className="flex flex-col gap-4">
                  <ul className="flex flex-col gap-3 font-body text-[15px] leading-6 text-on-surface">
                    <li className="flex items-center gap-2.5">
                      <CheckCircle2 className="w-5 h-5 text-primary shrink-0" aria-hidden="true" />
                      <span>Parcelle géolocalisée et producteur identifié ({comparedProduct.producer})</span>
                    </li>
                    <li className="flex items-center gap-2.5">
                      <CheckCircle2 className="w-5 h-5 text-primary shrink-0" aria-hidden="true" />
                      <span>Calcul carbone certifié selon la norme Agribalyse</span>
                    </li>
                    <li className="flex items-center gap-2.5">
                      <CheckCircle2 className="w-5 h-5 text-primary shrink-0" aria-hidden="true" />
                      <span>Preuves documentaires consultables en un scan</span>
                    </li>
                  </ul>

                  <button
                    type="button"
                    onClick={() => setSelectedPassport(comparedProduct)}
                    className="self-start inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-container text-on-primary-container font-label text-xs font-semibold hover:bg-mint transition-colors"
                  >
                    Consulter le passeport {comparedProduct.code}
                    <ArrowRight className="w-3.5 h-3.5" aria-hidden="true" />
                  </button>
                </div>
              </article>
            </div>
          </div>
        </section>

        {/* 7. TESTIMONIALS */}
        <section className="py-16 bg-surface-container-low">
          <div className="max-w-[1280px] mx-auto px-6 lg:px-8">
            <div className="text-center max-w-2xl mx-auto mb-12">
              <h2 className="font-headline text-[28px] leading-[34px] lg:text-[36px] lg:leading-[44px] font-bold tracking-[-0.5px] text-on-surface mb-3 text-balance">
                Ils font confiance à TraceVerte
              </h2>
              <p className="font-body text-lg leading-7 text-on-surface-variant text-pretty">
                Consommateurs exigeants et producteurs engagés partagent leur quotidien avec la plateforme.
              </p>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-8 items-stretch">
              {/* Farmer Testimonial */}
              <article className="bg-surface rounded-3xl p-8 border border-outline-variant shadow-[0_8px_24px_rgba(27,67,50,0.06)] flex flex-col justify-between gap-6">
                <p className="font-body text-lg leading-7 text-on-surface text-pretty">
                  « Avant, nos efforts pour cultiver sans pesticides étaient noyés sous les emballages verts de la grande distribution. Avec TraceVerte, nos clients voient nos analyses de sol et notre juste rémunération en 2 secondes. »
                </p>
                <div className="flex items-center gap-4 pt-3 border-t border-surface-container">
                  <ResilientImage
                    src={FARMER_AVATAR_IMG}
                    alt="Marc Delacroix, maraîcher biologique"
                    fallbackLabel="MD"
                    className="w-14 h-14 rounded-full object-cover object-top border border-outline-variant shrink-0"
                  />
                  <div>
                    <p className="font-headline text-lg font-semibold text-on-surface">Marc Delacroix</p>
                    <p className="font-body text-[13px] text-on-surface-variant">
                      Producteur bio · Ferme du Val Vert (Drôme)
                    </p>
                  </div>
                </div>
              </article>

              {/* Consumer Testimonial */}
              <article className="bg-surface rounded-3xl p-8 border border-outline-variant shadow-[0_8px_24px_rgba(27,67,50,0.06)] flex flex-col justify-between gap-6">
                <p className="font-body text-lg leading-7 text-on-surface text-pretty">
                  « Je scanne mes produits directement en rayon. En un coup d&apos;œil, je sais d&apos;où vient le lait ou les légumes, combien de kilomètres ils ont parcourus et si le label affiché est réellement vérifié. »
                </p>
                <div className="flex items-center gap-4 pt-3 border-t border-surface-container">
                  <ResilientImage
                    src={CONSUMER_AVATAR_IMG}
                    alt="Camille Laurent, consommatrice à Lyon"
                    fallbackLabel="CL"
                    className="w-14 h-14 rounded-full object-cover object-top border border-outline-variant shrink-0"
                  />
                  <div>
                    <p className="font-headline text-lg font-semibold text-on-surface">Camille Laurent</p>
                    <p className="font-body text-[13px] text-on-surface-variant">Consommatrice · Lyon</p>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </section>
      </main>

      {/* 8. FOOTER IN DEEP FOREST GREEN */}
      <footer className="bg-forest-green text-pure-white pt-16 pb-10">
        <div className="max-w-[1280px] mx-auto px-6 lg:px-8">
          <div className="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-primary">
            <div className="md:col-span-5 flex flex-col gap-4">
              <div className="flex items-center gap-2.5">
                <svg
                  width="32"
                  height="32"
                  viewBox="0 0 36 36"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                  aria-hidden="true"
                >
                  <path
                    d="M6 30C6 16 15 6 30 6C30 21 20 30 6 30Z"
                    fill="#52B788"
                    stroke="#FFFFFF"
                    strokeWidth="2"
                    strokeLinejoin="round"
                  />
                  <path
                    d="M7 29C12 24 16 19 20 15C23 12 26 9 29 7"
                    stroke="#FFFFFF"
                    strokeWidth="2"
                    strokeLinecap="round"
                  />
                </svg>
                <span className="font-display text-[22px] font-semibold text-pure-white">TraceVerte</span>
              </div>
              <p className="font-body text-[15px] leading-6 text-mint max-w-sm">
                La plateforme indépendante de traçabilité alimentaire « de la ferme à l&apos;assiette », contre le greenwashing.
              </p>
            </div>

            <div className="md:col-span-2 flex flex-col gap-3">
              <h3 className="font-label text-sm font-semibold text-pure-white">Plateforme</h3>
              <a href="#accueil" className="font-body text-[13px] text-mint hover:text-pure-white transition-colors">
                Accueil
              </a>
              <a href="/produits" className="font-body text-[13px] text-mint hover:text-pure-white transition-colors">
                Catalogue produits
              </a>
              <button
                type="button"
                onClick={() => setScannerOpen(true)}
                className="text-left font-body text-[13px] text-mint hover:text-pure-white transition-colors"
              >
                Scanner un produit
              </button>
              <a href="#parcours" className="font-body text-[13px] text-mint hover:text-pure-white transition-colors">
                Le parcours
              </a>
            </div>

            <div className="md:col-span-2 flex flex-col gap-3">
              <h3 className="font-label text-sm font-semibold text-pure-white">Confiance</h3>
              <a
                href="#certifications"
                className="font-body text-[13px] text-mint hover:text-pure-white transition-colors"
              >
                Certifications
              </a>
              <a
                href="#anti-greenwashing"
                className="font-body text-[13px] text-mint hover:text-pure-white transition-colors"
              >
                Stop au greenwashing
              </a>
              <button
                type="button"
                onClick={() => openCatalogue('Tous')}
                className="text-left font-body text-[13px] text-mint hover:text-pure-white transition-colors"
              >
                Producteurs
              </button>
            </div>

            <div className="md:col-span-3 flex flex-col gap-3">
              <h3 className="font-label text-sm font-semibold text-pure-white">Espace professionnels</h3>
              <p className="font-body text-[13px] text-mint">
                Producteurs, transformateurs et distributeurs : déclarez vos lots en toute transparence.
              </p>
              <button
                type="button"
                onClick={() => setAuthModalOpen(true)}
                className="self-start mt-1 px-4 py-2 rounded-full bg-fresh-green text-forest-green font-label text-xs font-semibold hover:bg-mint transition-colors whitespace-nowrap"
              >
                {session?.role === 'producteur' ? 'Déclarer un lot' : 'Accéder à l’espace pro'}
              </button>
            </div>
          </div>

          <div className="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-mint font-body text-[13px]">
            <p>© 2026 TraceVerte. Tous droits réservés.</p>
            <div className="flex items-center gap-6">
              <button
                type="button"
                onClick={() => setInfoTopic('mentions')}
                className="hover:text-pure-white transition-colors"
              >
                Mentions légales
              </button>
              <button
                type="button"
                onClick={() => setInfoTopic('methodologie')}
                className="hover:text-pure-white transition-colors"
              >
                Méthodologie carbone
              </button>
            </div>
          </div>
        </div>
      </footer>

      {/* INTERACTIVE MODALS */}
      <ScannerModal
        isOpen={scannerOpen}
        onClose={() => setScannerOpen(false)}
        products={products}
        onSelectProduct={(product) => setSelectedPassport(product)}
      />

      <PassportModal
        product={selectedPassport}
        onClose={() => setSelectedPassport(null)}
      />

      <CatalogueModal
        key={`${catalogueOpen}-${catalogueFilter}`}
        isOpen={catalogueOpen}
        onClose={() => setCatalogueOpen(false)}
        products={products}
        initialFilter={catalogueFilter}
        onSelectProduct={(product) => setSelectedPassport(product)}
      />

      <AuthAndProducerModal
        isOpen={authModalOpen}
        onClose={() => setAuthModalOpen(false)}
        session={session}
        onLogin={(newSession) => setSession(newSession)}
        onLogout={() => setSession(null)}
        onCreateLot={handleCreateLot}
      />

      <InfoModal topic={infoTopic} onClose={() => setInfoTopic(null)} />
    </div>
  );
}
