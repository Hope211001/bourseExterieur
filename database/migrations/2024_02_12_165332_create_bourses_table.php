<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bourses', function (Blueprint $table) {
            $table->id();
            $table->foreignId("pays_id")->constrained()->onUpdate("cascade");
            $table->text('DIPLOME')->nullable();
            $table->string('SANTE')->nullable();
            $table->string('LANGUES')->nullable();
            $table->string('AGE')->nullable();
            $table->text('FILIERE')->nullable();
            $table->text('AUTRE')->nullable();
            $table->boolean('FICHE');
            $table->timestamps();
            $table->softDeletes();
        });

        // Insertion des données
        DB::table('bourses')->insert([
            [
                'pays_id' => 1,
                'DIPLOME' => 'Etre tituleur du Baccalauréat récent (dernière année) ',
                'SANTE' => 'Bonne',
                'LANGUES' => 'Avoir une certificat Français',
                'AGE' => '18-25',
                'FILIERE' => 'Sciences',
                'AUTRE' => 'Aucun',
                'FICHE' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pays_id' => 2,
                'DIPLOME' => 'Etre tituleur de baccaleauréat serie C',
                'SANTE' => 'Très bonne',
                'LANGUES' => 'Anglais',
                'AGE' => '22-30',
                'FILIERE' => 'Lettres',
                'AUTRE' => 'Stage requis',
                'FICHE' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pays_id' => 3,
                'DIPLOME' => 'Etre tutileur Baccalauréat Technique',
                'SANTE' => 'Bonne',
                'LANGUES' => 'Avoir une certificat Français',
                'AGE' => '18-25',
                'FILIERE' => 'Sciences',
                'AUTRE' => 'Aucun',
                'FICHE' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pays_id' => 4,
                'DIPLOME' => 'Etre tituleur de baccaleauréat serie D',
                'SANTE' => 'Très bonne',
                'LANGUES' => 'Anglais',
                'AGE' => '22-30',
                'FILIERE' => 'Lettres',
                'AUTRE' => 'Stage requis',
                'FICHE' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pays_id' => 3,
                'DIPLOME' => 'Etre tutileur Baccalauréat Technique',
                'SANTE' => 'Bonne',
                'LANGUES' => 'Avoir une certificat Français',
                'AGE' => '18-25',
                'FILIERE' => 'Sciences',
                'AUTRE' => 'Aucun',
                'FICHE' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'pays_id' => 4,
                'DIPLOME' => 'Etre tituleur de baccaleauréat serie D',
                'SANTE' => 'Très bonne',
                'LANGUES' => 'Anglais',
                'AGE' => '22-30',
                'FILIERE' => 'Lettres',
                'AUTRE' => 'Stage requis',
                'FICHE' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bourses');
    }
};
