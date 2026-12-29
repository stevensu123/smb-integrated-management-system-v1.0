<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
      public function run()
    {
        $authorities = config('permission.authorities');

        $listPermission = [];
        $superAdminPermissions = [];
        $adminPermissions = [];
        $guruPermissions = [];
        $siswaPermissions = [];
        foreach ($authorities as $label => $permissions) {
            foreach ($permissions as $permission) {
                $listPermission[] = [
                    'name' => $permission,
                    'guard_name' => 'web',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                // Super admin
                $superAdminPermissions[] = $permission;

                // Admin
                if (in_array($label, ['manage_users', 'manage_quots'])) {
                    $adminPermissions[] = $permission;
                }

                // Editor
                if (in_array($label, ['manage_cerita'])) {
                    $userPermissions[] = $permission;
                }
            }
        }

        // Insert permissions
        Permission::insert($listPermission);

        // Generate descriptions
        $descriptionSuperAdmin = $this->generateDescription(
            $this->getManagePermissions($superAdminPermissions, $authorities),
            'SuperAdmin'
        );

        $descriptionAdmin = $this->generateDescription(
            $this->getManagePermissions($adminPermissions, $authorities),
            'Admin'
        );

        $descriptionGuru = $this->generateDescription(
            $this->getManagePermissions($guruPermissions, $authorities),
            'Guru'
        );

        $descriptionSiswa = $this->generateDescription(
            $this->getManagePermissions($siswaPermissions, $authorities),
            'Siswa'
        );


        // Insert roles with descriptions
        $superAdmin = Role::create([
            'name' => "SuperAdmin",
            'guard_name' => 'web',
            'description' => $descriptionSuperAdmin,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = Role::create([
            'name' => "Admin",
            'guard_name' => 'web',
            'description' => $descriptionAdmin,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $guru = Role::create([
            'name' => "Guru",
            'guard_name' => 'web',
            'description' => $descriptionGuru,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $siswa = Role::create([
            'name' => "Siswa",
            'guard_name' => 'web',
            'description' => $descriptionSiswa,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $superAdmin->givePermissionTo($superAdminPermissions);
        $admin->givePermissionTo($adminPermissions);
        $guru->givePermissionTo($guruPermissions);
        $siswa->givePermissionTo($siswaPermissions);
    }

    

    private function getManagePermissions(array $permissions, array $authorities): array
    {
        $managePermissions = [];
        foreach ($authorities as $manageName => $availablePermissions) {
            if (array_intersect($permissions, $availablePermissions)) {
                $managePermissions[] = $manageName;
            }
        }
        return $managePermissions;
    }

    private function generateDescription(array $managePermissions, string $roleName): string
    {
        if (count($managePermissions) > 0) {
            if (count($managePermissions) == 1) {
                return 'Control ' . $managePermissions[0] . ' manage permission for ' . $roleName;
            } elseif (count($managePermissions) == 2) {
                return 'Control ' . implode(' and ', $managePermissions) . ' manage permissions for ' . $roleName;
            } else {
                $last = array_pop($managePermissions);
                return 'Control ' . implode(', ', $managePermissions) . ' and ' . $last . ' manage permissions for ' . $roleName;
            }
        } else {
            return 'Create story access only for ' . $roleName;
        }
    }
}
