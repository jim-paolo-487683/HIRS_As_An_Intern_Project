<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Organization;
use App\Models\OrganizationalUnit;
use Illuminate\Support\Str;

class OrganizationalUnitSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = Organization::all();

        if ($organizations->isEmpty()) {
            $this->command->error('No organizations found. Seed organizations first.');
            return;
        }

        foreach ($organizations as $organization) {
            $this->command->info("Seeding units for: {$organization->name}");

            // 1. Define the Structure
            $rootUnitsConfig = [
                ['name' => 'Human Resources', 'code' => 'HR', 'children' => ['Recruitment', 'Training']],
                ['name' => 'Engineering',     'code' => 'ENG', 'children' => ['Development', 'QA']],
                ['name' => 'Finance',         'code' => 'FIN', 'children' => ['Payroll']], // Total 5 units
            ];

            foreach ($rootUnitsConfig as $config) {
                // 2. Create Parent (Root)
                $parent = OrganizationalUnit::create([
                    'organization_id' => $organization->uuid,
                    'parent_id'       => null,
                    'type'            => 'department',
                    'name'            => $config['name'],
                    'code'            => $config['code'] . '-' . Str::upper(Str::random(2)),
                ]);

                // 3. Create Children
                if (isset($config['children'])) {
                    foreach ($config['children'] as $childName) {
                        OrganizationalUnit::create([
                            'organization_id' => $organization->uuid,
                            'parent_id'       => $parent->uuid,
                            'type'            => 'section',
                            'name'            => $childName,
                            'code'            => Str::upper(substr($childName, 0, 3)) . '-' . Str::upper(Str::random(2)),
                        ]);
                    }
                }
            }
        }

        $this->command->info('Organizational units seeded successfully for all organizations.');
    }
}
