<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('theses', function (Blueprint $table) {
            $table->boolean('corrections_requises')
                  ->default(false)
                  ->after('eta_ths');
            $table->string('cd_per_suivi_corrections', 20)
                  ->nullable()
                  ->after('corrections_requises');
        });
    }

    public function down(): void
    {
        Schema::table('theses', function (Blueprint $table) {
            $table->dropColumn(['corrections_requises', 'cd_per_suivi_corrections']);
        });
    }
};