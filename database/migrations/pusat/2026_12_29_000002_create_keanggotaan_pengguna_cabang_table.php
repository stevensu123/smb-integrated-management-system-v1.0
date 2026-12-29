<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('keanggotaan_pengguna_cabang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('cabang_id')->constrained('cabang_smb')->restrictOnDelete();
            $table->string('peran_cabang', 40)->default('AdminCabang');
            $table->string('status', 20)->default('aktif')->index();
            $table->foreignId('ditetapkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ditetapkan_pada')->nullable();
            $table->timestamps();
            $table->index(['cabang_id', 'status']);
        });
    }
    public function down(): void { Schema::dropIfExists('keanggotaan_pengguna_cabang'); }
};
