<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('demande_rapporteurs', function (Blueprint $table) {
            $table->string('fichier_rapport')->nullable()->after('commentaire');
        });
    }

    public function down(): void
    {
        Schema::table('demande_rapporteurs', function (Blueprint $table) {
            $table->dropColumn('fichier_rapport');
        });
    }
};