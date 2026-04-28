<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Module;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Role::where('role_code', 'it')->first();
        $modules = Module::all();
        $permissions = Permission::all();

        foreach ($modules as $module) {
            foreach ($permissions as $permission) {
                DB::table('role_permissions')->insertOrIgnore([
                    'role_uuid' => $admin->uuid,
                    'module_uuid' => $module->uuid,
                    'permission_uuid' => $permission->uuid,
                ]);
            }
        }
    }
}
