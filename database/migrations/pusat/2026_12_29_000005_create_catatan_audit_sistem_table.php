<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('catatan_audit_sistem', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('cabang_id')->nullable()->constrained('cabang_smb')->nullOnDelete();
            $table->string('aksi', 80)->index();
            $table->string('modul', 80)->index();
            $table->json('data_sebelum')->nullable();
            $table->json('data_sesudah')->nullable();
            $table->string('alamat_ip', 45)->nullable();
            $table->text('agen_pengguna')->nullable();
            $table->timestamp('terjadi_pada')->useCurrent()->index();
        });
    }
    public function down(): void { Schema::dropIfExists('catatan_audit_sistem'); }
};
