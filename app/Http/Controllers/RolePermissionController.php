<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class RolePermissionController extends Controller
{
    public function sync(Request $request, Role $role)
    {
        $data = $request->validate([
            'modules' => 'required|array',
            'modules.*.create' => 'boolean',
            'modules.*.view' => 'boolean',
            'modules.*.update' => 'boolean',
            'modules.*.delete' => 'boolean',
        ]);

        DB::transaction(function () use ($role, $data) {
            DB::table('role_permissions')->where('role_uuid', $role->uuid)->delete();

            $permissionsMap = Permission::pluck('uuid', 'permission_code')->toArray();

            foreach ($data['modules'] as $moduleUuid => $perms) {
                foreach ($perms as $permCode => $enabled) {
                    if (!$enabled) continue;

                    $permissionUuid = $permissionsMap[$permCode] ?? null;
                    if (!$permissionUuid) continue;

                    DB::table('role_permissions')->insert([
                        'role_uuid' => $role->uuid,
                        'module_uuid' => $moduleUuid,
                        'permission_uuid' => $permissionUuid,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });


    }
}
