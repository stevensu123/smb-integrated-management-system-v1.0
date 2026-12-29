<?php

namespace Database\Seeders;

use App\Models\Pusat\Cabang;
use App\Models\Pusat\KeanggotaanPengguna;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Jalankan satu kali saat aktivasi pertama multi-cabang.
 * Data operasional lama dipetakan ke cabang SMB VPM.
 */
class AssignLegacySmbVpmBranchSeeder extends Seeder
{
    public function run(): void
    {
        $kode = (string) env('SMB_LEGACY_BRANCH_CODE', 'SMB-VPM');
        $nama = (string) env('SMB_LEGACY_BRANCH_NAME', 'SMB VPM');
        $slug = (string) env('SMB_LEGACY_BRANCH_SLUG', Str::slug($nama));

        $cabang = Cabang::firstOrCreate(
            ['kode_cabang' => $kode],
            ['nama_cabang' => $nama, 'slug' => $slug, 'status' => 'aktif', 'tanggal_bergabung' => now()->toDateString()]
        );

        $tables = [
            'gurus', 'kelas', 'siswas', 'mapels', 'absensis', 'materis',
            'sesis', 'jadwal_gurus', 'jadwal_siswas', 'settings', 'devices',
            'banners', 'activities', 'classes', 'about_us', 'events',
            'galleries', 'contact_informations', 'contacts', 'topbarfooters',
            'website_setting', 'whatsapp_groups', 'contacts_hps', 'campaigns',
            'campaign_schedules', 'message_logs', 'whatsapp_messages',
            'absensi_manuals', 'footer_texts', 'footer_links',
            'footer_text_segments', 'footer_custom_texts',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'cabang_id')) {
                DB::table($table)->whereNull('cabang_id')->update(['cabang_id' => $cabang->id]);
            }
        }

        User::query()->chunkById(200, function ($users) use ($cabang) {
            foreach ($users as $user) {
                if ($user->hasAnyRole(['SuperAdmin', 'AdminPusat'])) continue;
                if (KeanggotaanPengguna::where('user_id', $user->id)->exists()) continue;

                $role = strtolower((string) $user->getRoleNames()->first());
                $peran = match ($role) {
                    'guru' => 'Guru',
                    'siswa' => 'Siswa',
                    'admin', 'admincabang' => 'AdminCabang',
                    default => 'Petugas',
                };

                KeanggotaanPengguna::create([
                    'user_id' => $user->id,
                    'cabang_id' => $cabang->id,
                    'peran_cabang' => $peran,
                    'status' => 'aktif',
                    'ditetapkan_pada' => now(),
                ]);
            }
        });
    }
}
