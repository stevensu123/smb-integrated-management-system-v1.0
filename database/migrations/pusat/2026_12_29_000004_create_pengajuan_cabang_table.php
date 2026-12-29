<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuan_cabang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabang_id')->constrained('cabang_smb')->restrictOnDelete();
            $table->string('jenis_pengajuan', 50)->index();
            $table->string('judul');
            $table->text('uraian')->nullable();
            $table->json('data_pengajuan')->nullable();
            $table->string('status', 20)->default('menunggu')->index();
            $table->foreignId('diajukan_oleh')->constrained('users')->restrictOnDelete();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_pada')->nullable();
            $table->text('catatan_pusat')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pengajuan_cabang'); }
};
