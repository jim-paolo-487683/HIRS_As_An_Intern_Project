<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\SalaryGrade;
use Illuminate\Database\Seeder;

class SalaryGradeSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Get the specific organization
        $organization = Organization::where('code', 'USI')->first();

        // dd($organization);

        if (!$organization) {
            $this->command->warn('No organization found at index 1.');
            return;
        }

        // 2. Define ranges instead of a single amount
        // min = Floor, mid = Market Rate, max = Ceiling
        $salaryGrades = [
            ['name' => 'Grade 1 (Entry)',      'min' => 20000, 'mid' => 22500, 'max' => 25000],
            ['name' => 'Grade 2 (Junior)',     'min' => 26000, 'mid' => 30500, 'max' => 35000],
            ['name' => 'Grade 3 (Associate)',  'min' => 36000, 'mid' => 43000, 'max' => 50000],
            ['name' => 'Grade 4 (Mid)',        'min' => 51000, 'mid' => 63000, 'max' => 75000],
            ['name' => 'Grade 5 (Senior)',     'min' => 76000, 'mid' => 88000, 'max' => 100000],
            ['name' => 'Grade 6 (Lead)',       'min' => 101000, 'mid' => 113000, 'max' => 125000],
            ['name' => 'Grade 7 (Manager)',    'min' => 126000, 'mid' => 138000, 'max' => 150000],
            ['name' => 'Grade 8 (Director)',   'min' => 170000, 'mid' => 185000, 'max' => 200000],
            ['name' => 'Grade 9 (Executive)',  'min' => 250000, 'mid' => 275000, 'max' => 300000],
        ];

        foreach ($salaryGrades as $grade) {
            SalaryGrade::create([
                'organization_id' => $organization->uuid,
                'name'            => $grade['name'],
                'min_salary'      => $grade['min'],
                'mid_salary'      => $grade['mid'],
                'max_salary'      => $grade['max'],
                'currency'        => 'PHP',
              
            ]);
        }

        $this->command->info("Created " . count($salaryGrades) . " range-based salary grades for: {$organization->name}");
    }
}
