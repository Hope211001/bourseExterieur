<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Diplome>
 */
class DiplomeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'TYPE' => $this->faker->randomElement(['UNIVERSITAIRE', 'BACC','PROFESSIONNEL','LYCEE1','LYCEE2']),
            'DIPLOME' => $this->faker->word,
        ];
    }
}
