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
        Schema::create('demande_rapporteurs', function (Blueprint $table) {
                  $table->id('id_dem_rap');
        $table->date('date_dmrap');
        $table->date('date_lim_dmrap')->nullable();
        $table->string('cd_apoges', 30);
        $table->string('cd_ths', 20);
        $table->string('cd_per_rapporteur', 20)->nullable();
        $table->enum('statut', ['envoye', 'recu', 'favorable', 'defavorable'])
              ->default('envoye');
        $table->foreign('cd_ths')
              ->references('cd_ths')
              ->on('theses')
              ->cascadeOnDelete();
        $table->foreign('cd_per_rapporteur')
              ->references('cd_per')
              ->on('personnels')
              ->nullOnDelete();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_rapporteurs');
    }
};
