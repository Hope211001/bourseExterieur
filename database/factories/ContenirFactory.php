<?php

namespace Database\Factories;

use App\Models\Bourse;
use App\Models\Demande;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\demande_pays>
 */
class ContenirFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'demande_id' => Demande::factory()->create()->id,
            'bourse_id' => Bourse::factory()->create()->id,
            'SPECIALITE' => $this->faker->numberBetween(1, 10),
        ];
    }
}
