<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Candidat>
 */
class CandidatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'NOM' => $this->faker->lastName,
            'PRENOM' => $this->faker->firstName,
            'ADRESSE' => $this->faker->address,
            'DATE_NAISSANCE' => $this->faker->date(),
            'LIEU_NAISSANCE' => $this->faker->city,
            'SEXE' => $this->faker->randomElement(['MASCULIN', 'FEMININ']),
            'SITUATION_FAMILIALE' => $this->faker->randomElement(['MARIE(E)', 'DIVORCE(E)', 'CELIBATAIRE', 'VEU(F)(VE)']),
            'TELC' => $this->faker->phoneNumber,
            'EMAIL' => $this->faker->email,
            'ADRU' => $this->faker->streetAddress,
            'TELU' => $this->faker->phoneNumber,
            'PHOTO' => $this->faker->imageUrl(),
            'NATIONALITE' => $this->faker->randomElement(['MALAGASY', 'ETRANGERE']),
            'BACC_MENTION' => $this->faker->randomElement(['TRES BIEN', 'BIEN', 'ASSEZ BIEN', 'PASSABLE']),
            'BACC_ANNEE' => $this->faker->year,
            'BACC_SERIE' => $this->faker->randomElement(['serie A1', 'serie A2', 'serie D','serie C']),
            'AGE' => $this->faker->numberBetween(18, 60),
            'region_id' => function () {
                return \App\Models\Region::factory()->create()->id;
            }
        ];
    }
}
