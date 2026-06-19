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
        Schema::create('candidats', function (Blueprint $table) {
            $table->id();
            $table->string('NOM',50)->nullable(false);
            $table->string('PRENOM',50)->nullable(true);
            $table->string('ADRESSE',100)->nullable(false);
            $table->date('DATE_NAISSANCE')->nullable(false);
            $table->string('LIEU_NAISSANCE',100)->nullable(false);
            $table->enum('SEXE',['MASCULIN','FEMININ'])->nullable(false);
            $table->enum('SITUATION_FAMILIALE',['MARIE(E)','DIVORCE(E)','CELIBATAIRE','VEU(F)(VE)'])->nullable(false);
            $table->string('TELC',50)->nullable();
            $table->string('EMAIL',50)->nullable(false);
            $table->string('ADRU',50)->nullable();
            $table->string('TELU',50)->nullable();
            $table->string('PHOTO',200)->nullable(false);
            $table->enum('NATIONALITE',['MALAGASY','ETRANGERE'])->nullable(false);
            $table->integer('AGE')->nullable(false);
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('province_id')->constrained()->onUpdate('cascade')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidats');
    }
};
