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
        Schema::create('provinces', function (Blueprint $table) {
            $table->id();
            $table->string('PROVINCE',50)->nullable(false)->unique();
            $table->timestamps();
            $table->softDeletes();
        });


         // Insérer les données
         DB::table('provinces')->insert([
            ['PROVINCE' => 'ANTANANARIVO'],
            ['PROVINCE' => 'MAHAJANGA'],
            ['PROVINCE' => 'TOLIARA'],
            ['PROVINCE' => 'TOAMASINA'],
            ['PROVINCE' => 'FINARANTSOA'],
            ['PROVINCE' => 'ANTSIRANANA'],
            // Ajoutez d'autres données ici
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provinces');
    }
};
