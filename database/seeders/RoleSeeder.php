<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'tag' => 'employee_self_service',
                'code' => 400,
                'name' => 'Employee Self Service',
            ],
            [
                'tag' => 'unit_supervisor',
                'code' => 500,
                'name' => 'Unit Supervisor',
            ],
            [
                'tag' => 'onboarding_officer',
                'code' => 600,
                'name' => 'Onboarding Officer',
            ],
            [
                'tag' => 'payroll_officer',
                'code' => 610,
                'name' => 'Payroll Officer',
            ],
            [
                'tag' => 'employee_relations_officer',
                'code' => 620,
                'name' => 'Employee Relations Officer',
            ],
            [
                'tag' => 'performance_evaluation_officer',
                'code' => 630,
                'name' => 'Performance Evaluation Officer',
            ],
            [
                'tag' => 'medical_officer',
                'code' => 640,
                'name' => 'Medical Officer',
            ],

            [
                'tag' => 'hr_manager',
                'code' => 700,
                'name' => 'HR Manager',
            ],
            [
                'tag' => 'hr_head',
                'code' => 800,
                'name' => 'HR Head',
            ],

            [
                'tag' => 'administrator',
                'code' => 900,
                'name' => 'Administrator',
            ],

            [
                'tag' => 'super_administrator',
                'code' => 1000,
                'name' => 'Super_Administrator',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['code' => $role['code']],
                $role
            );
        }
    }
}
