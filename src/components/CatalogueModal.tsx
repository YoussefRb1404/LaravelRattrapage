import { useMemo, useState } from 'react';
import { ArrowRight, Leaf, MapPin, Search, ShieldCheck, X } from 'lucide-react';
import { CertificationType, ProductPassport } from '../types/traceability';

interface CatalogueModalProps {
  isOpen: boolean;
  onClose: () => void;
  products: ProductPassport[];
  initialFilter: 'Tous' | CertificationType;
  onSelectProduct: (product: ProductPassport) => void;
}

export function CatalogueModal({
  isOpen,
  onClose,
  products,
  initialFilter,
  onSelectProduct,
}: CatalogueModalProps) {
  const [activeFilter, setActiveFilter] = useState<'Tous' | CertificationType>(initialFilter);
  const [query, setQuery] = useState('');

  // Keep synced when opened from a specific certification card
  const effectiveFilter = activeFilter;

  const filteredProducts = useMemo(() => {
    const q = query.trim().toLowerCase();
    return products.filter((p) => {
      const matchesCert = effectiveFilter === 'Tous' || p.certifications.includes(effectiveFilter);
      const matchesQuery =
        !q ||
        p.name.toLowerCase().includes(q) ||
        p.producer.toLowerCase().includes(q) ||
        p.region.toLowerCase().includes(q) ||
        p.code.toLowerCase().includes(q);
      return matchesCert && matchesQuery;
    });
  }, [products, effectiveFilter, query]);

  if (!isOpen) return null;

  const filterTabs: Array<'Tous' | CertificationType> = ['Tous', 'Bio', 'Local', 'Équitable'];

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-forest-green/45 backdrop-blur-xs p-4"
      role="dialog"
      aria-modal="true"
      aria-labelledby="catalogue-modal-title"
    >
      <div className="bg-surface rounded-2xl border border-outline-variant shadow-[0_24px_64px_rgba(27,67,50,0.22)] w-full max-w-4xl overflow-hidden flex flex-col max-h-[90vh]">
        <div className="px-6 py-5 border-b border-surface-container flex items-center justify-between gap-4">
          <div>
            <h2 id="catalogue-modal-title" className="font-headline text-xl font-bold text-on-surface">
              Producteurs &amp; lots vérifiés
            </h2>
            <p className="font-body text-xs text-on-surface-variant">
              Consultez les exploitations auditées et le passeport complet de chaque produit
            </p>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Fermer l'annuaire"
            className="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors"
          >
            <X className="w-5 h-5" aria-hidden="true" />
          </button>
        </div>

        <div className="p-6 border-b border-surface-container bg-surface-container-low flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
          <div className="flex items-center gap-1 p-1 bg-surface rounded-full border border-outline-variant overflow-x-auto">
            {filterTabs.map((tab) => (
              <button
                key={tab}
                type="button"
                onClick={() => setActiveFilter(tab)}
                className={`px-4 py-1.5 rounded-full font-label text-xs font-semibold transition-colors whitespace-nowrap shrink-0 ${
                  effectiveFilter === tab
                    ? 'bg-primary text-on-primary'
                    : 'text-on-surface-variant hover:text-forest-green'
                }`}
              >
                {tab === 'Local' ? 'Local (< 150 km)' : tab}
              </button>
            ))}
          </div>

          <div className="relative sm:w-72">
            <Search className="w-4 h-4 text-primary absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" />
            <input
              type="search"
              value={query}
              onChange={(e) => setQuery(e.target.value)}
              placeholder="Filtrer par producteur, région..."
              aria-label="Filtrer les producteurs et lots"
              className="w-full pl-10 pr-4 py-2 rounded-full bg-surface border border-outline-variant text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none"
            />
          </div>
        </div>

        <div className="p-6 overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-4">
          {filteredProducts.length === 0 ? (
            <div className="md:col-span-2 py-12 text-center flex flex-col items-center gap-2">
              <Leaf className="w-8 h-8 text-outline" aria-hidden="true" />
              <p className="font-headline text-base font-semibold text-on-surface">
                Aucun produit ne correspond à cette recherche
              </p>
              <button
                type="button"
                onClick={() => {
                  setActiveFilter('Tous');
                  setQuery('');
                }}
                className="mt-2 px-4 py-2 rounded-full bg-primary-container text-on-primary-container font-label text-xs font-semibold hover:bg-mint transition-colors"
              >
                Réinitialiser les filtres
              </button>
            </div>
          ) : (
            filteredProducts.map((item) => (
              <button
                key={item.id}
                type="button"
                onClick={() => {
                  onSelectProduct(item);
                  onClose();
                }}
                className="text-left p-5 rounded-xl bg-surface border border-outline-variant hover:border-primary shadow-[0_6px_20px_rgba(27,67,50,0.05)] transition-all flex flex-col justify-between gap-4 group"
              >
                <div className="flex items-start justify-between gap-3">
                  <div>
                    <p className="font-mono text-xs text-primary">{item.code}</p>
                    <h3 className="font-headline text-base font-semibold text-on-surface mt-0.5 group-hover:text-primary transition-colors">
                      {item.name}
                    </h3>
                    <p className="font-body text-xs text-on-surface-variant flex items-center gap-1 mt-1">
                      <MapPin className="w-3.5 h-3.5 text-secondary shrink-0" aria-hidden="true" />
                      {item.producer} · {item.region}
                    </p>
                  </div>
                  <span className="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-xs font-semibold shrink-0">
                    <ShieldCheck className="w-3.5 h-3.5" aria-hidden="true" />
                    {item.scoreLetter} · {item.scoreNumeric}
                  </span>
                </div>

                <div className="flex items-center justify-between pt-3 border-t border-surface-container text-xs">
                  <div className="flex items-center gap-3 text-on-surface-variant tabular-nums">
                    <span className="font-mono text-forest-green font-medium">
                      {item.carbonKg.toFixed(2).replace('.', ',')} kg CO₂e
                    </span>
                    <span aria-hidden="true">·</span>
                    <span>{item.distanceKm} km</span>
                    <span aria-hidden="true">·</span>
                    <span>{item.certifications.join(', ')}</span>
                  </div>
                  <span className="inline-flex items-center gap-1 font-label font-semibold text-primary shrink-0">
                    Passeport
                    <ArrowRight className="w-3.5 h-3.5" aria-hidden="true" />
                  </span>
                </div>
              </button>
            ))
          )}
        </div>
      </div>
    </div>
  );
}
