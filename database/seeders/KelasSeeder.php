<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelasList = ['Lanjutan', 'PG', 'Dasar', 'Pemula'];

        foreach ($kelasList as $kelas) {
            Kelas::create([
                'nama_kelas' => $kelas,
                'active' => true,
            ]);
        }
    }
}
