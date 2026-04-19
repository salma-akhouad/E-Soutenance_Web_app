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
        Schema::create('these_jury_personnel', function (Blueprint $table) {
                    $table->string('cd_ths', 20);
        $table->string('cd_per', 20);
        $table->string('cd_roj', 10);
        $table->string('grade_au_moment', 10)->nullable();
        $table->boolean('avis_favorable')->nullable();
        $table->text('commentaire')->nullable();
        $table->timestamp('date_soumission')->nullable();
        $table->primary(['cd_ths', 'cd_per', 'cd_roj']);
        $table->foreign('cd_ths')
              ->references('cd_ths')
              ->on('theses')
              ->cascadeOnDelete();
        $table->foreign('cd_per')
              ->references('cd_per')
              ->on('personnels')
              ->cascadeOnDelete();
        $table->foreign('cd_roj')
              ->references('cd_roj')
              ->on('role_jurys');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('these_jury_personnel');
    }
};
