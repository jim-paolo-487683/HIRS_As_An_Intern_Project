<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Role;
use App\Models\Feature;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class RoleFeaturePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rolesConfig = config('roles');
        $featuresConfig = config('features');

        // dd($rolesConfig);

        $getRole = fn($key) => isset($rolesConfig[$key]['code']) // Check if the role exist(by checking the code) the config file
            ? Role::query()->where('code', $rolesConfig[$key]['code'])->first() // If exist run this query
            : null;                                                                               // else return null

        $getFeat = fn($key) => isset($featuresConfig[$key]['tag'])
            ? Feature::query()->where('tag', $featuresConfig[$key]['tag'])->first()
            : null;

        $perms = Permission::all()->pluck('uuid', 'tag');

        // dd($getFeat);

        $matrix = [
            'administrator' => [
                'my_info' => ['view', 'create', 'read', 'update', 'delete'],
                'my_requests' => ['view', 'create', 'read', 'update', 'delete'],
                'dashboard' => ['view', 'create', 'read', 'update', 'delete'],
                'positions' => ['view', 'create', 'read', 'update', 'delete'],
                'approval_chains' => ['view', 'create', 'read', 'update', 'delete'],
                'assets' => ['view', 'create', 'read', 'update', 'delete'],
                'shifts' => ['view', 'create', 'read', 'update', 'delete'],
                'salary_grades' => ['view', 'create', 'read', 'update', 'delete'],
                'organizational_chart' => ['view', 'create', 'read', 'update', 'delete'],
                'roles' => ['view', 'create', 'read', 'update', 'delete'],
                'users' => ['view', 'create', 'read', 'update', 'delete'],
                'company_switcher' => ['view'],
            ],
            'employee_self_service' => [
                'my_info' => ['view', 'create', 'read', 'update', 'delete'],
                'my_requests' => ['view', 'create', 'read', 'update', 'delete'],
            ],
            'super_administrator' => [
                'my_info' => ['view', 'create', 'read', 'update', 'delete'],
                'my_requests' => ['view', 'create', 'read', 'update', 'delete'],
                'dashboard' => ['view', 'create', 'read', 'update', 'delete'],
                'employees' => ['view', 'create', 'read', 'update', 'delete'],
                'attendance' => ['view', 'create', 'read', 'update', 'delete'],
                'accountability' => ['view', 'create', 'read', 'update', 'delete'],
                'hiring' => ['view', 'create', 'read', 'update', 'delete'],
                '201_files' => ['view', 'create', 'read', 'update', 'delete'],
                'health_records' => ['view', 'create', 'read', 'update', 'delete'],
                'applicants' => ['view', 'read', 'approve', 'reject'],
                'leave_requests' => ['view', 'approve', 'reject', 'read'],
                'over_time_requests' => ['view', 'create', 'read', 'update', 'delete'],
                'cash_advance_requests' => ['view', 'create', 'read', 'update', 'delete'],
                'incidents' => ['view', 'create', 'read', 'update', 'delete'],
                'positions' => ['view', 'create', 'read', 'update', 'delete'],
                'approval_chains' => ['view', 'create', 'read', 'update', 'delete'],
                'assets' => ['view', 'create', 'read', 'update', 'delete'],
                'shifts' => ['view', 'create', 'read', 'update', 'delete'],
                'salary_grades' => ['view', 'create', 'read', 'update', 'delete'],
                'organizational_chart' => ['view', 'create', 'read', 'update', 'delete'],
                'roles' => ['view', 'create', 'read', 'update', 'delete'],
                'users' => ['view', 'create', 'read', 'update', 'delete'],
                'company_switcher' => ['view'],
            ],
            'medical_officer' => [
                'my_info' => ['view', 'create', 'read', 'update', 'delete'],
                'my_requests' => ['view', 'create', 'read', 'update', 'delete'],
                'health_records' => ['view', 'create', 'read', 'update', 'delete'],
            ],
            'hr_head' => [
                'my_info' => ['view', 'create', 'read', 'update', 'delete'],
                'my_requests' => ['view', 'create', 'read', 'update', 'delete'],
                'employees' => ['view', 'create', 'read', 'update', 'delete'],
                'accountability' => ['view', 'create', 'read', 'update', 'delete'],
                '201_files' => ['view', 'create', 'read', 'update', 'delete'],
                'hiring' => ['view', 'create', 'read', 'update', 'delete'],
                'applicants' => ['view', 'read', 'approve', 'reject'],
                'leave_requests' => ['view', 'approve', 'reject', 'read'],
                'over_time_requests' => ['view', 'read', 'update', 'approve', 'delete'],
                'cash_advance_requests' => ['view', 'read', 'update', 'approve', 'delete'],
                'incidents' => ['view', 'create', 'read', 'update', 'delete'],
                'salary_grades' => ['view', 'read'],
                'organizational_chart' => ['view', 'read'],
                'company_switcher' => ['view'],
            ],
            'unit_supervisor' => [
                'my_info' => ['view', 'create', 'read', 'update', 'delete'],
                'my_requests' => ['view', 'create', 'read', 'update', 'delete'],
                'applicants' => ['view', 'read', 'approve', 'reject'],
                'leave_requests' => ['view', 'approve', 'reject', 'read'],
                'over_time_requests' => ['view', 'read', 'update', 'approve', 'delete'],
            ]
        ];

        // Loop through the matrix and add everything on the database
        // This loop is for the roles 
        foreach ($matrix as $roleKey => $features) {
            $role = $getRole($roleKey);
            if (! $role) {
                dd("No Role");
                continue;
            }
            // This loop is for the features
            foreach ($features as $featureKey => $permissionTags) {
                $feature = $getFeat($featureKey);
                if (! $feature) {
                    dd("No Feature");
                    continue;
                }
                // This loop is for the permissions
                foreach ($permissionTags as $tag) {
                    if (! isset($perms[$tag])) {
                        continue;
                    }

                    DB::table('role_feature_permissions')->insertOrIgnore([
                        'role_id' => $role->uuid,
                        'feature_id' => $feature->uuid,
                        'permission_id' => $perms[$tag],
                    ]);
                }
            }
        }
    }
}
