<?php

namespace Tests\Unit;

use App\Services\EcoScoreService;
use Tests\TestCase;

class EcoScoreServiceTest extends TestCase
{
    public function test_produit_bio_circuit_court_obtient_grade_a(): void
    {
        $service = new EcoScoreService();

        $resultat = $service->calculerDepuisDonnees(
            co2Total: 0.5,
            distanceTotale: 30.0,
            label: 'bio',
            nbEtapes: 2
        );

        $this->assertSame('A', $resultat['grade']);
        $this->assertGreaterThanOrEqual(80, $resultat['score']);
    }

    public function test_produit_equitable_distance_moyenne_obtient_grade_b(): void
    {
        $service = new EcoScoreService();

        $resultat = $service->calculerDepuisDonnees(
            co2Total: 3.5,
            distanceTotale: 300.0,
            label: 'equitable',
            nbEtapes: 4
        );

        $this->assertSame('B', $resultat['grade']);
        $this->assertGreaterThanOrEqual(65, $resultat['score']);
        $this->assertLessThan(80, $resultat['score']);
    }

    public function test_produit_moyen_sans_label_obtient_grade_c(): void
    {
        $service = new EcoScoreService();

        $resultat = $service->calculerDepuisDonnees(
            co2Total: 4.5,
            distanceTotale: 400.0,
            label: 'aucun',
            nbEtapes: 4
        );

        $this->assertSame('C', $resultat['grade']);
    }

    public function test_produit_tres_polluant_obtient_grade_e_borne_a_zero(): void
    {
        $service = new EcoScoreService();

        $resultat = $service->calculerDepuisDonnees(
            co2Total: 50.0,
            distanceTotale: 5000.0,
            label: 'aucun',
            nbEtapes: 12
        );

        $this->assertSame('E', $resultat['grade']);
        $this->assertSame(0, $resultat['score']);
    }
}
