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
        Schema::create('langues', function (Blueprint $table) {
            $table->id();
            $table->string('LANGUE')->unique();
            $table->timestamps();
            $table->softDeletes();
        });


        
        // Insérer les données
        DB::table('langues')->insert([
            ['LANGUE' => 'Français'],
            ['LANGUE' => 'Anglais'],
            ['LANGUE' => 'Espagnol'],
            ['LANGUE' => 'Allemand'],
            // Ajoutez d'autres données ici
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('langues');
    }
};
