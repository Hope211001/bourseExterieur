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
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->foreignId('candidat_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->boolean('VERIFICATION')->default(false);
            $table->boolean('VALIDATION')->default(false);
            $table->boolean('COMMISSION')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
