<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
            // \App\Models\Candidat::factory(5)->create();
            // \App\Models\Bachelier::factory(5)->create();
            // // \App\Models\PosteUniversitaire::factory(50)->create();

            //   \App\Models\Demande::factory(10)->create();
            // \App\Models\User::factory()->create();
            // \App\Models\Diplome::factory(10)->create();
            // \App\Models\Serie::factory(5)->create();
            // \App\Models\Province::factory(6)->create();
            // \App\Models\Langue::factory(5)->create();
            // \App\Models\Pays::factory(10)->create();
            \App\Models\Bourse::factory(10)->create();

            // \App\Models\User::factory()->create();
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
  }
}
