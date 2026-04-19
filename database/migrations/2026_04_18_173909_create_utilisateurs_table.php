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
        Schema::create('utilisateurs', function (Blueprint $table) {
                    $table->id('id_util');
        $table->string('nom_util', 100);
        $table->string('prenom_util', 100);
        $table->string('email_util', 150)->unique();
        $table->string('tel_util', 30)->nullable();
        $table->string('mot_de_passe_util');
        $table->string('cd_role', 10);
        $table->foreign('cd_role')
              ->references('cd_role')
              ->on('roles');
        $table->rememberToken();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateurs');
    }
};
