<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposition_rapporteurs', function (Blueprint $table) {
            $table->id();
            $table->string('cd_ths', 20);
            $table->string('cd_per', 20);
            $table->timestamps();

            $table->foreign('cd_ths')->references('cd_ths')->on('theses')->onDelete('cascade');
            $table->foreign('cd_per')->references('cd_per')->on('personnels')->onDelete('cascade');
            
            // Un personnel ne peut être proposé qu'une fois par thèse
            $table->unique(['cd_ths', 'cd_per']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposition_rapporteurs');
    }
};