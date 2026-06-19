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
        Schema::create('pieces', function (Blueprint $table) {
            $table->id();
            $table->text("DIPLOME");
            $table->text("RELEVE")->nullable();
            $table->text("BULLETIN1")->nullable();
            $table->text("BULLETIN2")->nullable();
            $table->text("COPIE");
            $table->text("AUTRES")->nullable();
            $table->timestamps();
            $table->softDeletes();

        }); 

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pieces');
    }
};
