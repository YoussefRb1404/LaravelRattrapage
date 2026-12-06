<?php

namespace Tests\Feature;

use App\Enums\LabelProduit;
use App\Enums\TypeEtape;
use App\Jobs\AnalyserGreenwashingJob;
use App\Models\EtapeTracabilite;
use App\Models\Produit;
use App\Models\User;
use App\Services\IaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdvancedFeaturesAndAiTest extends TestCase
{
    use RefreshDatabase;

    public function test_observer_recalculates_eco_score_when_etapes_change(): void
    {
        $producer = User::factory()->producteur(true)->create();
        $produit = Produit::factory()->for($producer, 'user')->create([
            'label' => LabelProduit::Bio,
        ]);

        $etape = EtapeTracabilite::factory()->for($produit, 'produit')->create([
            'ordre' => 1,
            'type' => TypeEtape::Ferme,
            'distance_km' => 10,
            'co2_kg' => 0.4,
        ]);

        $produit->refresh();
        $this->assertNotNull($produit->eco_score);
        $this->assertSame('A', $produit->eco_grade);

        $etape->delete();
        $this->assertNotNull($produit->fresh()->eco_score);
    }

    public function test_qr_code_and_pdf_endpoints_and_permissions(): void
    {
        $owner = User::factory()->producteur(true)->create();
        $other = User::factory()->producteur(true)->create();
        $produit = Produit::factory()->for($owner, 'user')->create(['statut' => 'publie']);

        $this->actingAs($owner)
            ->get(route('produits.qrcode', $produit))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml');

        $this->actingAs($other)
            ->get(route('produits.qrcode', $produit))
            ->assertForbidden();

        $this->get(route('produits.pdf', $produit))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_greenwashing_job_detects_local_with_high_distance_without_ai(): void
    {
        $producer = User::factory()->producteur(true)->create();
        $produit = Produit::factory()->for($producer, 'user')->create([
            'label' => LabelProduit::Local,
        ]);
        EtapeTracabilite::factory()->for($produit, 'produit')->create([
            'distance_km' => 800,
            'co2_kg' => 2.5,
        ]);

        (new AnalyserGreenwashingJob($produit))->handle(app(IaService::class));

        $this->assertDatabaseHas('analyses_greenwashing', [
            'produit_id' => $produit->id,
            'niveau' => 'eleve',
        ]);
    }

    public function test_chatbot_responds_validates_length_and_throttles(): void
    {
        Config::set('ia.api_key', 'test-key');
        Config::set('ia.model', 'gemini-test');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Voici les informations sur nos produits.']]]],
                ],
            ], 200),
        ]);

        $this->postJson(route('chat.send'), ['message' => str_repeat('a', 501)])
            ->assertUnprocessable();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson(route('chat.send'), ['message' => 'Origine des tomates ?'])
                ->assertOk()
                ->assertJsonPath('reply', 'Voici les informations sur nos produits.');
        }

        $this->postJson(route('chat.send'), ['message' => '6eme requete'])
            ->assertStatus(429);
    }
}
