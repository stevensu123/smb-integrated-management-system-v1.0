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
        Schema::create('admin_superadmins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nama');
            $table->string('jabatan')->nullable();
            $table->string('alamat');
            $table->string('nohp')->nullable();
            $table->enum('level', ['admin', 'superadmin']);
            $table->enum('verifikasi_status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->enum('aktivasi_status', ['active', 'in_active', 'cuti'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_superadmins');
    }
};
