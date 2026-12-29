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
        Schema::table('guru_user_rejections', function (Blueprint $table) {
            $table->string('nama')->after('rejected_at');
            $table->string('username')->nullable()->after('nama');
            $table->string('nis')->nullable()->after('username');
            $table->string('pendidikan_terakhir')->nullable()->after('nis');
            $table->string('verifikasi_status')->after('pendidikan_terakhir');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guru_user_rejections', function (Blueprint $table) {
            //
        });
    }
};
