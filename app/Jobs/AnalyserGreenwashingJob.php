<?php

namespace App\Jobs;

use App\Enums\LabelProduit;
use App\Exceptions\IaIndisponibleException;
use App\Models\AnalyseGreenwashing;
use App\Models\Produit;
use App\Services\IaService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class AnalyserGreenwashingJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Produit $produit,
    ) {}

    /**
     * Exécute le pré-contrôle PHP puis l'analyse IA Gemini si nécessaire.
     */
    public function handle(IaService $iaService): void
    {
        $this->produit->loadMissing('etapes');

        $preControle = $this->preControlePhp($this->produit);

        // Économise le quota IA si les règles PHP détectent déjà un risque élevé évident.
        if ($preControle['score_risque'] >= 70) {
            $this->enregistrerAnalyse($preControle);

            return;
        }

        $systeme = <<<'PROMPT'
Tu es un auditeur indépendant anti-greenwashing pour TraceVerte.
Analyse uniquement les données publiques du produit et ses étapes.
Réponds STRICTEMENT en JSON valide selon ce schéma :
{"score_risque":int,"niveau":"faible|moyen|eleve","alertes":[{"type":"...","message":"..."}],"resume":"..."}
PROMPT;

        $etapesData = $this->produit->etapes->map(fn ($e): array => [
            'ordre' => $e->ordre,
            'type' => $e->type->value,
            'lieu' => $e->lieu,
            'date' => $e->date_etape?->format('Y-m-d'),
            'distance_km' => (float) $e->distance_km,
            'co2_kg' => (float) $e->co2_kg,
        ])->values()->all();

        $prompt = json_encode([
            'nom' => $this->produit->nom,
            'description' => $this->produit->description,
            'categorie' => $this->produit->categorie,
            'origine' => $this->produit->origine,
            'label' => $this->produit->label?->value ?? 'aucun',
            'etapes' => $etapesData,
            'pre_alertes_php' => $preControle['alertes'],
        ], JSON_UNESCAPED_UNICODE);

        try {
            $iaResultat = $iaService->genererJson($systeme, (string) $prompt);

            $score = max(0, min(100, (int) ($iaResultat['score_risque'] ?? $preControle['score_risque'])));
            $niveau = in_array($iaResultat['niveau'] ?? '', ['faible', 'moyen', 'eleve'], true)
                ? $iaResultat['niveau']
                : $this->niveauDepuisScore($score);

            $alertes = is_array($iaResultat['alertes'] ?? null)
                ? array_merge($preControle['alertes'], $iaResultat['alertes'])
                : $preControle['alertes'];

            $this->enregistrerAnalyse([
                'score_risque' => $score,
                'niveau' => $niveau,
                'alertes' => $alertes,
                'resume' => (string) ($iaResultat['resume'] ?? $preControle['resume']),
            ]);
        } catch (IaIndisponibleException) {
            // Mode dégradé : on conserve le résultat du pré-contrôle PHP.
            $this->enregistrerAnalyse($preControle);
        }
    }

    /**
     * Pré-contrôle déterministe par règles PHP (sans appel IA).
     *
     * @return array{score_risque: int, niveau: string, alertes: array<int, array{type: string, message: string}>, resume: string}
     */
    public function preControlePhp(Produit $produit): array
    {
        $alertes = [];
        $score = 0;

        $label = $produit->label instanceof LabelProduit ? $produit->label->value : (string) $produit->label;
        $distanceTotale = (float) $produit->etapes->sum('distance_km');
        $co2Total = (float) $produit->etapes->sum('co2_kg');
        $description = mb_strtolower((string) $produit->description);

        if ($label === 'local' && $distanceTotale > 500) {
            $score += 75;
            $alertes[] = [
                'type' => 'distance_locale_incoherente',
                'message' => 'Le produit revendique le label « Local » mais parcourt '.$distanceTotale.' km (> 500 km).',
            ];
        }

        if (str_contains($description, 'bio') && $label !== 'bio') {
            $score += 45;
            $alertes[] = [
                'type' => 'mention_bio_sans_label',
                'message' => 'La description mentionne « bio » alors que le label officiel sélectionné est « '.$label.' ».',
            ];
        }

        if ($produit->etapes->isEmpty()) {
            $score += 40;
            $alertes[] = [
                'type' => 'etapes_manquantes',
                'message' => 'Aucune étape de traçabilité enregistrée.',
            ];
        } elseif ($distanceTotale > 0 && $co2Total <= 0) {
            $score += 35;
            $alertes[] = [
                'type' => 'co2_incoherent',
                'message' => 'Distance positive ('.$distanceTotale.' km) avec un bilan CO₂ nul.',
            ];
        }

        $score = min(100, $score);

        return [
            'score_risque' => $score,
            'niveau' => $this->niveauDepuisScore($score),
            'alertes' => $alertes,
            'resume' => empty($alertes)
                ? 'Aucune incohérence majeure détectée lors du contrôle automatique.'
                : count($alertes).' alerte(s) détectée(s) lors du contrôle.',
        ];
    }

    private function niveauDepuisScore(int $score): string
    {
        return match (true) {
            $score >= 70 => 'eleve',
            $score >= 35 => 'moyen',
            default => 'faible',
        };
    }

    /**
     * @param  array{score_risque: int, niveau: string, alertes: array<int, array<string, mixed>>, resume: string}  $data
     */
    private function enregistrerAnalyse(array $data): void
    {
        AnalyseGreenwashing::query()->create([
            'produit_id' => $this->produit->id,
            'score_risque' => $data['score_risque'],
            'niveau' => $data['niveau'],
            'alertes' => $data['alertes'],
            'resume' => $data['resume'],
            'analyse_le' => now(),
        ]);
    }
}
