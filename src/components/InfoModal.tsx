import { Leaf, Scale, X } from 'lucide-react';

interface InfoModalProps {
  topic: 'mentions' | 'methodologie' | null;
  onClose: () => void;
}

export function InfoModal({ topic, onClose }: InfoModalProps) {
  if (!topic) return null;

  const isMethodology = topic === 'methodologie';

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-forest-green/45 backdrop-blur-xs p-4"
      role="dialog"
      aria-modal="true"
      aria-labelledby="info-modal-title"
    >
      <div className="bg-surface rounded-2xl border border-outline-variant shadow-[0_24px_64px_rgba(27,67,50,0.22)] w-full max-w-lg overflow-hidden">
        <div className="px-6 py-5 border-b border-surface-container flex items-center justify-between gap-4">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
              {isMethodology ? (
                <Leaf className="w-5 h-5" aria-hidden="true" />
              ) : (
                <Scale className="w-5 h-5" aria-hidden="true" />
              )}
            </div>
            <h2 id="info-modal-title" className="font-headline text-lg font-bold text-on-surface">
              {isMethodology ? 'Méthodologie carbone & audits' : 'Mentions légales TraceVerte'}
            </h2>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Fermer"
            className="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors"
          >
            <X className="w-5 h-5" aria-hidden="true" />
          </button>
        </div>

        <div className="p-6 flex flex-col gap-4 font-body text-sm text-on-surface-variant leading-relaxed">
          {isMethodology ? (
            <>
              <p>
                Les empreintes carbone publiées sur TraceVerte sont calculées selon le référentiel public{' '}
                <strong className="text-on-surface">Agribalyse (ADEME)</strong> et la méthodologie européenne{' '}
                <strong className="text-on-surface">PEF (Product Environmental Footprint)</strong>.
              </p>
              <p>
                Chaque score prend en compte quatre postes vérifiés sur pièces : la phase agricole (intrants, énergie, occupation des sols), la transformation, la logistique kilométrique réelle et l&apos;emballage.
              </p>
              <p>
                Les certifications affichées (AB, Eurofeuille, HVE, AOP, commerce équitable) sont vérifiées annuellement auprès des organismes certificateurs accrédités (Écocert, Certipaq, Bureau Veritas).
              </p>
            </>
          ) : (
            <>
              <p>
                <strong className="text-on-surface">TraceVerte</strong> est une plateforme indépendante dédiée à la transparence alimentaire de la ferme à l&apos;assiette.
              </p>
              <p>
                L&apos;accès aux passeports produits est gratuit pour tous les consommateurs. Aucun classement ni score n&apos;est sponsorisé par des marques agroalimentaires.
              </p>
              <p>
                Siège éditorial : Lyon, Auvergne-Rhône-Alpes, France. Données hébergées et traitées conformément au RGPD.
              </p>
            </>
          )}
        </div>

        <div className="px-6 py-4 bg-surface-container-low border-t border-outline-variant flex justify-end">
          <button
            type="button"
            onClick={onClose}
            className="px-5 py-2 rounded-full bg-primary text-on-primary font-label text-xs font-semibold hover:bg-forest-green transition-colors"
          >
            Compris
          </button>
        </div>
      </div>
    </div>
  );
}
