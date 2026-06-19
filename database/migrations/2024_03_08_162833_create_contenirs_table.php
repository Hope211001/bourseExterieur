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
        Schema::create('contenirs', function (Blueprint $table) {
            $table->foreignId("demande_id")->constrained()->onUpdate("cascade")->onDelete("cascade");
            $table->foreignId("bourse_id")->constrained()->onUpdate("cascade")->onDelete("cascade");
            $table->foreignId("piece_id")->constrained()->onUpdate("cascade")->onDelete("cascade");
            $table->string('SPECIALITE',50)->nullable(false);
            $table->boolean('CONFIRMER')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contenirs');
    }
};
