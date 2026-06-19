<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PosteUniversitaire>
 */
class PosteUniversitaireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'candidat_id' => function () {
                return \App\Models\Candidat::factory()->create()->id;
            },
            'NOMC' => $this->faker->lastName,
            'ADRC' => $this->faker->sentence(10),
            'NBRENF' => $this->faker->numberBetween(0, 100),
            'DONT' => $this->faker->numberBetween(0, 100),
            'ACHARGE' => $this->faker->numberBetween(0, 100),
            'RECHERCHE' => $this->faker->paragraph,
            'DERNIER_FILIERE' => $this->faker->jobTitle(),
            'ANNEE' => $this->faker->year(),
            'DERNIER_DIPLOME' => $this->faker->randomElement(['LICENCE', 'MASTER','DOCTORAT']),


        ];
    }
}
