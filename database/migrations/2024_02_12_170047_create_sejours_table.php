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
        Schema::create('sejours', function (Blueprint $table) {
            $table->id();
            $table->foreignId("candidat_id")->constrained()->onUpdate("cascade");
            $table->string('SEJOURS_ANNEE')->nullable(false);
            $table->string('NATURE')->nullable(false);
            $table->string('ORGANISME_ACCUEIL')->nullable(false);
            $table->enum('BOURSE_FINANCEMENT', ['NATIONAL', 'ETRANGERE'])->nullable(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sejours');
    }
};
