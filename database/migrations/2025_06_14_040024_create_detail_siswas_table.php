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
        Schema::create('detail_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete(); // Foreign Key
            $table->string('nama_ayah')->nullable(); // Nama ayah
            $table->string('umur_ayah')->nullable(); // umur ayah
            $table->string('nohp_ayah')->nullable(); // nohp ayah
            $table->string('nama_ibu')->nullable(); // Nama ibu
            $table->string('umur_ibu')->nullable(); // umur ibu
            $table->string('nohp_ibu')->nullable(); // nohp ibu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_siswas');
    }
};
