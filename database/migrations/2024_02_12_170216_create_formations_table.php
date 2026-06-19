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
        Schema::create('formations', function (Blueprint $table) {
            $table->id();
            $table->foreignId("serie_id")->nullable();
            $table->foreign('serie_id')->references('id')->on('series')->onDelete('cascade')->onUpdate('cascade');

            $table->foreignId("filiere_id")->nullable();
            $table->foreign('filiere_id')->references('id')->on('filieres')->onDelete('cascade')->onUpdate('cascade');
            
            $table->foreignId('diplome_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            

            $table->enum('MENTION', ['BIEN', 'TRES BIEN', 'ASSEZ BIEN', 'PASSABLE'])->nullable();
            $table->string('MG', 5)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
