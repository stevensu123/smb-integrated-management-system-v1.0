<?php

namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;
use Spatie\\Permission\\Models\\Role;

class EnsureSmbRolesSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'AdminPusat' => 'Pengelola tata kelola seluruh SMB cabang.',
            'AdminCabang' => 'Administrator operasional untuk satu SMB cabang.',
            'Petugas' => 'Petugas operasional SMB cabang.',
        ] as $name => $description) {
            Role::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['description' => $description]
            );
        }
    }
}
