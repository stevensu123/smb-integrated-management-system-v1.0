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
        Schema::create('progress_materis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_guru_id')->constrained('jadwal_gurus')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('gurus')->onDelete('cascade');
            $table->date('tanggal'); // tanggal update progress
            $table->string('bab_terakhir')->nullable(); // contoh: Bab 3, atau "Bab 3 Sistem Pernapasan"
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progress_materis');
    }
};
