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
        Schema::create('personnels', function (Blueprint $table) {
            $table->string('cd_per', 20)->primary();
            $table->string('drpp', 30)->nullable();
            $table->string('civilite_per', 10)->nullable();
            $table->date('date_nais_per')->nullable();
            $table->string('mail_per', 150)->nullable();
            $table->string('mail_inst', 150)->nullable();
            $table->string('type_per', 30)->nullable();
            $table->boolean('tem_type_per')->default(true);
            $table->string('lib_nom_per', 100);
            $table->string('lib_pren_per', 100);
            $table->string('tel_per', 30)->nullable();
            $table->boolean('valide_per')->default(false);
            $table->string('cd_gd', 10)->nullable();
            $table->string('cd_org', 10)->nullable();
            $table->string('cd_py', 10)->nullable();
            $table->foreign('cd_gd')
              ->references('cd_gd')
              ->on('grades')
              ->nullOnDelete();
            $table->foreign('cd_org')
              ->references('cd_org')
              ->on('organismes')
              ->nullOnDelete();
            $table->foreign('cd_py')
              ->references('cd_py')
              ->on('pays')
              ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnels');
    }
};
