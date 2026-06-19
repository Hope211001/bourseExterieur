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
        Schema::create('poste_universitaires', function (Blueprint $table) {
            $table->foreignId("candidat_id")->primary();
            $table->string('NOMC',100)->nullable();
            $table->string('ADRC',)->nullable();
            $table->string('NBRENF',10)->nullable();
            $table->string('DONT',10)->nullable();
            $table->string('ACHARGE',10)->nullable();
            $table->text('RECHERCHE')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('poste_universitaires');
    }
};
