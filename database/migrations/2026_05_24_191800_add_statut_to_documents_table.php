<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->enum('statut_doc', ['en_attente', 'soumis', 'valide', 'rejete'])
                  ->default('en_attente')
                  ->after('path_doc');
            $table->text('commentaire_doc')
                  ->nullable()
                  ->after('statut_doc');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['statut_doc', 'commentaire_doc']);
        });
    }
};