<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // 1. Fundamental Infrastructure
            // OrganizationSeeder::class,       // Must be first
            // OrganizationalUnitSeeder::class, // Depends on Organization
            // RoleSeeder::class,               // Independent

            // 2. Compensation & Logistics
            // ShiftSeeder::class,              // Depends on Organization/Unit
            // SalaryGradeSeeder::class,        // Depends on Organization
            // PositionSeeder::class,           // Depends on Unit

            // 3. Human Resources
            // EmployeeSeeder::class,           // Depends on Shifts, Positions, Grades

            // // 4. Access Control
            // UserSeeder::class,               // Depends on Employees, Roles, Units
        ]);
    }
}
