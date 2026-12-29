<?php

namespace Database\Seeders;

use App\Models\DetailSiswa;
use App\Models\Siswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DetailSiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Ambil semua siswa
        $siswaIds = Siswa::all()->pluck('id');

        // Periksa apakah ada siswa yang tersedia
        if ($siswaIds->isEmpty()) {
            $this->command->error('Tidak ada siswa yang tersedia. Pastikan tabel siswa di-seed terlebih dahulu.');
            return;
        }

        // Data detail siswa
        foreach ($siswaIds as $siswaId) {
            $detail = [
                'siswa_id' => $siswaId,
                'nama_ayah' => fake()->name('male'),
                'umur_ayah' => fake()->numberBetween(40, 60),
                'nohp_ayah' => fake()->phoneNumber,
                'nama_ibu' => fake()->name('female'),
                'umur_ibu' => fake()->numberBetween(38, 58),
                'nohp_ibu' => fake()->phoneNumber,
            ];

            // Buat detail siswa
            DetailSiswa::create($detail);
        }
    
    }
}
