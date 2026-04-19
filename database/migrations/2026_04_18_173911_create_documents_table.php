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
        Schema::create('documents', function (Blueprint $table) {
            $table->string('cd_doc', 20)->primary();
            $table->date('date_doc')->nullable();
            $table->string('type_doc', 50);
            $table->string('path_doc', 500)->nullable();
            $table->string('cd_ths', 20);
            $table->foreign('cd_ths')
              ->references('cd_ths')
              ->on('theses')
              ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
