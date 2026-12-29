<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Kepemilikan cabang untuk absensi manual; data lama tetap dipertahankan. */
return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('absensi_manuals') && ! Schema::hasColumn('absensi_manuals', 'cabang_id')) {
            Schema::table('absensi_manuals', function (Blueprint $table) {
                $table->foreignId('cabang_id')->nullable()
                    ->constrained('cabang_smb')->cascadeOnUpdate()->restrictOnDelete();
                $table->index(['cabang_id', 'tanggal']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('absensi_manuals') && Schema::hasColumn('absensi_manuals', 'cabang_id')) {
            Schema::table('absensi_manuals', function (Blueprint $table) {
                $table->dropForeign(['cabang_id']);
                $table->dropIndex(['cabang_id', 'tanggal']);
                $table->dropColumn('cabang_id');
            });
        }
    }
};
