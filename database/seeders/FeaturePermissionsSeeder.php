<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Feature;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class FeaturePermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = Feature::all();
        $permissions = Permission::all();

        // Map defining all POSSIBLE permissions for a feature across all roles
        $featurePermissionMap = [
            config('features.company_switcher.name') => ['read'],

            config('features.set_up.name') => ['read'],
            config('features.positions.name') => ['create', 'read', 'update', 'delete'],
            config('features.shifts.name') => ['create', 'read', 'update', 'delete'],
            config('features.approval_chain.name') => ['create', 'read', 'update', 'delete'],
            config('features.salary_grades.name') => ['create', 'read', 'update', 'delete'],
            config('features.organizational_chart.name') => ['create', 'read', 'update', 'delete'],

            config('features.admin.name') => ['read'],
            config('features.roles.name') => ['create', 'read', 'update', 'delete'],
            config('features.users.name') => ['create', 'read', 'update', 'delete'],
        ];

        foreach ($features as $feature) {
            $featureName = $feature->getAttribute('name');

            if (isset($featurePermissionMap[$featureName])) {
                $permissionTags = $featurePermissionMap[$featureName];

                $featurePermissions = $permissions->whereIn('tag', $permissionTags);

                foreach ($featurePermissions as $permission) {
                    DB::table('feature_permissions')->insertOrIgnore([
                        'feature_id' => $feature->getAttribute('uuid'),
                        'permission_id' => $permission->getAttribute('uuid'),
                    ]);
                }
            }
        }
    }
}
