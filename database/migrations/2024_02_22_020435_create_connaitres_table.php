<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('connaitres', function (Blueprint $table) {
            
            //association
            $table->enum('COMPRENDRE',['BIEN','MOYEN','DIFFICILE']);
            $table->enum('LIRE',['BIEN','MOYEN','DIFFICILE']);
            $table->enum('ECRIRE',['BIEN','MOYEN','DIFFICILE']);
            $table->enum('PARLER',['BIEN','MOYEN','DIFFICILE']);

            $table->foreignId("candidat_id")->constrained()->onUpdate("cascade");
            $table->foreignId("langue_id")->constrained()->onUpdate("cascade");
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connaitres');
    }
};
