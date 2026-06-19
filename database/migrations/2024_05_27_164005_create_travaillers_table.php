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
        Schema::create('travaillers', function (Blueprint $table) {
            $table->foreignId("candidat_id")->constrained()->onUpdate("cascade");
            $table->foreignId("profession_id")->constrained()->onUpdate("cascade");
            $table->string('RESPONSABILITE',50)->nullable();
            $table->string('LIEU',50)->nullable();
            $table->date('DATE_DEBUT')->nullable();
            $table->date('DATE_FIN')->nullable();
            $table->enum('TYPE_ACTIVITE',['ANTERIEURE','ACTUELLE'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travaillers');
    }
};
