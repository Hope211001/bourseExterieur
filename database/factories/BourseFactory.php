<?php

namespace Database\Factories;

use App\Models\Pays;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pays>
 */
class BourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
            return [
                'pays_id' => Pays::pluck('id')->random(), // Sélectionne un pays aléatoire comme clé étrangère
                'DIPLOME' => $this->faker->text(10),
                'SANTE' => $this->faker->text(10),
                'LANGUES' => $this->faker->text(10),
                'FILIERE' => $this->faker->text(10),
                'AUTRE' => $this->faker->text(10),
                'FICHE' => $this->faker->boolean,
                'AGE' => $this->faker->randomNumber(2), // Génère un nombre aléatoire à deux chiffres
            ];
    }
}
