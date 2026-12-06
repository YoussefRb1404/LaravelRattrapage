import { useState } from 'react';
import { CheckCircle2, LogOut, PlusCircle, ShieldCheck, Tractor, User, X } from 'lucide-react';
import { CertificationType, ProductPassport, UserSession } from '../types/traceability';

interface AuthAndProducerModalProps {
  isOpen: boolean;
  onClose: () => void;
  session: UserSession | null;
  onLogin: (session: UserSession) => void;
  onLogout: () => void;
  onCreateLot: (lot: ProductPassport) => void;
}

export function AuthAndProducerModal({
  isOpen,
  onClose,
  session,
  onLogin,
  onLogout,
  onCreateLot,
}: AuthAndProducerModalProps) {
  const [email, setEmail] = useState('');
  const [role, setRole] = useState<'consommateur' | 'producteur'>('producteur');
  const [orgName, setOrgName] = useState('');
  const [formError, setFormError] = useState<string | null>(null);

  // Producer lot declaration fields
  const [lotName, setLotName] = useState('');
  const [lotCategory, setLotCategory] = useState('Fruits & Légumes');
  const [lotRegion, setLotRegion] = useState('Drôme (26)');
  const [lotDistance, setLotDistance] = useState('45');
  const [lotCarbon, setLotCarbon] = useState('0.39');
  const [lotAgrement, setLotAgrement] = useState('FR-BIO-01');
  const [lotCerts, setLotCerts] = useState<CertificationType[]>(['Bio', 'Local']);
  const [lotSuccess, setLotSuccess] = useState<string | null>(null);

  if (!isOpen) return null;

  function handleLoginSubmit(e: React.FormEvent) {
    e.preventDefault();
    const trimmedEmail = email.trim();
    if (!trimmedEmail || !trimmedEmail.includes('@')) {
      setFormError('Veuillez saisir une adresse e-mail valide.');
      return;
    }
    if (role === 'producteur' && !orgName.trim()) {
      setFormError("Veuillez indiquer le nom de votre ferme ou entreprise.");
      return;
    }
    setFormError(null);
    const derivedName = trimmedEmail.split('@')[0].replace(/[._]/g, ' ');
    onLogin({
      name: derivedName.charAt(0).toUpperCase() + derivedName.slice(1),
      email: trimmedEmail,
      role,
      organization: role === 'producteur' ? orgName.trim() : undefined,
    });
  }

  function handleQuickDemo(selectedRole: 'consommateur' | 'producteur') {
    setFormError(null);
    if (selectedRole === 'producteur') {
      onLogin({
        name: 'Marc Delacroix',
        email: 'marc@ferme-val-vert.fr',
        role: 'producteur',
        organization: 'Ferme du Val Vert',
      });
    } else {
      onLogin({
        name: 'Camille Laurent',
        email: 'camille.laurent@exemple.fr',
        role: 'consommateur',
      });
    }
  }

  function toggleCert(cert: CertificationType) {
    setLotCerts((prev) =>
      prev.includes(cert) ? prev.filter((c) => c !== cert) : [...prev, cert]
    );
  }

  function handleCreateLotSubmit(e: React.FormEvent) {
    e.preventDefault();
    if (!lotName.trim()) {
      setFormError('Veuillez saisir le nom du produit.');
      return;
    }
    const distanceVal = Math.max(1, Number(lotDistance) || 35);
    const carbonVal = Math.max(0.1, Number(lotCarbon.replace(',', '.')) || 0.45);
    const randomCode = Math.floor(600 + Math.random() * 390);
    const code = `TV-2026-${randomCode}`;
    const producerName = session?.organization || 'Exploitation Certifiée';

    const newLot: ProductPassport = {
      id: `${lotName.toLowerCase().replace(/[^a-z0-9]+/g, '-')}-${randomCode}`,
      code,
      name: lotName.trim(),
      category: lotCategory,
      producer: producerName,
      region: lotRegion.trim() || 'Auvergne-Rhône-Alpes',
      distanceKm: distanceVal,
      carbonKg: carbonVal,
      carbonUnit: 'kg CO₂e / kg',
      scoreLetter: 'A',
      scoreNumeric: Math.min(98, Math.max(85, Math.round(100 - carbonVal * 10 - distanceVal * 0.04))),
      agrement: lotAgrement.trim() || 'FR-BIO-01',
      auditYear: 2026,
      auditOrg: 'Écocert France',
      certifications: lotCerts.length > 0 ? lotCerts : ['Local'],
      parcelCoords: '44.8102° N, 5.0410° E · Parcelle Vérifiée',
      harvestDate: 'Aujourd’hui · 2026',
      producerSharePercent: 65,
      vagueClaimContrast: '« Produit fermier authentique et naturel »',
      carbonBreakdown: {
        agriculture: Number((carbonVal * 0.58).toFixed(2)),
        transformation: Number((carbonVal * 0.14).toFixed(2)),
        transport: Number((carbonVal * 0.18).toFixed(2)),
        emballage: Number((carbonVal * 0.10).toFixed(2)),
      },
      journey: {
        producteur: {
          actor: `${producerName} — ${session?.name || 'Producteur'}`,
          location: lotRegion,
          date: 'Déclaré aujourd’hui',
          summary: 'Lot enregistré avec données parcellaires et pratiques agricoles vérifiées.',
          verificationCode: `PRD-${randomCode}`,
        },
        transformateur: {
          actor: 'Atelier de conditionnement local',
          location: lotRegion,
          date: 'Contrôlé',
          summary: 'Tri et conditionnement sans additifs chimiques ni conservateurs de synthèse.',
          verificationCode: `TRF-${randomCode}`,
        },
        distributeur: {
          actor: 'Distribution Circuit Court',
          location: `${distanceVal} km vérifiés`,
          date: 'Planifié',
          summary: 'Transport mutualisé optimisé pour limiter les émissions par kilogramme.',
          verificationCode: `DST-${randomCode}`,
        },
        consommateur: {
          actor: 'Passeport public TraceVerte',
          location: 'QR Code actif',
          date: 'En ligne',
          summary: 'Fiche accessible immédiatement par les consommateurs en rayon.',
          verificationCode: code,
        },
      },
    };

    setFormError(null);
    setLotSuccess(`Lot ${code} publié avec succès dans le registre public.`);
    onCreateLot(newLot);
    setLotName('');
  }

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-forest-green/45 backdrop-blur-xs p-4"
      role="dialog"
      aria-modal="true"
      aria-labelledby="auth-modal-title"
    >
      <div className="bg-surface rounded-2xl border border-outline-variant shadow-[0_24px_64px_rgba(27,67,50,0.22)] w-full max-w-xl overflow-hidden flex flex-col max-h-[90vh]">
        <div className="px-6 py-5 border-b border-surface-container flex items-center justify-between gap-4">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
              {session?.role === 'producteur' ? (
                <Tractor className="w-5 h-5" aria-hidden="true" />
              ) : (
                <User className="w-5 h-5" aria-hidden="true" />
              )}
            </div>
            <div>
              <h2 id="auth-modal-title" className="font-headline text-lg font-bold text-on-surface">
                {session
                  ? session.role === 'producteur'
                    ? 'Espace Professionnel · Producteur'
                    : 'Mon compte TraceVerte'
                  : 'Connexion à TraceVerte'}
              </h2>
              <p className="font-body text-xs text-on-surface-variant">
                {session
                  ? `Connecté en tant que ${session.name} (${session.email})`
                  : 'Accédez à votre espace consommateur ou déclarez vos lots producteur'}
              </p>
            </div>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Fermer la fenêtre"
            className="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors"
          >
            <X className="w-5 h-5" aria-hidden="true" />
          </button>
        </div>

        <div className="p-6 overflow-y-auto flex flex-col gap-5">
          {!session ? (
            <>
              {/* Quick Demo Profiles */}
              <div className="rounded-xl bg-surface-container-low p-4 border border-outline-variant flex flex-col gap-2.5">
                <p className="font-label text-xs font-semibold text-on-surface">
                  Accès rapide (profils de démonstration)
                </p>
                <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                  <button
                    type="button"
                    onClick={() => handleQuickDemo('producteur')}
                    className="p-3 rounded-lg bg-surface border border-outline-variant hover:border-primary text-left transition-colors"
                  >
                    <p className="font-label text-xs font-semibold text-forest-green">Producteur vérifié</p>
                    <p className="font-body text-xs text-on-surface-variant mt-0.5">
                      Marc Delacroix · Ferme du Val Vert
                    </p>
                  </button>
                  <button
                    type="button"
                    onClick={() => handleQuickDemo('consommateur')}
                    className="p-3 rounded-lg bg-surface border border-outline-variant hover:border-primary text-left transition-colors"
                  >
                    <p className="font-label text-xs font-semibold text-forest-green">Consommatrice</p>
                    <p className="font-body text-xs text-on-surface-variant mt-0.5">
                      Camille Laurent · Lyon
                    </p>
                  </button>
                </div>
              </div>

              <form onSubmit={handleLoginSubmit} className="flex flex-col gap-4">
                <div className="flex items-center gap-2 p-1 rounded-full bg-surface-container-low border border-outline-variant">
                  <button
                    type="button"
                    onClick={() => setRole('producteur')}
                    className={`flex-1 py-2 rounded-full font-label text-xs font-semibold transition-colors ${
                      role === 'producteur' ? 'bg-primary text-on-primary' : 'text-on-surface-variant'
                    }`}
                  >
                    Espace Producteur / Pro
                  </button>
                  <button
                    type="button"
                    onClick={() => setRole('consommateur')}
                    className={`flex-1 py-2 rounded-full font-label text-xs font-semibold transition-colors ${
                      role === 'consommateur' ? 'bg-primary text-on-primary' : 'text-on-surface-variant'
                    }`}
                  >
                    Consommateur
                  </button>
                </div>

                <div className="flex flex-col gap-1.5">
                  <label htmlFor="auth-email" className="font-label text-xs font-semibold text-on-surface">
                    Adresse e-mail professionnelle ou personnelle
                  </label>
                  <input
                    id="auth-email"
                    type="email"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder="prenom.nom@domaine.fr"
                    className="px-4 py-2.5 rounded-xl bg-surface border border-outline-variant text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none"
                  />
                </div>

                {role === 'producteur' && (
                  <div className="flex flex-col gap-1.5">
                    <label htmlFor="auth-org" className="font-label text-xs font-semibold text-on-surface">
                      Nom de l&apos;exploitation ou coopérative
                    </label>
                    <input
                      id="auth-org"
                      type="text"
                      value={orgName}
                      onChange={(e) => setOrgName(e.target.value)}
                      placeholder="Ex. Vergers de la Drôme"
                      className="px-4 py-2.5 rounded-xl bg-surface border border-outline-variant text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none"
                    />
                  </div>
                )}

                {formError && (
                  <p role="alert" className="text-xs font-medium text-error">
                    {formError}
                  </p>
                )}

                <button
                  type="submit"
                  className="w-full py-3 rounded-full bg-primary text-on-primary font-label text-sm font-semibold hover:bg-forest-green transition-colors"
                >
                  Se connecter
                </button>
              </form>
            </>
          ) : (
            <>
              {session.role === 'producteur' ? (
                <form onSubmit={handleCreateLotSubmit} className="flex flex-col gap-4">
                  <div className="flex items-center justify-between">
                    <h3 className="font-headline text-base font-semibold text-on-surface flex items-center gap-2">
                      <PlusCircle className="w-4 h-4 text-primary" aria-hidden="true" />
                      Déclarer un nouveau lot tracé
                    </h3>
                    <span className="font-mono text-xs text-primary">{session.organization}</span>
                  </div>

                  {lotSuccess && (
                    <div className="rounded-xl bg-surface-container-low border border-primary/30 p-3.5 flex items-center gap-2.5 text-xs text-forest-green font-medium">
                      <CheckCircle2 className="w-4 h-4 text-primary shrink-0" aria-hidden="true" />
                      <span>{lotSuccess}</span>
                    </div>
                  )}

                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div className="flex flex-col gap-1 sm:col-span-2">
                      <label htmlFor="lot-name" className="font-label text-xs font-semibold text-on-surface">
                        Nom du produit
                      </label>
                      <input
                        id="lot-name"
                        type="text"
                        value={lotName}
                        onChange={(e) => setLotName(e.target.value)}
                        placeholder="Ex. Fraises Gariguette Plein Champ"
                        className="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant text-sm text-on-surface focus:border-primary focus:outline-none"
                      />
                    </div>

                    <div className="flex flex-col gap-1">
                      <label htmlFor="lot-category" className="font-label text-xs font-semibold text-on-surface">
                        Catégorie
                      </label>
                      <select
                        id="lot-category"
                        value={lotCategory}
                        onChange={(e) => setLotCategory(e.target.value)}
                        className="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant text-sm text-on-surface focus:border-primary focus:outline-none"
                      >
                        <option>Fruits &amp; Légumes</option>
                        <option>Crèmerie &amp; Laitage</option>
                        <option>Céréales &amp; Boulangerie</option>
                        <option>Épicerie &amp; Huiles</option>
                      </select>
                    </div>

                    <div className="flex flex-col gap-1">
                      <label htmlFor="lot-region" className="font-label text-xs font-semibold text-on-surface">
                        Origine (Département)
                      </label>
                      <input
                        id="lot-region"
                        type="text"
                        value={lotRegion}
                        onChange={(e) => setLotRegion(e.target.value)}
                        className="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant text-sm text-on-surface focus:border-primary focus:outline-none"
                      />
                    </div>

                    <div className="flex flex-col gap-1">
                      <label htmlFor="lot-distance" className="font-label text-xs font-semibold text-on-surface">
                        Distance estimée (km)
                      </label>
                      <input
                        id="lot-distance"
                        type="number"
                        min={1}
                        max={2000}
                        value={lotDistance}
                        onChange={(e) => setLotDistance(e.target.value)}
                        className="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant text-sm text-on-surface tabular-nums focus:border-primary focus:outline-none"
                      />
                    </div>

                    <div className="flex flex-col gap-1">
                      <label htmlFor="lot-carbon" className="font-label text-xs font-semibold text-on-surface">
                        Empreinte carbone (kg CO₂e / kg)
                      </label>
                      <input
                        id="lot-carbon"
                        type="text"
                        value={lotCarbon}
                        onChange={(e) => setLotCarbon(e.target.value)}
                        className="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant text-sm text-on-surface tabular-nums focus:border-primary focus:outline-none"
                      />
                    </div>

                    <div className="flex flex-col gap-1 sm:col-span-2">
                      <label htmlFor="lot-agrement" className="font-label text-xs font-semibold text-on-surface">
                        Numéro d&apos;agrément officiel
                      </label>
                      <input
                        id="lot-agrement"
                        type="text"
                        value={lotAgrement}
                        onChange={(e) => setLotAgrement(e.target.value)}
                        className="px-3.5 py-2.5 rounded-xl bg-surface border border-outline-variant font-mono text-sm text-on-surface focus:border-primary focus:outline-none"
                      />
                    </div>
                  </div>

                  <div className="flex flex-col gap-1.5">
                    <span className="font-label text-xs font-semibold text-on-surface">
                      Certifications auditées
                    </span>
                    <div className="flex flex-wrap gap-2">
                      {(['Bio', 'Local', 'Équitable'] as CertificationType[]).map((cert) => {
                        const active = lotCerts.includes(cert);
                        return (
                          <button
                            key={cert}
                            type="button"
                            onClick={() => toggleCert(cert)}
                            className={`px-3.5 py-1.5 rounded-full font-label text-xs font-semibold border transition-colors ${
                              active
                                ? 'bg-primary text-on-primary border-primary'
                                : 'bg-surface-container-low text-on-surface-variant border-outline-variant'
                            }`}
                          >
                            {cert}
                          </button>
                        );
                      })}
                    </div>
                  </div>

                  {formError && (
                    <p role="alert" className="text-xs font-medium text-error">
                      {formError}
                    </p>
                  )}

                  <button
                    type="submit"
                    className="w-full py-3 rounded-full bg-primary text-on-primary font-label text-sm font-semibold hover:bg-forest-green transition-colors"
                  >
                    Publier le passeport TraceVerte
                  </button>
                </form>
              ) : (
                <div className="rounded-xl bg-surface-container-low p-5 border border-outline-variant flex flex-col gap-3">
                  <div className="flex items-center gap-2 text-primary font-label text-sm font-semibold">
                    <ShieldCheck className="w-5 h-5" aria-hidden="true" />
                    Compte Consommateur actif
                  </div>
                  <p className="font-body text-sm text-on-surface-variant leading-relaxed">
                    Vous bénéficiez d&apos;un accès gratuit et illimité à tous les passeports produits, bilans carbone Agribalyse et certificats d&apos;audit sur TraceVerte.
                  </p>
                  <button
                    type="button"
                    onClick={() => handleQuickDemo('producteur')}
                    className="self-start px-4 py-2 rounded-full bg-primary-container text-on-primary-container font-label text-xs font-semibold hover:bg-mint transition-colors"
                  >
                    Basculer vers l&apos;espace Producteur démo
                  </button>
                </div>
              )}

              <div className="pt-3 border-t border-surface-container flex items-center justify-between">
                <span className="font-body text-xs text-on-surface-variant">{session.email}</span>
                <button
                  type="button"
                  onClick={onLogout}
                  className="inline-flex items-center gap-1.5 font-label text-xs font-semibold text-error hover:underline"
                >
                  <LogOut className="w-3.5 h-3.5" aria-hidden="true" />
                  Se déconnecter
                </button>
              </div>
            </>
          )}
        </div>
      </div>
    </div>
  );
}
