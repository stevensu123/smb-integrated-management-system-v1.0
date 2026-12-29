<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan penanda kepemilikan cabang secara bertahap.
 *
 * Kolom dibuat nullable agar data lama tidak dipindahkan secara asumtif.
 * Sebelum middleware tenant diaktifkan penuh, data legacy wajib dipetakan
 * ke cabang yang benar dan seluruh query/controller harus menggunakan
 * konteks cabang.
 */
return new class extends Migration {
    private array $tables = [
        'gurus',
        'kelas',
        'siswas',
        'mapels',
        'absensis',
        'materis',
        'sesis',
        'jadwal_gurus',
        'jadwal_siswas',
        'settings',
        'devices',
        'banners',
        'activities',
        'classes',
        'about_us',
        'events',
        'galleries',
        'contact_informations',
        'contacts',
        'topbarfooters',
        'website_setting',
        'whatsapp_groups',
        'contacts_hps',
        'campaigns',
        'campaign_schedules',
        'message_logs',
        'whatsapp_messages',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'cabang_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('cabang_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('cabang_smb')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->tables) as $tableName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'cabang_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('cabang_id');
            });
        }
    }
};
