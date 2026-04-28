<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use Illuminate\Support\Str;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            ['organization_switcher', 'Organization Switcher', 'View Organizations'],
            // ['myrequest', 'My Request', 'Create and Manage Requests'],
            // ['myinfo', 'My Info', 'View Employee Details'],
            // ['myrequest', 'My Request', 'Create and Manage Requests'],
            // ['attendance', 'Attendance', 'Employee attendance tracking'],
            // ['accountability', 'Accountability', 'Employee accountability records'],

            // ['hiring_positions', 'Post Position', 'Job postings'],
            // ['applicants', 'Applicants', 'Job applicants management'],

            // ['assets', 'Assets', 'Company assets management'],
            // ['health_records', 'Health Records', 'Employee health information'],

            // ['incidents', 'Incidents', 'Incident reporting'],
            // ['leave_requests', 'Leave Requests', 'Employee leave requests'],

            // ['departments', 'Departments', 'Department setup'],
            // ['positions', 'Positions', 'Position setup'],
            // ['shifts', 'Shifts', 'Shift setup'],
            // ['companies', 'Companies', 'Company setup'],
            // ['users', 'Users', 'System user management'],
        ];

        foreach ($modules as [$code, $name, $desc]) {
            Module::firstOrCreate(
                ['code' => $code],
                [
                    'uuid' => Str::uuid(),
                    'name' => $name,
                    'description' => $desc,
                ]
            );
        }
    }
}
