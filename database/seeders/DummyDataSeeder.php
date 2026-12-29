<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Guru;
use App\Models\Sesi;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use tbQuar\Facades\Quar;
use App\Models\JadwalGuru;

use App\Models\DetailSiswa;
use App\Models\AdminSuperadmin;
use App\Models\Materis;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ====== SUPER ADMIN & ADMIN ======
        foreach (range(1, 2) as $i) {
            $superAdmin = User::create([
                'name' => 'SuperAdmin ' . $i,
                'username' => 'superadmin' . $i,
                'email' => 'superadmin' . $i . '@mail.com',
                'password' => Hash::make('123456'),

            ]);

            $superAdmin->assignRole('Superadmin');

            AdminSuperadmin::create([
                'user_id' => $superAdmin->id,
                'nama' => $superAdmin->name,
                'jabatan' => 'Koordinator',
                'alamat' => 'Jl. Super Admin No. ' . $i,
                'nohp' => '0812' . rand(10000000, 99999999),
                'verifikasi_status' => 'approved',
                'aktivasi_status' => 'active',
                'level' => 'superadmin'
            ]);
        }

        // Buat 3 admin
        foreach (range(1, 3) as $i) {
            $admin = User::create([
                'name' => 'Admin ' . $i,
                'username' => 'admin' . $i,
                'email' => 'admin' . $i . '@mail.com',
                'password' => Hash::make('123456'),
            ]);

            $admin->assignRole('Admin');

            AdminSuperadmin::create([
                'user_id' => $admin->id,
                'nama' => $admin->name,
                'jabatan' => 'Staf',
                'alamat' => 'Jl. Admin No. ' . $i,
                'nohp' => '0821' . rand(10000000, 99999999),
                'verifikasi_status' => 'approved',
                'aktivasi_status' => 'active',
                'level' => 'admin'
            ]);
        }

        // ====== MAPELS ======
        $mapelMandarin = Mapel::create(['nama_mapel' => 'Bhs Mandarin', 'status' => 'active']);
        $mapelDharma   = Mapel::create(['nama_mapel' => 'Dharma', 'status' => 'active']);
        $mapelLijie    = Mapel::create(['nama_mapel' => 'Li Jie', 'status' => 'active']);

        // ====== KELAS ======
        $kelasNames = ['PG', 'Dasar', 'Pemula', 'Lanjutan'];
        $kelasIds = [];
        foreach ($kelasNames as $namaKelas) {
            $kelas = Kelas::create([
                'nama_kelas' => $namaKelas,
                'active' => true,
            ]);
            $kelasIds[$namaKelas] = $kelas->id;
        }

        // ====== GURU OTOMATIS (10 GURU) ======
        $mapels = [$mapelMandarin, $mapelDharma, $mapelLijie];
        $pendidikan = 'S1 Pendidikan Bahasa Indonesia';
        $nisGuru = 10001;
        $guruIds = [];

        foreach (range(1, 10) as $i) {
            $mapel = $mapels[array_rand($mapels)];
            $name = 'Guru ' . $i;

            $user = User::create([
                'name' => $name,
                'username' => 'guru' . $i,
                'email' => 'guru' . $i . '@mail.com',
                'password' => Hash::make('password'),
            ]);
            $user->assignRole('Guru');
            $guru = Guru::create([
                'user_id' => $user->id,
                'nama' => $name,
                'tempat_lahir' => 'Kota',
                'tanggal_lahir' => '1980-01-01',
                'umur' => 40,
                'alamat' => 'Jl Guru',
                'nohp' => '08123456789',
                'hobi' => 'Mengajar',
                'nis' => $nisGuru++,
                'verifikasi_status' => 'approved',
                'aktivasi_status' => 'active',
                'qr_code' => '',
                'pendidikan_terakhir' => $pendidikan,
                'mapel_id' => $mapel->id
            ]);

            $guruIds[] = [
                'id' => $guru->id,
                'mapel_id' => $mapel->id
            ];

            $qrPath = 'qr_code/guru_' . $guru->id . '.png';
            if (!file_exists(public_path('qr_code'))) {
                mkdir(public_path('qr_code'), 0777, true);
            }
            Quar::size(200)->format('png')->generate((string)$guru->nis, public_path($qrPath));
            $guru->qr_code = $qrPath;
            $guru->save();
        }

        // ====== SISWA OTOMATIS (10 SISWA) ======
        $allHobbies = ['Membaca', 'Badminton', 'Berenang', 'Bersepeda', 'Melukis', 'Menulis'];
        $baseSiswa = [
            'nama' => 'Siswa',
            'nama_panggilan' => 'Sis',
            'tempat_lahir' => 'Kota',
            'tanggal_lahir' => '2005-01-01',
            'verifikasi_status' => 'approved',
            'aktivasi_status' => 'active',
            'umur' => 18,
            'sekolah' => 'SMA Negeri',
            'alamat' => 'Jl. Contoh Alamat',
            'nohp' => '081234567890',
        ];

        $startingNis = 2025060001;
        $siswaIds = [];

        foreach (range(0, 9) as $i) {
            $user = User::create([
                'name' => $baseSiswa['nama'] . ' ' . $i,
                'username' => 'siswa' . $i,
                'email' => 'siswa' . $i . '@mail.com',
                'password' => Hash::make('password'),
            ]);
            $user->assignRole('Siswa');

            $kelas_id = $kelasIds[array_rand($kelasIds)];
            $hobbies = collect($allHobbies)->random(3)->toArray();

            $siswa = Siswa::create(array_merge($baseSiswa, [
                'user_id' => $user->id,
                'nama' => $baseSiswa['nama'] . ' ' . ($startingNis + $i),
                'nama_panggilan' => $baseSiswa['nama_panggilan'] . ' ' . ($startingNis + $i),
                'nis' => $startingNis + $i,
                'kelas_id' => $kelas_id,
                'hobi' => json_encode($hobbies)
            ]));

            $siswaIds[] = $siswa->id;

            $qrPath = 'qr_code/siswa_' . $siswa->id . '.png';
            Quar::size(200)->format('png')->generate((string)$siswa->nis, public_path($qrPath));
            $siswa->qr_code = $qrPath;
            $siswa->save();
        }

        // ====== DETAIL SISWA (ayah ibu) ======
        if (empty($siswaIds)) {
            $this->command->error('Tidak ada siswa yang tersedia. Pastikan tabel siswa di-seed terlebih dahulu.');
            return;
        }

        foreach ($siswaIds as $siswaId) {
            DetailSiswa::create([
                'siswa_id' => $siswaId,
                'nama_ayah' => fake()->name('male'),
                'umur_ayah' => fake()->numberBetween(40, 60),
                'nohp_ayah' => fake()->phoneNumber(),
                'nama_ibu' => fake()->name('female'),
                'umur_ibu' => fake()->numberBetween(38, 58),
                'nohp_ibu' => fake()->phoneNumber(),
            ]);
        }

        // ====== SESI (SEEDER) ======
        $sesiData = [
            ['nama' => 'Sesi 1', 'jam_mulai' => '08:30:00', 'jam_selesai' => '09:30:00'],
            ['nama' => 'Sesi 2', 'jam_mulai' => '09:30:00', 'jam_selesai' => '10:30:00'],
            ['nama' => 'Sesi 3', 'jam_mulai' => '10:30:00', 'jam_selesai' => '11:30:00'],
        ];

        foreach ($sesiData as $sesi) {
               $sesi['active'] = true;
            Sesi::create($sesi);
        }

        // ====== MATERI SEEDER ======
        $pdfSource = base_path('download/HSK-1-Vocabulary-List.pdf');
        $pdfFileName = 'HSK-1-Vocabulary-List.pdf';
        $pdfDestDir = storage_path('app/public/materi');

        if (!file_exists($pdfDestDir)) {
            mkdir($pdfDestDir, 0777, true);
        }

        if (file_exists($pdfSource)) {
            copy($pdfSource, $pdfDestDir . '/' . $pdfFileName);
            $filePath = 'materi/' . $pdfFileName;
        } else {
            // kalau file asli ga ada → bikin dummy kosong
            $filePath = 'materi/dummy.pdf';
            file_put_contents($pdfDestDir . '/dummy.pdf', 'PDF dummy isi materi.');
        }

        $materiMandarin = Materis::create([
            'judul' => 'HSK 1 Vocabulary List',
            'deskripsi' => 'Materi dasar kosakata HSK 1 untuk Bahasa Mandarin',
            'file_path' => $filePath,
             'active' => true,
            'mapel_id' => $mapelMandarin->id,
        ]);

        // ====== JADWAL GURU (SEEDER) ======
        $sesis = Sesi::all();
        $today = Carbon::now()->startOfWeek(Carbon::SUNDAY);
        foreach ($guruIds as $guru) {
            foreach (range(1, 2) as $minggu) {
                foreach ($sesis as $sesi) {
                    JadwalGuru::create([
                        'guru_id' => $guru['id'],
                        'mapel_id' => $guru['mapel_id'],
                        'kelas_id' => $kelasIds[array_rand($kelasIds)],
                        'minggu_ke' => $minggu,
                        'materi_id' => $materiMandarin ? $materiMandarin->id : null,
                        'tanggal' => $today->copy()->addWeeks($minggu - 1),
                        'sesi_id' => $sesi->id,
                         
                    ]);
                }
            }
        }
    }
}
