<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Support\AccessPermissionCatalog;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
     public function run(): void
    {
        // PENTING: Bersihkan cache permission di awal
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $permissions = AccessPermissionCatalog::all();

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'bussiness-assistant', 'guard_name' => 'web']);

        $adminRole->syncPermissions($permissions);
    }
}
