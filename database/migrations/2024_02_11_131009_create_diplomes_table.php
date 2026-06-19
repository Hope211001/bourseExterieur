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
        Schema::create('diplomes', function (Blueprint $table) {
            $table->id();
            $table->string('DIPLOME',50);
            $table->enum('TYPE', ['UNIVERSITAIRE','BACC','PROFESSIONNEL','SECONDE','PREMIERE','LICENCE1','LICENCE2']);
            $table->timestamps();
        });

        
        // Insérer les données
        DB::table('diplomes')->insert([
            ['DIPLOME' => 'BACC', 'TYPE' => 'BACC'],
            ['DIPLOME' => '1ère Année', 'TYPE' => 'LICENCE1'],
            ['DIPLOME' => '2ème Année', 'TYPE' => 'LICENCE2'],
            ['DIPLOME' => 'Séconde', 'TYPE' => 'SECONDE'],
            ['DIPLOME' => 'Première', 'TYPE' => 'PREMIERE'],
            ['DIPLOME' => 'MASTER', 'TYPE' => 'UNIVERSITAIRE'],
            ['DIPLOME' => 'DOCTORAT', 'TYPE' => 'UNIVERSITAIRE'],
            ['DIPLOME' => 'LICENCE', 'TYPE' => 'UNIVERSITAIRE'],
            // Ajoutez d'autres données ici
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diplomes');
    }
};
