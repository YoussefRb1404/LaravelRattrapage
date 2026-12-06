import {
  AlertTriangle,
  CheckCircle2,
  Download,
  Factory,
  Leaf,
  MapPin,
  ShieldCheck,
  Tractor,
  Truck,
  Utensils,
  X,
} from 'lucide-react';
import { ProductPassport } from '../types/traceability';

interface PassportModalProps {
  product: ProductPassport | null;
  onClose: () => void;
}

export function PassportModal({ product, onClose }: PassportModalProps) {
  if (!product) return null;

  const totalCarbon = product.carbonKg || 1;
  const breakdownItems = [
    { label: 'Agriculture & élevage', value: product.carbonBreakdown.agriculture, color: 'bg-forest-green' },
    { label: 'Transformation', value: product.carbonBreakdown.transformation, color: 'bg-primary' },
    { label: 'Transport', value: product.carbonBreakdown.transport, color: 'bg-secondary' },
    { label: 'Emballage', value: product.carbonBreakdown.emballage, color: 'bg-mint' },
  ];

  const stages = [
    { key: 'producteur', title: '1. Producteur', icon: Tractor, data: product.journey.producteur },
    { key: 'transformateur', title: '2. Transformateur', icon: Factory, data: product.journey.transformateur },
    { key: 'distributeur', title: '3. Distributeur', icon: Truck, data: product.journey.distributeur },
    { key: 'consommateur', title: '4. Consommateur', icon: Utensils, data: product.journey.consommateur },
  ];

  function handleDownloadAudit() {
    if (!product) return;
    const summary = [
      `PASSEPORT PRODUIT TRACEVERTE — ${product.code}`,
      `Produit : ${product.name} (${product.category})`,
      `Producteur : ${product.producer} — ${product.region}`,
      `Parcelle : ${product.parcelCoords}`,
      `Date de récolte : ${product.harvestDate}`,
      `Score TraceVerte : Score ${product.scoreLetter} (${product.scoreNumeric}/100)`,
      `Empreinte carbone (Agribalyse) : ${product.carbonKg.toFixed(2).replace('.', ',')} ${product.carbonUnit}`,
      `Distance parcourue : ${product.distanceKm} km`,
      `Part rémunération producteur : ${product.producerSharePercent} %`,
      `Agrément & Audit : ${product.agrement} · ${product.auditOrg} (${product.auditYear})`,
      `Certifications : ${product.certifications.join(' · ')}`,
      ``,
      `CHAÎNE DE TRAÇABILITÉ :`,
      `- Producteur : ${product.journey.producteur.actor} (${product.journey.producteur.date}) [${product.journey.producteur.verificationCode}]`,
      `- Transformateur : ${product.journey.transformateur.actor} (${product.journey.transformateur.date}) [${product.journey.transformateur.verificationCode}]`,
      `- Distributeur : ${product.journey.distributeur.actor} (${product.journey.distributeur.date}) [${product.journey.distributeur.verificationCode}]`,
      `- Consommateur : ${product.journey.consommateur.actor} (${product.journey.consommateur.date}) [${product.journey.consommateur.verificationCode}]`,
    ].join('\n');

    const blob = new Blob([summary], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `passeport-${product.code.toLowerCase()}.txt`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
  }

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-forest-green/45 backdrop-blur-xs p-4"
      role="dialog"
      aria-modal="true"
      aria-labelledby="passport-title"
    >
      <div className="bg-surface rounded-2xl border border-outline-variant shadow-[0_24px_64px_rgba(27,67,50,0.24)] w-full max-w-3xl overflow-hidden flex flex-col max-h-[92vh]">
        {/* Header */}
        <div className="px-6 py-5 bg-surface-container-low border-b border-outline-variant flex items-start justify-between gap-4">
          <div className="flex items-start gap-3.5 min-w-0">
            <div className="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0">
              <Leaf className="w-6 h-6" aria-hidden="true" />
            </div>
            <div className="min-w-0">
              <div className="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant mb-1">
                <span className="font-mono font-medium text-primary">{product.code}</span>
                <span aria-hidden="true">·</span>
                <span>{product.category}</span>
                <span aria-hidden="true">·</span>
                <span>{product.certifications.join(' / ')}</span>
              </div>
              <h2 id="passport-title" className="font-display text-xl sm:text-2xl font-bold text-forest-green truncate">
                {product.name}
              </h2>
              <p className="font-body text-sm text-on-surface-variant">
                {product.producer} · {product.region}
              </p>
            </div>
          </div>

          <div className="flex items-center gap-2.5 shrink-0">
            <span className="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-primary text-on-primary font-label text-xs font-semibold whitespace-nowrap">
              <ShieldCheck className="w-4 h-4" aria-hidden="true" />
              Score {product.scoreLetter} · {product.scoreNumeric}/100
            </span>
            <button
              type="button"
              onClick={onClose}
              aria-label="Fermer le passeport"
              className="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors"
            >
              <X className="w-5 h-5" aria-hidden="true" />
            </button>
          </div>
        </div>

        {/* Body */}
        <div className="p-6 overflow-y-auto flex flex-col gap-6">
          {/* Top Key Metrics */}
          <div className="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-surface-container-low rounded-xl p-5 border border-outline-variant">
            <div>
              <p className="font-label text-xs font-semibold text-on-surface-variant">Empreinte</p>
              <p className="font-headline text-xl font-bold text-forest-green tabular-nums mt-0.5">
                {product.carbonKg.toFixed(2).replace('.', ',')} kg
              </p>
              <p className="font-body text-xs text-on-surface-variant">{product.carbonUnit}</p>
            </div>
            <div>
              <p className="font-label text-xs font-semibold text-on-surface-variant">Distance totale</p>
              <p className="font-headline text-xl font-bold text-forest-green tabular-nums mt-0.5">
                {product.distanceKm} km
              </p>
              <p className="font-body text-xs text-on-surface-variant">
                {product.distanceKm <= 150 ? 'Circuit court vérifié' : 'Traçabilité régionale'}
              </p>
            </div>
            <div>
              <p className="font-label text-xs font-semibold text-on-surface-variant">Part producteur</p>
              <p className="font-headline text-xl font-bold text-forest-green tabular-nums mt-0.5">
                {product.producerSharePercent} %
              </p>
              <p className="font-body text-xs text-on-surface-variant">Du prix payé</p>
            </div>
            <div>
              <p className="font-label text-xs font-semibold text-on-surface-variant">Agrément officiel</p>
              <p className="font-mono text-sm font-semibold text-primary mt-1.5">{product.agrement}</p>
              <p className="font-body text-xs text-on-surface-variant">
                {product.auditOrg} · {product.auditYear}
              </p>
            </div>
          </div>

          {/* Carbon Breakdown */}
          <div className="rounded-xl p-5 border border-outline-variant bg-surface flex flex-col gap-3">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <h3 className="font-headline text-base font-semibold text-on-surface">
                Décomposition carbone (Norme Agribalyse)
              </h3>
              <span className="font-mono text-xs text-on-surface-variant flex items-center gap-1">
                <MapPin className="w-3.5 h-3.5 text-primary" aria-hidden="true" />
                {product.parcelCoords}
              </span>
            </div>

            <div className="w-full h-3 rounded-full overflow-hidden flex bg-surface-container-low">
              {breakdownItems.map((item) => (
                <div
                  key={item.label}
                  className={item.color}
                  style={{ width: `${Math.max(6, (item.value / totalCarbon) * 100)}%` }}
                  title={`${item.label} : ${item.value.toFixed(2)} kg CO₂e`}
                />
              ))}
            </div>

            <div className="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-1">
              {breakdownItems.map((item) => (
                <div key={item.label} className="flex items-center gap-2 text-xs">
                  <span className={`w-2.5 h-2.5 rounded-xs shrink-0 ${item.color}`} aria-hidden="true" />
                  <div className="min-w-0">
                    <p className="text-on-surface-variant truncate">{item.label}</p>
                    <p className="font-mono font-semibold text-forest-green tabular-nums">
                      {item.value.toFixed(2).replace('.', ',')} kg
                    </p>
                  </div>
                </div>
              ))}
            </div>
          </div>

          {/* 4-Stage Vine Timeline */}
          <div className="flex flex-col gap-3">
            <h3 className="font-headline text-base font-semibold text-on-surface">
              Parcours horodaté de la ferme à l&apos;assiette
            </h3>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
              {stages.map((stage) => {
                const Icon = stage.icon;
                return (
                  <div
                    key={stage.key}
                    className="rounded-xl p-4 bg-surface-container-low border border-outline-variant flex flex-col gap-2"
                  >
                    <div className="flex items-center justify-between gap-2">
                      <div className="flex items-center gap-2">
                        <div className="w-8 h-8 rounded-full bg-surface border border-secondary text-primary flex items-center justify-center shrink-0">
                          <Icon className="w-4 h-4" aria-hidden="true" />
                        </div>
                        <span className="font-headline text-sm font-semibold text-on-surface">{stage.title}</span>
                      </div>
                      <span className="font-mono text-[11px] text-primary">{stage.data.verificationCode}</span>
                    </div>
                    <p className="font-label text-xs font-semibold text-forest-green">{stage.data.actor}</p>
                    <p className="font-body text-xs text-on-surface-variant leading-relaxed">
                      {stage.data.summary}
                    </p>
                    <p className="font-body text-[11px] text-on-surface-variant pt-1 border-t border-outline-variant/60">
                      {stage.data.location} · {stage.data.date}
                    </p>
                  </div>
                );
              })}
            </div>
          </div>

          {/* Anti-greenwashing contrast */}
          <div className="rounded-xl p-4 bg-error-container/50 border border-error/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div className="flex items-start gap-2.5">
              <AlertTriangle className="w-4 h-4 text-error shrink-0 mt-0.5" aria-hidden="true" />
              <p className="font-body text-xs text-on-error-container">
                <strong>Contre le greenwashing :</strong> contrairement à une allégation vague ({product.vagueClaimContrast}), chaque étape de ce lot est vérifiée par {product.auditOrg}.
              </p>
            </div>
            <span className="inline-flex items-center gap-1 text-xs font-semibold text-primary shrink-0">
              <CheckCircle2 className="w-4 h-4" aria-hidden="true" />
              Preuve complète
            </span>
          </div>
        </div>

        {/* Footer */}
        <div className="px-6 py-4 bg-surface-container-low border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
          <p className="font-body text-xs text-on-surface-variant">
            Récolte : {product.harvestDate} · Données publiques vérifiables
          </p>
          <div className="flex items-center gap-3">
            <button
              type="button"
              onClick={handleDownloadAudit}
              className="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-primary text-primary font-label text-xs font-semibold hover:bg-surface-container transition-colors whitespace-nowrap shrink-0"
            >
              <Download className="w-4 h-4" aria-hidden="true" />
              Télécharger la fiche d&apos;audit
            </button>
            <button
              type="button"
              onClick={onClose}
              className="px-5 py-2 rounded-full bg-primary text-on-primary font-label text-xs font-semibold hover:bg-forest-green transition-colors whitespace-nowrap shrink-0"
            >
              Fermer
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}
