<?php

namespace Tests\Feature;

use App\Enums\LabelProduit;
use App\Enums\TypeEtape;
use App\Models\EtapeTracabilite;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProduitEtapeCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_producer_can_crud_produit_and_etapes(): void
    {
        $producer = User::factory()->producteur(true)->create();

        // Création d'un produit
        $this->actingAs($producer)
            ->post(route('produits.store'), [
                'nom' => 'Huile d’olive bio',
                'description' => 'Huile vierge extra pressée à froid.',
                'categorie' => 'Huiles',
                'origine' => 'Sfax',
                'prix' => '24.50',
                'label' => LabelProduit::Bio->value,
                'statut' => 'publie',
            ])
            ->assertRedirect();

        $produit = Produit::where('nom', 'Huile d’olive bio')->firstOrFail();

        // Mise à jour du produit
        $this->actingAs($producer)
            ->put(route('produits.update', $produit), [
                'nom' => 'Huile d’olive bio AOP',
                'description' => 'Huile vierge extra pressée à froid.',
                'categorie' => 'Huiles',
                'origine' => 'Sfax',
                'prix' => '26.00',
                'label' => LabelProduit::Bio->value,
                'statut' => 'publie',
            ])
            ->assertRedirect(route('produits.show', $produit->fresh()));

        $produit->refresh();
        $this->assertSame('Huile d’olive bio AOP', $produit->nom);

        // Création d'une étape sur ce produit
        $this->actingAs($producer)
            ->post(route('produits.etapes.store', $produit), [
                'produit_id' => $produit->id,
                'ordre' => 1,
                'type' => TypeEtape::Ferme->value,
                'lieu' => 'Domaine de Sfax',
                'date_etape' => '2026-10-01',
                'acteur' => 'Oliveraie du Sud',
                'description' => 'Récolte manuelle.',
                'distance_km' => '12.50',
                'co2_kg' => '0.85',
            ])
            ->assertRedirect(route('produits.etapes.index', $produit));

        $etape = EtapeTracabilite::where('produit_id', $produit->id)->firstOrFail();

        // Mise à jour de l'étape
        $this->actingAs($producer)
            ->put(route('etapes.update', $etape), [
                'produit_id' => $produit->id,
                'ordre' => 1,
                'type' => TypeEtape::Transformation->value,
                'lieu' => 'Moulin de Sfax',
                'date_etape' => '2026-10-02',
                'acteur' => 'Moulin Traditionnel',
                'description' => 'Extraction à froid.',
                'distance_km' => '15.00',
                'co2_kg' => '1.15',
            ])
            ->assertRedirect(route('produits.etapes.index', $produit));

        $this->assertSame('Moulin Traditionnel', $etape->fresh()->acteur);

        // Suppression de l'étape
        $this->actingAs($producer)
            ->delete(route('etapes.destroy', $etape))
            ->assertRedirect(route('produits.etapes.index', $produit));

        $this->assertDatabaseMissing('etapes_tracabilite', ['id' => $etape->id]);
    }

    public function test_producer_cannot_modify_another_producers_produit_or_etape(): void
    {
        $owner = User::factory()->producteur(true)->create();
        $otherProducer = User::factory()->producteur(true)->create();

        $produit = Produit::factory()->for($owner, 'user')->create(['statut' => 'publie']);
        $etape = EtapeTracabilite::factory()->for($produit, 'produit')->create(['ordre' => 1]);

        $this->actingAs($otherProducer)
            ->put(route('produits.update', $produit), [
                'nom' => 'Tentative',
                'description' => 'Desc',
                'categorie' => 'Fruits',
                'origine' => 'Tunis',
                'prix' => '10.00',
                'label' => LabelProduit::Local->value,
                'statut' => 'publie',
            ])
            ->assertForbidden();

        $this->actingAs($otherProducer)
            ->put(route('etapes.update', $etape), [
                'produit_id' => $produit->id,
                'ordre' => 1,
                'type' => TypeEtape::Ferme->value,
                'lieu' => 'Lieu',
                'date_etape' => '2026-10-01',
                'acteur' => 'Acteur',
                'distance_km' => '5.00',
                'co2_kg' => '0.50',
            ])
            ->assertForbidden();
    }

    public function test_consumer_cannot_create_produit_or_etape(): void
    {
        $consumer = User::factory()->consommateur()->create();
        $producer = User::factory()->producteur(true)->create();
        $produit = Produit::factory()->for($producer, 'user')->create(['statut' => 'publie']);

        $this->actingAs($consumer)
            ->get(route('produits.create'))
            ->assertForbidden();

        $this->actingAs($consumer)
            ->post(route('produits.store'), [
                'nom' => 'Produit interdit',
                'description' => 'Desc',
                'categorie' => 'Légumes',
                'origine' => 'Nabeul',
                'prix' => '5.00',
                'label' => LabelProduit::Local->value,
                'statut' => 'publie',
            ])
            ->assertForbidden();

        $this->actingAs($consumer)
            ->post(route('produits.etapes.store', $produit), [
                'produit_id' => $produit->id,
                'ordre' => 1,
                'type' => TypeEtape::Ferme->value,
                'lieu' => 'Nabeul',
                'date_etape' => '2026-10-01',
                'acteur' => 'Ferme',
                'distance_km' => '1.00',
                'co2_kg' => '0.10',
            ])
            ->assertForbidden();
    }

    public function test_produit_and_etape_validation_rules(): void
    {
        $admin = User::factory()->admin()->create();
        $produit = Produit::factory()->for($admin, 'user')->create();

        $this->actingAs($admin)
            ->post(route('produits.store'), [])
            ->assertSessionHasErrors(['nom', 'description', 'categorie', 'origine', 'prix', 'label', 'statut']);

        $this->actingAs($admin)
            ->post(route('produits.etapes.store', $produit), [
                'produit_id' => $produit->id,
                'ordre' => 0,
                'co2_kg' => -2,
            ])
            ->assertSessionHasErrors(['ordre', 'type', 'lieu', 'date_etape', 'acteur', 'co2_kg']);
    }

    public function test_deleting_produit_deletes_its_etapes(): void
    {
        $producer = User::factory()->producteur(true)->create();
        $produit = Produit::factory()->for($producer, 'user')->create();
        $etapes = EtapeTracabilite::factory()->count(3)->for($produit, 'produit')->create();

        $this->actingAs($producer)
            ->delete(route('produits.destroy', $produit))
            ->assertRedirect(route('produits.index'));

        foreach ($etapes as $etape) {
            $this->assertDatabaseMissing('etapes_tracabilite', ['id' => $etape->id]);
        }
    }

    public function test_empreinte_totale_sums_etapes_co2_correctly(): void
    {
        $producer = User::factory()->producteur(true)->create();
        $produit = Produit::factory()->for($producer, 'user')->create();

        EtapeTracabilite::factory()->for($produit, 'produit')->create(['ordre' => 1, 'co2_kg' => 1.25]);
        EtapeTracabilite::factory()->for($produit, 'produit')->create(['ordre' => 2, 'co2_kg' => 0.75]);
        EtapeTracabilite::factory()->for($produit, 'produit')->create(['ordre' => 3, 'co2_kg' => 0.50]);

        $this->assertEqualsWithDelta(2.50, $produit->empreinte_totale, 0.001);
    }

    public function test_produits_index_has_no_n_plus_one_queries(): void
    {
        $producer = User::factory()->producteur(true)->create();
        $produits = Produit::factory()->count(8)->for($producer, 'user')->create(['statut' => 'publie']);

        foreach ($produits as $produit) {
            EtapeTracabilite::factory()->count(2)->for($produit, 'produit')->create();
        }

        DB::enableQueryLog();
        $this->get(route('produits.index'))->assertOk();
        $queriesCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        // Pagination + eager loading (`with('etapes')` + `withSum('etapes', 'co2_kg')` + catégories) < 10 requêtes
        $this->assertLessThan(10, $queriesCount);
    }
}
