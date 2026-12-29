<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cabang_smb', function (Blueprint $table) {
            $table->id();
            $table->string('kode_cabang', 30)->unique();
            $table->string('nama_cabang');
            $table->string('slug')->unique();
            $table->text('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('nama_penanggung_jawab')->nullable();
            $table->string('status', 20)->default('aktif')->index();
            $table->date('tanggal_bergabung')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('cabang_smb'); }
};
