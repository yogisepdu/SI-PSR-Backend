<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $permissions = [
            'view dashboard',

            'view users',
            'create users',
            'edit users',
            'delete users',

            'view farmer groups',
            'manage farmer groups',

            'view farmers',
            'manage farmers',

            'view lands',
            'manage lands',

            'view activity stages',
            'manage activity stages',

            'view activity types',
            'manage activity types',

            'view assignments',
            'manage assignments',

            'view all reports',
            'view assigned reports',
            'create reports',
            'edit own reports',
            'submit reports',

            'verify reports',

            'view map',
            'view activity logs',
            'manage settings',
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Role Super Admin
        $superAdmin = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        $superAdmin->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        // Role Admin
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        $admin->syncPermissions([
            'view dashboard',

            'view farmer groups',
            'manage farmer groups',

            'view farmers',
            'manage farmers',

            'view lands',
            'manage lands',

            'view activity stages',
            'manage activity stages',

            'view activity types',
            'manage activity types',

            'view assignments',
            'manage assignments',

            'view all reports',
            'verify reports',

            'view map',
            'view activity logs',
        ]);

        // Role Petugas
        $petugas = Role::firstOrCreate([
            'name' => 'petugas',
            'guard_name' => 'web',
        ]);

        $petugas->syncPermissions([
            'view dashboard',
            'view assigned reports',
            'create reports',
            'edit own reports',
            'submit reports',
            'view map',
        ]);

        app()[PermissionRegistrar::class]
            ->forgetCachedPermissions();
    }
}
