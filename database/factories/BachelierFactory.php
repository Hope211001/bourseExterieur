<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bachelier>
 */
class BachelierFactory extends Factory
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
            'NOMM' => $this->faker->lastName,
            'NOMP' => $this->faker->lastName,
            'NOMT' => $this->faker->lastName,
            'PROM' => $this->faker->jobTitle,
            'PROFP' => $this->faker->jobTitle,
            'PROFT' => $this->faker->jobTitle,
            'MG' => $this->faker->numberBetween(12, 19),
            'NBRFS' => $this->faker->numberBetween(0, 10),
        ];
    }
}
