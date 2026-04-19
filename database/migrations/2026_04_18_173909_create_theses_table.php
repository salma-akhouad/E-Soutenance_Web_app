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
        Schema::create('theses', function (Blueprint $table) {
             $table->string('cd_ths', 20)->primary();
             $table->text('lib_cmt_leu_sou_ths')->nullable();
             $table->date('date_sou_ths')->nullable();
             $table->date('date_des_rapp')->nullable();
             $table->string('eta_ths', 30)->default('depose');
             $table->text('sjt_ths')->nullable();
             $table->string('personnel_dir', 20)->nullable();
             $table->string('personnel_co_dir', 20)->nullable();
             $table->string('cd_sr', 10)->nullable();
            $table->string('cd_form', 10)->nullable();
            $table->foreign('personnel_dir')
              ->references('cd_per')
              ->on('personnels')
              ->nullOnDelete();
            $table->foreign('personnel_co_dir')
              ->references('cd_per')
              ->on('personnels')
              ->nullOnDelete();
            $table->foreign('cd_sr')
              ->references('cd_sr')
              ->on('structure_recherches')
              ->nullOnDelete();
            $table->foreign('cd_form')
              ->references('cd_form')
              ->on('formations')
              ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('theses');
    }
};
