<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use tbQuar\Facades\Quar;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Ambil ID kelas yang tersedia
        $kelasIds = DB::table('kelas')->pluck('id');

        // Data dasar siswa
        $baseSiswa = [
            'nama' => 'Siswa',
            'nama_panggilan' => 'Sis',
            'tempat_lahir' => 'Kota',
            'tanggal_lahir' => '2005-01-01',
            'status' => 'pending',
            'umur' => 18,
            'sekolah' => 'SMA Negeri',
            'alamat' => 'Jl. Contoh Alamat',
            'nohp' => '081234567890',
        ];

        // Daftar semua hobi yang mungkin
        $allHobbies = ['Membaca', 'Badminton', 'Berenang', 'Bersepeda', 'Melukis', 'Menulis'];

        // Cari nilai `nis` terkecil yang belum digunakan
        $existingNis = DB::table('siswas')->pluck('nis')->map(function ($value) {
            return (int) $value;
        })->toArray();

        $startingNis = 2025060001;
        while (in_array($startingNis, $existingNis)) {
            $startingNis++;
        }

        // Loop untuk menambahkan 10 siswa
        foreach (range(0, 19) as $i) {
            // Buat folder jika belum ada
            $qrDirectory = public_path('qr_code');
            if (!file_exists($qrDirectory)) {
                mkdir($qrDirectory, 0777, true);
            }

            // Pastikan ada kelas yang tersedia
            if ($kelasIds->isEmpty()) {
                $this->command->error('Tidak ada kelas yang tersedia. Pastikan tabel kelas di-seed terlebih dahulu.');
                return;
            }

            // Pilih 3 hobi secara acak untuk setiap siswa
            $hobbies = collect($allHobbies)->random(3)->toArray();

            // Modifikasi data siswa dengan nilai dinamis
            $data = $baseSiswa;
            $data['nama'] = "{$baseSiswa['nama']} " . ($startingNis + $i);
            $data['nama_panggilan'] = "{$baseSiswa['nama_panggilan']} " . ($startingNis + $i);
            $data['nis'] = $startingNis + $i;
            $data['kelas_id'] = $kelasIds->random();
            $data['hobi'] = json_encode($hobbies); // Simpan sebagai JSON

            // Tambahkan siswa ke database
            $siswa = Siswa::create($data);

            // Buat QR Code untuk siswa
            $qrPath = 'qr_code/siswa_' . $siswa->id . '.png';
            $qrContent = (string)$siswa->nis;

            // Menggunakan tbQuar untuk membuat QR Code
            Quar::size(200)
                ->format('png')
                ->generate($qrContent, public_path($qrPath));

            // Simpan path QR Code ke database
            $siswa->qr_code = $qrPath;
            $siswa->save();
        }
    }
}
