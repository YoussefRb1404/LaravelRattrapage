<?php

namespace App\Services;

use App\Enums\LabelProduit;
use App\Models\Produit;

class EcoScoreService
{
    /**
     * Calcule le score écologique (0-100) et la note (A à E) d'un produit.
     *
     * @return array{score: int, grade: string}
     */
    public function calculer(Produit $produit): array
    {
        $produit->loadMissing('etapes');

        $co2Total = (float) $produit->etapes->sum('co2_kg');
        $distanceTotale = (float) $produit->etapes->sum('distance_km');
        $nbEtapes = $produit->etapes->count();
        $labelValue = $produit->label instanceof LabelProduit
            ? $produit->label->value
            : (string) $produit->label;

        return $this->calculerDepuisDonnees($co2Total, $distanceTotale, $labelValue, $nbEtapes);
    }

    /**
     * Calcule le score et la lettre à partir des métriques brutes.
     *
     * @return array{score: int, grade: string}
     */
    public function calculerDepuisDonnees(
        float $co2Total,
        float $distanceTotale,
        ?string $label,
        int $nbEtapes
    ): array {
        $score = (float) config('ecoscore.score_base', 100);

        // Pénalité carbone
        $co2Penalite = min(
            (float) config('ecoscore.co2_penalite_max', 60.0),
            max(0.0, $co2Total) * (float) config('ecoscore.co2_penalite_par_kg', 8.0)
        );
        $score -= $co2Penalite;

        // Pénalité distance
        $distancePenalite = min(
            (float) config('ecoscore.distance_penalite_max', 30.0),
            (max(0.0, $distanceTotale) / 100.0) * (float) config('ecoscore.distance_penalite_par_100km', 3.0)
        );
        $score -= $distancePenalite;

        // Bonus label
        $bonusLabels = config('ecoscore.bonus_labels', []);
        $score += (float) ($bonusLabels[$label ?? 'aucun'] ?? 0);

        // Bonus / pénalité selon le nombre d'étapes
        if ($nbEtapes > 0 && $nbEtapes <= (int) config('ecoscore.etapes_circuit_court_max', 3)) {
            $score += (float) config('ecoscore.etapes_circuit_court_bonus', 5);
        } elseif ($nbEtapes > (int) config('ecoscore.etapes_longues_seuil', 5)) {
            $excedent = $nbEtapes - (int) config('ecoscore.etapes_longues_seuil', 5);
            $score -= $excedent * (float) config('ecoscore.etapes_longues_penalite_par_etape', 2);
        }

        $scoreFinal = (int) max(0, min(100, round($score)));

        return [
            'score' => $scoreFinal,
            'grade' => $this->convertirEnLettre($scoreFinal),
        ];
    }

    /**
     * Convertit un score numérique (0-100) en lettre A à E selon config/ecoscore.php.
     */
    public function convertirEnLettre(int $score): string
    {
        $seuils = config('ecoscore.seuils_grades', [
            'A' => 80,
            'B' => 65,
            'C' => 50,
            'D' => 35,
            'E' => 0,
        ]);

        foreach ($seuils as $lettre => $seuil) {
            if ($score >= $seuil) {
                return $lettre;
            }
        }

        return 'E';
    }

    /**
     * Recalcule et enregistre eco_score et eco_grade sur le produit.
     */
    public function mettreAJourProduit(Produit $produit): void
    {
        $resultat = $this->calculer($produit);

        $produit->forceFill([
            'eco_score' => $resultat['score'],
            'eco_grade' => $resultat['grade'],
        ])->saveQuietly();
    }
}
