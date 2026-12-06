<?php

namespace App\Observers;

use App\Models\EtapeTracabilite;
use App\Services\EcoScoreService;

class EtapeTracabiliteObserver
{
    public function __construct(
        private readonly EcoScoreService $ecoScoreService,
    ) {}

    /**
     * Recalcule le score écologique du produit après création d'une étape.
     */
    public function created(EtapeTracabilite $etape): void
    {
        $this->recalculer($etape);
    }

    /**
     * Recalcule le score écologique du produit après mise à jour d'une étape.
     */
    public function updated(EtapeTracabilite $etape): void
    {
        $this->recalculer($etape);
    }

    /**
     * Recalcule le score écologique du produit après suppression d'une étape.
     */
    public function deleted(EtapeTracabilite $etape): void
    {
        $this->recalculer($etape);
    }

    private function recalculer(EtapeTracabilite $etape): void
    {
        if ($etape->produit) {
            $this->ecoScoreService->mettreAJourProduit($etape->produit);
        }
    }
}
