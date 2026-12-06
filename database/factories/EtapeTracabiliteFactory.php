<?php

namespace Database\Factories;

use App\Enums\TypeEtape;
use App\Models\EtapeTracabilite;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EtapeTracabilite>
 */
class EtapeTracabiliteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'produit_id' => Produit::factory(),
            'ordre' => fake()->numberBetween(1, 5),
            'type' => fake()->randomElement(TypeEtape::cases()),
            'lieu' => fake()->city(),
            'date_etape' => fake()->dateTimeBetween('-6 months', 'now'),
            'acteur' => fake()->company(),
            'description' => fake()->sentence(),
            'distance_km' => fake()->randomFloat(2, 0, 700),
            'co2_kg' => fake()->randomFloat(2, 0.05, 8),
        ];
    }
}
