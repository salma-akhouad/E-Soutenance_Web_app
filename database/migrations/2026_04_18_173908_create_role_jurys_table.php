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
        Schema::create('role_jurys', function (Blueprint $table) {
            $table->string('cd_roj', 10)->primary();
            $table->string('lib_roj', 100);
            $table->string('lic_roj', 20)->nullable();
            $table->boolean('tem_en_sve_roj')->default(true);
            $table->string('lib_roj_arb', 100)->nullable();
            $table->string('lic_roj_arb', 20)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_jurys');
    }
};
