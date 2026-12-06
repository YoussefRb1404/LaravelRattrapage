<?php

namespace App\Services;

use App\Models\AnalyseGreenwashing;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StatistiquesService
{
    /**
     * Retourne les statistiques agrégées (mises en cache 10 minutes) pour un producteur ou pour l'admin.
     *
     * @return array<string, mixed>
     */
    public function obtenirPour(?User $producer = null): array
    {
        $cacheKey = $producer ? 'stats:producer:'.$producer->id : 'stats:admin:global';

        return Cache::remember($cacheKey, 600, function () use ($producer): array {
            $baseQuery = Produit::query()
                ->when($producer !== null, fn ($q) => $q->where('produits.user_id', $producer->id));

            // 1. CO₂ moyen par catégorie (via somme des étapes par produit)
            $co2ParCategorie = (clone $baseQuery)
                ->leftJoin('etapes_tracabilite', 'etapes_tracabilite.produit_id', '=', 'produits.id')
                ->select('produits.categorie', DB::raw('COALESCE(AVG(etapes_tracabilite.co2_kg), 0) as co2_moyen'))
                ->groupBy('produits.categorie')
                ->orderBy('produits.categorie')
                ->pluck('co2_moyen', 'produits.categorie')
                ->map(fn ($v): float => round((float) $v, 2))
                ->all();

            // 2. Produits par label
            $parLabel = (clone $baseQuery)
                ->select('produits.label', DB::raw('COUNT(*) as total'))
                ->groupBy('produits.label')
                ->pluck('total', 'produits.label')
                ->map(fn ($v): int => (int) $v)
                ->all();

            // 3. Répartition Éco-Score A à E
            $repartitionGrades = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0];
            $gradesDb = (clone $baseQuery)
                ->whereNotNull('eco_grade')
                ->select('eco_grade', DB::raw('COUNT(*) as total'))
                ->groupBy('eco_grade')
                ->pluck('total', 'eco_grade')
                ->all();
            foreach ($gradesDb as $grade => $total) {
                $key = strtoupper((string) $grade);
                if (array_key_exists($key, $repartitionGrades)) {
                    $repartitionGrades[$key] = (int) $total;
                }
            }

            // 4. Produits créés par mois (6 derniers mois)
            $parMois = (clone $baseQuery)
                ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as mois"), DB::raw('COUNT(*) as total'))
                ->groupBy('mois')
                ->orderBy('mois')
                ->take(6)
                ->pluck('total', 'mois')
                ->map(fn ($v): int => (int) $v)
                ->all();

            // 5. Analyses greenwashing par niveau (global admin)
            $greenwashingParNiveau = ['faible' => 0, 'moyen' => 0, 'eleve' => 0];
            if ($producer === null) {
                $gwDb = AnalyseGreenwashing::query()
                    ->select('niveau', DB::raw('COUNT(*) as total'))
                    ->groupBy('niveau')
                    ->pluck('total', 'niveau')
                    ->all();
                foreach ($gwDb as $niveau => $total) {
                    if (array_key_exists($niveau, $greenwashingParNiveau)) {
                        $greenwashingParNiveau[$niveau] = (int) $total;
                    }
                }
            }

            return [
                'co2ParCategorie' => $co2ParCategorie,
                'parLabel' => $parLabel,
                'repartitionGrades' => $repartitionGrades,
                'parMois' => $parMois,
                'greenwashingParNiveau' => $greenwashingParNiveau,
            ];
        });
    }
}
