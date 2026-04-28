<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Position;
use App\Models\SalaryGrade;
use App\Models\EmployeePosition;

class EmployeePositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employee = Employee::where('email', 'lloyd.collins@example.org')->first();

        // dd($employee);
        $position = Position::withoutGlobalScopes()->where('uuid', '56d33fef-b443-4cc6-a236-91d7597e4891')->first();

        // dd($position->name);

        $salary_grade = SalaryGrade::withoutGlobalScopes()->where('name', 'Grade 6 (Lead)')->first();

        // dd($salary_grade->min_salary);

        EmployeePosition::create([
            'employee_id' => $employee->uuid,
            'position_id' => $position->uuid,
            'salary_grade_id' => $salary_grade->uuid,
            'salary' => $salary_grade->min_salary,
            'salary_mode' => 'monthly',
            'hazard_pay' => 1000.99,
            'transpo_allowance' => 2000.99,
            'employment_status' => 'Full-Time',
            'is_primary' => 1, // First position assigned is the primary one
            'start_date' => now(),
            'end_date' => null, // Typically null for active employees
        ]);

        // $employee->positions()->syncWithoutDetaching([$position->uuid]);
        // dd($position->name);
    }
}
