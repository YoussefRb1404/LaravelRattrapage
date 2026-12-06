<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\TypeEtape;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProduitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $producteur = User::where('role', Role::Producteur)->where('is_approved', true)->first();

        if (! $producteur) {
            $producteur = User::factory()->producteur()->create([
                'name' => 'Coopérative Verte Tunisie',
                'email' => 'coop@traceverte.tn',
            ]);
        }

        $produits = [
            ['Huile d’olive bio de Nabeul', 'Huile', 'Nabeul, Tunisie', 'bio'],
            ['Dattes Deglet Nour', 'Fruit', 'Tozeur, Tunisie', 'equitable'],
            ['Tomates anciennes locales', 'Légumes', 'Kairouan, Tunisie', 'local'],
            ['Miel de montagne', 'Miel', 'Aïn Draham, Tunisie', 'bio'],
            ['Figues séchées', 'Fruit', 'Kélibia, Tunisie', 'local'],
            ['Harissa artisanale', 'Épicerie', 'Nabeul, Tunisie', 'local'],
            ['Couscous traditionnel', 'Céréales', 'Sfax, Tunisie', 'aucun'],
            ['Grenade bio', 'Fruit', 'Gabès, Tunisie', 'bio'],
            ['Huile de figue de barbarie', 'Cosmétique', 'Mahdia, Tunisie', 'equitable'],
            ['Amandes torréfiées', 'Fruit sec', 'Sidi Bouzid, Tunisie', 'local'],
        ];

        foreach ($produits as $index => [$nom, $categorie, $origine, $label]) {
            $produit = Produit::create([
                'user_id' => $producteur->id,
                'nom' => $nom,
                'description' => "{$nom} issu d’une filière locale suivie de la production jusqu’au point de vente.",
                'categorie' => $categorie,
                'origine' => $origine,
                'prix' => 8.5 + ($index * 2.15),
                'label' => $label,
                'statut' => 'publie',
            ]);

            $etapes = [
                [1, TypeEtape::Ferme, $origine, 'Ferme / coopérative locale', 'Récolte contrôlée et lot tracé à la parcelle.', 0, 0.35],
                [2, TypeEtape::Transformation, $origine, 'Atelier de transformation', 'Tri, transformation et conditionnement local.', 25 + $index * 3, 0.55],
                [3, TypeEtape::Transport, 'Tunis, Tunisie', 'Transporteur partenaire', 'Acheminement mutualisé vers Tunis.', 180 + $index * 12, 1.15],
                [4, TypeEtape::Distribution, 'Tunis, Tunisie', 'Circuit Court Tunisie', 'Répartition vers les magasins partenaires.', 35, 0.20],
            ];

            if ($index % 2 === 0) {
                $etapes[] = [5, TypeEtape::Magasin, 'Tunis, Tunisie', 'Magasin partenaire', 'Mise en rayon avec passeport accessible.', 12, 0.08];
            }

            foreach ($etapes as [$ordre, $type, $lieu, $acteur, $description, $distance, $co2]) {
                $produit->etapes()->create([
                    'ordre' => $ordre,
                    'type' => $type,
                    'lieu' => $lieu,
                    'date_etape' => now()->subDays(($index + 1) * 7)->addDays($ordre),
                    'acteur' => $acteur,
                    'description' => $description,
                    'distance_km' => $distance,
                    'co2_kg' => $co2,
                ]);
            }
        }
    }
}
