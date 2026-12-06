import { useEffect, useRef, useState } from 'react';
import { Camera, QrCode, Search, ShieldCheck, X } from 'lucide-react';
import { ProductPassport } from '../types/traceability';

interface ScannerModalProps {
  isOpen: boolean;
  onClose: () => void;
  products: ProductPassport[];
  onSelectProduct: (product: ProductPassport) => void;
}

export function ScannerModal({ isOpen, onClose, products, onSelectProduct }: ScannerModalProps) {
  const [manualCode, setManualCode] = useState('');
  const [errorMsg, setErrorMsg] = useState<string | null>(null);
  const [cameraActive, setCameraActive] = useState(false);
  const [cameraError, setCameraError] = useState<string | null>(null);
  const [scanningId, setScanningId] = useState<string | null>(null);
  const videoRef = useRef<HTMLVideoElement | null>(null);
  const streamRef = useRef<MediaStream | null>(null);

  useEffect(() => {
    if (!isOpen) {
      stopCamera();
      setErrorMsg(null);
      setCameraError(null);
      setScanningId(null);
    }
  }, [isOpen]);

  useEffect(() => {
    return () => {
      stopCamera();
    };
  }, []);

  function stopCamera() {
    if (streamRef.current) {
      streamRef.current.getTracks().forEach((track) => track.stop());
      streamRef.current = null;
    }
    setCameraActive(false);
  }

  async function handleStartCamera() {
    setCameraError(null);
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
      setCameraError("Votre navigateur ne permet pas l'accès caméra ici. Utilisez la sélection rapide ou saisissez un code lot ci-dessous.");
      return;
    }
    try {
      const stream = await navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'environment' },
      });
      streamRef.current = stream;
      setCameraActive(true);
      requestAnimationFrame(() => {
        if (videoRef.current) {
          videoRef.current.srcObject = stream;
        }
      });
    } catch {
      setCameraError("Accès caméra refusé ou indisponible. Vous pouvez simuler un scan ou saisir un code ci-dessous.");
      setCameraActive(false);
    }
  }

  function handleQuickScan(product: ProductPassport) {
    setErrorMsg(null);
    setScanningId(product.id);
    window.setTimeout(() => {
      stopCamera();
      setScanningId(null);
      onSelectProduct(product);
      onClose();
    }, 350);
  }

  function handleManualSubmit(e: React.FormEvent) {
    e.preventDefault();
    const trimmed = manualCode.trim().toLowerCase();
    if (!trimmed) {
      setErrorMsg('Veuillez saisir un code TraceVerte (ex. TV-2026-042) ou un nom de produit.');
      return;
    }
    const found = products.find(
      (p) =>
        p.code.toLowerCase() === trimmed ||
        p.name.toLowerCase().includes(trimmed) ||
        p.agrement.toLowerCase() === trimmed
    );
    if (!found) {
      setErrorMsg(`Aucun lot trouvé pour « ${manualCode.trim()} ». Essayez TV-2026-042 ou TV-2026-108.`);
      return;
    }
    setErrorMsg(null);
    stopCamera();
    onSelectProduct(found);
    onClose();
  }

  if (!isOpen) return null;

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-forest-green/45 backdrop-blur-xs p-4"
      role="dialog"
      aria-modal="true"
      aria-labelledby="scanner-modal-title"
    >
      <div className="bg-surface rounded-2xl border border-outline-variant shadow-[0_24px_64px_rgba(27,67,50,0.22)] w-full max-w-xl overflow-hidden flex flex-col max-h-[90vh]">
        <div className="px-6 py-5 border-b border-surface-container flex items-center justify-between gap-4">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
              <QrCode className="w-5 h-5" aria-hidden="true" />
            </div>
            <div>
              <h2 id="scanner-modal-title" className="font-headline text-lg font-semibold text-on-surface">
                Scanner un produit TraceVerte
              </h2>
              <p className="font-body text-xs text-on-surface-variant">
                Pointez un QR code ou testez un lot vérifié instantanément
              </p>
            </div>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Fermer le scanner"
            className="w-10 h-10 rounded-full flex items-center justify-center text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface transition-colors"
          >
            <X className="w-5 h-5" aria-hidden="true" />
          </button>
        </div>

        <div className="p-6 overflow-y-auto flex flex-col gap-6">
          {/* Viewfinder */}
          <div className="relative rounded-xl bg-forest-green text-pure-white overflow-hidden h-56 flex flex-col items-center justify-center border border-primary">
            {cameraActive ? (
              <>
                <video
                  ref={videoRef}
                  autoPlay
                  playsInline
                  muted
                  className="absolute inset-0 w-full h-full object-cover"
                />
                <div className="relative z-10 w-44 h-44 border-2 border-mint rounded-xl overflow-hidden shadow-inner">
                  <div className="w-full h-0.5 bg-fresh-green scan-sweep" />
                </div>
                <button
                  type="button"
                  onClick={stopCamera}
                  className="relative z-10 mt-3 px-4 py-1.5 rounded-full bg-surface/90 text-forest-green font-label text-xs font-semibold hover:bg-surface transition-colors"
                >
                  Arrêter la caméra
                </button>
              </>
            ) : (
              <div className="flex flex-col items-center text-center px-6 gap-3">
                <div className="w-14 h-14 rounded-2xl bg-primary/40 border border-mint/40 flex items-center justify-center">
                  <Camera className="w-7 h-7 text-mint" aria-hidden="true" />
                </div>
                <p className="font-body text-sm text-mint max-w-sm">
                  Activez votre caméra pour lire un QR code en rayon, ou sélectionnez un lot ci-dessous pour inspecter son passeport.
                </p>
                <button
                  type="button"
                  onClick={handleStartCamera}
                  className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-fresh-green text-forest-green font-label text-sm font-semibold hover:bg-mint transition-colors whitespace-nowrap shrink-0"
                >
                  <Camera className="w-4 h-4" aria-hidden="true" />
                  Activer la caméra
                </button>
              </div>
            )}
          </div>

          {cameraError && (
            <p className="rounded-lg bg-surface-container-low border border-outline-variant px-4 py-3 text-xs text-on-surface-variant">
              {cameraError}
            </p>
          )}

          {/* Manual Lot Input */}
          <form onSubmit={handleManualSubmit} className="flex flex-col gap-2">
            <label htmlFor="manual-lot-code" className="font-label text-xs font-semibold text-on-surface">
              Saisir un code lot ou nom de produit
            </label>
            <div className="flex items-center gap-2">
              <div className="relative flex-1">
                <Search className="w-4 h-4 text-primary absolute left-3.5 top-1/2 -translate-y-1/2" aria-hidden="true" />
                <input
                  id="manual-lot-code"
                  type="text"
                  value={manualCode}
                  onChange={(e) => setManualCode(e.target.value)}
                  placeholder="Ex. TV-2026-042, Lait Cru..."
                  className="w-full pl-10 pr-4 py-2.5 rounded-full bg-surface-container-low border border-outline-variant text-sm text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container focus:outline-none"
                />
              </div>
              <button
                type="submit"
                className="px-5 py-2.5 rounded-full bg-primary text-on-primary font-label text-sm font-semibold hover:bg-forest-green transition-colors whitespace-nowrap shrink-0"
              >
                Vérifier
              </button>
            </div>
            {errorMsg && (
              <p role="alert" className="text-xs text-error font-medium mt-1">
                {errorMsg}
              </p>
            )}
          </form>

          {/* Quick Sample Scans */}
          <div className="flex flex-col gap-3">
            <div className="flex items-center justify-between">
              <h3 className="font-label text-xs font-semibold text-on-surface-variant">
                Scans de démonstration instantanés
              </h3>
              <span className="font-mono text-xs text-primary">{products.length} lots disponibles</span>
            </div>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
              {products.slice(0, 4).map((product) => (
                <button
                  key={product.id}
                  type="button"
                  onClick={() => handleQuickScan(product)}
                  className="text-left p-3.5 rounded-xl bg-surface-container-low hover:bg-surface-container border border-outline-variant transition-colors flex items-center justify-between gap-3"
                >
                  <div className="min-w-0">
                    <p className="font-label text-sm font-semibold text-on-surface truncate">
                      {product.name}
                    </p>
                    <p className="font-mono text-xs text-primary mt-0.5">{product.code}</p>
                  </div>
                  <span className="inline-flex items-center gap-1 font-label text-xs font-semibold text-forest-green shrink-0">
                    <ShieldCheck className="w-4 h-4 text-primary" aria-hidden="true" />
                    {scanningId === product.id ? 'Lecture...' : 'Scanner'}
                  </span>
                </button>
              ))}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
