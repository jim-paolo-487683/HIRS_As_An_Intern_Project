<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Feature;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $features = [
            [
                'tag' => 'my_info',
                'name' => 'My Info',
            ],
            [
                'tag' => 'my_requests',
                'name' => 'My Requests',
            ],
            [
                'tag' => 'dashboard',
                'name' => 'Dashboard',
            ],
            [
                'tag' => 'employees',
                'name' => 'Employees',
            ],
            [
                'tag' => 'attendance',
                'name' => 'Attendance',
            ],
            [
                'tag' => 'accountability',
                'name' => 'Accountability',
            ],
            [
                'tag' => '201_files',
                'name' => '201 Files',
            ],
            [
                'tag' => 'hiring',
                'name' => 'Hiring',
            ],
            [
                'tag' => 'health_records',
                'name' => 'Health Records',
            ],
            [
                'tag' => 'approval_requests',
                'name' => 'Approval Requests',
            ],
            [
                'tag' => 'applicants',
                'name' => 'Applicants',
            ],
            [
                'tag' => 'leave_requests',
                'name' => 'Leave Requests',
            ],
            [
                'tag' => 'over_time_requests',
                'name' => 'Overtime Requests',
            ],
            [
                'tag' => 'cash_advance_requests',
                'name' => 'Cash Advance Requests',
            ],
            [
                'tag' => 'incidents',
                'name' => 'Incidents',
            ],
            [
                'tag' => 'positions',
                'name' => 'Positions',
            ],
            [
                'name' => 'Approval Chains',
                'tag' => 'approval_chains',
            ],
            [
                'tag' => 'assets',
                'name' => 'Assets',
            ],
            [
                'tag' => 'shifts',
                'name' => 'Shifts',
            ],
            [
                'tag' => 'salary_grades',
                'name' => 'Salary Grades',
            ],
            [
                'name' => 'Organizational Chart',
                'tag' => 'organizational_chart',
            ],
            [
                'name' => 'Roles',
                'tag' => 'roles',
            ],
            [
                'tag' => 'users',
                'name' => 'Users',
            ],
            [
                'tag' => 'company_switcher',
                'name' => 'Company Switcher',
            ],
        ];

        foreach ($features as $feature) {
            Feature::updateOrCreate(
                ['tag' => $feature['tag']],
                $feature
            );
        }
    }
}
