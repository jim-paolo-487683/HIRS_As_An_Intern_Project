<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Shift;
use App\Models\SalaryGrade;
use App\Models\Organization;
use App\Models\Position;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        // // 1. Fetch the second organization (Sibling Company)
        // $org = Organization::skip(1)->first();

        // if (!$org) {
        //     $this->command->error("❌ [Organization] Not found.");
        //     return;
        // }

        // Get the Org Code (assuming you have a 'code' column, otherwise use a fallback)
        // $orgCode = $org->code ?? strtoupper(substr($org->name, 0, 3));

        // // 2. Fetch Units to bridge the Positions
        // $units = OrganizationalUnit::withoutGlobalScopes()
        //     ->where('organization_id', $org->uuid)
        //     ->get();
        // $unitUuids = $units->pluck('uuid');

        // 3. Fetch Dependencies
        // $availableShifts = Shift::withoutGlobalScopes()->where('organization_id', $org->uuid)->get();
        // $availableGrades = SalaryGrade::withoutGlobalScopes()->where('organization_id', $org->uuid)->get();
        // $availablePositions = Position::withoutGlobalScopes()->whereIn('unit_id', $unitUuids)->get();

        // if ($availableShifts->isEmpty() || $availableGrades->isEmpty() || $availablePositions->isEmpty()) {
        //     $this->command->error("❌ Cannot seed Employees for: {$org->name} due to missing dependencies.");
        //     return;
        // }

        // $employeesData = [
        //     ['first_name' => 'Scott',  'last_name' => 'Styles',    'email' => 'styles@example.com'],
        //     ['first_name' => 'Alice',  'last_name' => 'Smith',     'email' => 'alice@example.com'],
        //     ['first_name' => 'Bob',    'last_name' => 'Johnson',   'email' => 'bob@example.com'],
        //     ['first_name' => 'Carol',  'last_name' => 'Davis',     'email' => 'carol@example.com'],
        //     ['first_name' => 'David',  'last_name' => 'Miller',    'email' => 'david@example.com'],
        // ];

        // Sequence logic
        // $year = date('Y');
        // $sequence = 1;

        // foreach ($employeesData as $data) {
        //     $position = $availablePositions->random();
        //     $salaryGrade = $availableGrades->random();
        //     $shift = $availableShifts->where('organizational_unit_id', $position->unit_id)->first()
        //         ?? $availableShifts->random();

        //     // Format: BRIDGE-2026-00001
        //     $generatedId = sprintf("%s-%s-%05d", $orgCode, $year, $sequence++);

        //     // Use forceCreate or simply provide employee_id 
        //     // The Observer should have 'if (!$employee->employee_id)' to prevent overwriting this
        //     $employee = Employee::create([
        //         'uuid'           => (string) Str::uuid(),
        //         'employee_id'    => $generatedId, // NEW COLUMN
        //         'first_name'     => $data['first_name'],
        //         'last_name'      => $data['last_name'],
        //         'email'          => $data['email'],
        //         'date_of_birth'  => '1990-01-01',
        //         'address'        => 'Tagum City, Davao Region',
        //         'hire_date'      => now()->subDays(rand(1, 365))->format('Y-m-d'),
        //         'status'         => 'active', // LOWERCASE to match Enum
        //         'shift_id'       => $shift->uuid,
        //     ]);

        //     // Attach Position
        //     $employee->positions()->attach($position->uuid, [
        //         'uuid'            => (string) Str::uuid(),
        //         'salary_grade_id' => $salaryGrade->uuid,
        //         'salary'          => rand($salaryGrade->min_salary, $salaryGrade->max_salary),
        //         'employment_type' => 'Full-time',
        //         'is_primary'      => true,
        //         'start_date'      => $employee->hire_date,
        //         'created_at'      => now(),
        //         'updated_at'      => now(),
        //     ]);
        // }

        // $this->command->info("✅ Seeded " . count($employeesData) . " employees for {$org->name}.");
        // $this->command->info("✅ Successfully seeded " . count($employeesData) . " employees for {$org->name}.");
        // // $this->command->info("Success: Seeded " . count($employeesData) . " employees linked to Shifts and Salary Grades.");
        Employee::factory()->count(5)->create();

        
    }
}
