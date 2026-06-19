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
        Schema::create('bacheliers', function (Blueprint $table) {
            $table->foreignId("candidat_id")->primary();
            $table->string('NOMM',60)->nullable();
            $table->string('NOMP',60)->nullable();
            $table->string('NOMT',60)->nullable();
            $table->string('PROM',60)->nullable();
            $table->string('PROFP',60)->nullable();
            $table->string('PROFT',60)->nullable();
            $table->string('NBRFS',60)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bacheliers');
    }
};
