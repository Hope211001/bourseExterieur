<?php

namespace Database\Factories;

use App\Models\Candidat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Demande>
 */
class DemandeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'candidat_id' => $this->faker->unique()->randomElement(Candidat::pluck('id')->toArray()),
            'created_at' => $this->faker->dateTimeBetween('-5 year', 'now'),
        ];
    }
}
