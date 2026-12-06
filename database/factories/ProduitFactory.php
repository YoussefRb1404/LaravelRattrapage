<?php

namespace Database\Factories;

use App\Enums\LabelProduit;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Produit>
 */
class ProduitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nom = fake()->randomElement([
            'Huile d’olive de Nabeul',
            'Dattes Deglet Nour',
            'Tomates anciennes',
            'Miel de montagne',
            'Figues séchées',
        ]);

        return [
            'user_id' => User::factory(),
            'nom' => $nom,
            'slug' => Str::slug($nom).'-'.Str::lower(Str::random(6)),
            'description' => fake()->paragraph(),
            'categorie' => fake()->randomElement(['Huile', 'Fruit', 'Miel', 'Céréales', 'Légumes']),
            'origine' => fake()->randomElement(['Nabeul, Tunisie', 'Tozeur, Tunisie', 'Béja, Tunisie', 'Jendouba, Tunisie']),
            'prix' => fake()->randomFloat(2, 4, 45),
            'label' => fake()->randomElement(LabelProduit::cases()),
            'statut' => fake()->randomElement(['brouillon', 'publie']),
        ];
    }
}
