<?php

namespace Tests\Feature;

use App\Enums\LabelProduit;
use App\Enums\TypeEtape;
use App\Models\EtapeTracabilite;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ValidationControlesTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('invalidProduitProvider')]
    public function test_store_produit_rejects_invalid_inputs(array $override, string $expectedErrorField): void
    {
        Storage::fake('public');
        $producer = User::factory()->producteur(true)->create();

        $payload = array_merge([
            'nom' => 'Huile d’olive bio',
            'description' => 'Une description détaillée de plus de vingt caractères pour le produit.',
            'categorie' => 'huiles',
            'origine' => 'Sfax',
            'prix' => '24.50',
            'label' => LabelProduit::Bio->value,
            'statut' => 'brouillon',
            'image' => UploadedFile::fake()->image('produit.jpg', 600, 600),
        ], $override);

        $this->actingAs($producer)
            ->post(route('produits.store'), $payload)
            ->assertSessionHasErrors($expectedErrorField);
    }

    public static function invalidProduitProvider(): array
    {
        return [
            'nom vide' => [['nom' => ''], 'nom'],
            'nom trop court' => [['nom' => 'Ab'], 'nom'],
            'nom trop long' => [['nom' => str_repeat('a', 101)], 'nom'],
            'nom caractères interdits' => [['nom' => 'Produit <script>'], 'nom'],
            'description trop courte' => [['description' => 'Trop court'], 'description'],
            'description trop longue' => [['description' => str_repeat('a', 2001)], 'description'],
            'categorie hors liste' => [['categorie' => 'boissons_invalides'], 'categorie'],
            'origine trop courte' => [['origine' => 'A'], 'origine'],
            'prix négatif' => [['prix' => '-5.00'], 'prix'],
            'prix nul' => [['prix' => '0'], 'prix'],
            'prix 3 décimales' => [['prix' => '12.345'], 'prix'],
            'label hors liste' => [['label' => 'super_bio'], 'label'],
            'statut hors liste' => [['statut' => 'archive'], 'statut'],
            'passage en publie sans étape' => [['statut' => 'publie'], 'statut'],
            'image manquante à la création' => [['image' => null], 'image'],
            'image mauvais format' => [['image' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf')], 'image'],
            'image trop lourde' => [['image' => UploadedFile::fake()->image('big.jpg', 600, 600)->size(3000)], 'image'],
            'image dimensions trop petites' => [['image' => UploadedFile::fake()->image('small.jpg', 100, 100)], 'image'],
        ];
    }

    public function test_store_produit_accepts_valid_input_with_comma_price(): void
    {
        Storage::fake('public');
        $producer = User::factory()->producteur(true)->create();

        $this->actingAs($producer)
            ->post(route('produits.store'), [
                'nom' => 'Miel de thym',
                'description' => 'Miel récolté artisanalement dans les montagnes tunisiennes.',
                'categorie' => 'miel',
                'origine' => 'Zaghouan',
                'prix' => '32,50',
                'label' => LabelProduit::Bio->value,
                'statut' => 'brouillon',
                'image' => UploadedFile::fake()->image('miel.jpg', 500, 500),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('produits', [
            'nom' => 'Miel de thym',
            'prix' => 32.50,
            'user_id' => $producer->id,
        ]);
    }

    #[DataProvider('invalidEtapeProvider')]
    public function test_store_etape_rejects_invalid_inputs(array $override, string $expectedErrorField): void
    {
        $producer = User::factory()->producteur(true)->create();
        $produit = Produit::factory()->for($producer, 'user')->create();

        $payload = array_merge([
            'produit_id' => $produit->id,
            'ordre' => 1,
            'type' => TypeEtape::Ferme->value,
            'lieu' => 'Domaine de Sfax',
            'date_etape' => now()->subDay()->toDateString(),
            'acteur' => 'Ferme du Sud',
            'description' => 'Récolte manuelle.',
            'distance_km' => '0',
            'co2_kg' => '0.80',
        ], $override);

        $this->actingAs($producer)
            ->post(route('produits.etapes.store', $produit), $payload)
            ->assertSessionHasErrors($expectedErrorField);
    }

    public static function invalidEtapeProvider(): array
    {
        return [
            'lieu vide' => [['lieu' => ''], 'lieu'],
            'lieu trop court' => [['lieu' => 'A'], 'lieu'],
            'acteur trop court' => [['acteur' => 'A'], 'acteur'],
            'type hors liste' => [['type' => 'inconnu'], 'type'],
            'date future' => [['date_etape' => now()->addDays(2)->toDateString()], 'date_etape'],
            'date avant 2000' => [['date_etape' => '1999-12-31'], 'date_etape'],
            'ordre nul' => [['ordre' => 0], 'ordre'],
            'ordre > 50' => [['ordre' => 51], 'ordre'],
            'distance négative' => [['distance_km' => -1], 'distance_km'],
            'co2 négatif' => [['co2_kg' => -0.5], 'co2_kg'],
            'produit inexistant' => [['produit_id' => 999999], 'produit_id'],
        ];
    }

    public function test_etape_chronologie_and_ordre_uniqueness_and_ownership(): void
    {
        $producerA = User::factory()->producteur(true)->create();
        $producerB = User::factory()->producteur(true)->create();

        $produitA = Produit::factory()->for($producerA, 'user')->create();
        $produitB = Produit::factory()->for($producerB, 'user')->create();

        EtapeTracabilite::factory()->for($produitA, 'produit')->create([
            'ordre' => 1,
            'type' => TypeEtape::Ferme,
            'date_etape' => '2026-10-10',
        ]);

        // Ordre en doublon
        $this->actingAs($producerA)
            ->post(route('produits.etapes.store', $produitA), [
                'produit_id' => $produitA->id,
                'ordre' => 1,
                'type' => TypeEtape::Transformation->value,
                'lieu' => 'Sfax',
                'date_etape' => '2026-10-12',
                'acteur' => 'Atelier',
                'distance_km' => '10',
                'co2_kg' => '1.20',
            ])
            ->assertSessionHasErrors('ordre');

        // Date antérieure à l'étape précédente
        $this->actingAs($producerA)
            ->post(route('produits.etapes.store', $produitA), [
                'produit_id' => $produitA->id,
                'ordre' => 2,
                'type' => TypeEtape::Transformation->value,
                'lieu' => 'Sfax',
                'date_etape' => '2026-10-05',
                'acteur' => 'Atelier',
                'distance_km' => '10',
                'co2_kg' => '1.20',
            ])
            ->assertSessionHasErrors('date_etape');

        // Produit appartenant à un autre producteur
        $this->actingAs($producerA)
            ->post(route('etapes.store'), [
                'produit_id' => $produitB->id,
                'ordre' => 1,
                'type' => TypeEtape::Ferme->value,
                'lieu' => 'Tunis',
                'date_etape' => '2026-10-12',
                'acteur' => 'Ferme',
                'distance_km' => '0',
                'co2_kg' => '0.50',
            ])
            ->assertSessionHasErrors('produit_id');
    }
}
