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
        Schema::create('pays', function (Blueprint $table) {
            $table->id();
            $table->string('PAYS', 50)->unique(); 
            $table->timestamps();
            $table->softDeletes();
        });

        DB::table('pays')->insert([
            ['PAYS' => 'MAROC'],
            ['PAYS' => 'ALGERIE'],
            ['PAYS' => 'RUSSIE'],
            ['PAYS' => 'EGYPTE'],
            ['PAYS' => 'TUNISIE'],
            ['PAYS' => 'MAURICE'],
            ['PAYS' => 'INDONESIE'],
            ['PAYS' => 'CHINE'],
            ['PAYS' => 'SUISSE'],
        ]);
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pays');
    }
};
