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
        Schema::create('gurus', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->integer('umur');
            $table->text('alamat');
            $table->string('nohp');
            $table->string('hobi');
            $table->string('nis')->unique();
            $table->enum('verifikasi_status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->enum('aktivasi_status', ['active', 'in_active', 'cuti'])->default('active');
            $table->string('qr_code')->nullable();
            $table->string('pendidikan_terakhir');
            
            //coba
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('mapel_id')->constrained('mapels')->unique()->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gurus');
    }
};
