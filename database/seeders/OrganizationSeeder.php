<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizations = [
            [
                'name' => 'HEXAT',
                'code' => 'HXT',
                'is_active' => 1,
            ],
            [
                'name' => 'BRIDGE',
                'code' => 'BRG',
                'is_active' => 1,
            ],
    
            [
                'name' => 'USI',
                'code' => 'USI',
                'is_active' => 1,
            ],
        ];

        foreach ($organizations as $orgData) {
            Organization::create($orgData);
        }

        $this->command->info('Organizations seeded successfully!');
    }
}
