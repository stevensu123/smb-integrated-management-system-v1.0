<?php

namespace Database\Seeders;

use App\Models\Mapel;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $mapels = ['Dharma', 'Bahasa Mandarin', 'Li Jie'];

        foreach ($mapels as $mapel) {
            Mapel::create([
                'nama_mapel' => $mapel,
                'status' => 'active',
            ]);
        }
    }
}
