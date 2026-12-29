<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('periode_laporan_cabang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabang_id')->constrained('cabang_smb')->cascadeOnDelete();
            $table->string('nama_periode', 100);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->date('batas_pengiriman')->nullable();
            $table->string('status', 20)->default('dibuka')->index();
            $table->timestamps();
            $table->unique(['cabang_id', 'nama_periode']);
        });
    }
    public function down(): void { Schema::dropIfExists('periode_laporan_cabang'); }
};
