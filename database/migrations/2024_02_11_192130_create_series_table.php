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
        Schema::create('series', function (Blueprint $table) {
            $table->id();
            $table->string('SERIE',50)->unique();
            $table->enum('TYPE',['GENERALE','TECHNIQUE'])->nullable(false);
            $table->softDeletes();
            $table->timestamps();
        });

        // Insérer les données
        DB::table('series')->insert([
            ['SERIE' => 'C', 'TYPE' => 'GENERALE'],
            ['SERIE' => 'A', 'TYPE' => 'GENERALE'],
            ['SERIE' => 'D', 'TYPE' => 'GENERALE'],
            ['SERIE' => 'G1', 'TYPE' => 'TECHNIQUE'],
            ['SERIE' => 'G2', 'TYPE' => 'TECHNIQUE'],
            ['SERIE' => 'G3', 'TYPE' => 'TECHNIQUE'],
            // Ajoutez d'autres données ici
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('series');
    }
};
