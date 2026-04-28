<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Leave;

class LeaveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leave = new Leave();

        $leave->create([
            'employee_uuid' => '4e3bf3a6-a0da-4102-93c1-2d89b4f0f877',
            'position' => 'Supervisor',
            'type_of_leave' => 'Annual Leave',
            'purpose_of_leave' => 'I need to leave',
            'date_filled' => '2025-12-01',
            'start_date' => '2025-12-04',
            'end_date' => '2025-12-07',
            'status' => 'Approved'
        ]);

        $leave->create([
            'employee_uuid' => '4e3bf3a6-a0da-4102-93c1-2d89b4f0f877',
            'position' => 'Supervisor',
            'type_of_leave' => 'Sick Leave',
            'purpose_of_leave' => 'I need to rest',
            'date_filled' => '2025-12-09',
            'start_date' => '2025-12-09',
            'end_date' => '2025-12-11',
            'status' => 'Approved'
        ]);

        $leave->create([
            'employee_uuid' => '4e3bf3a6-a0da-4102-93c1-2d89b4f0f877',
            'position' => 'Supervisor',
            'type_of_leave' => 'Military Leave',
            'purpose_of_leave' => 'I need to serve my country',
            'date_filled' => '2025-12-09',
            'start_date' => '2025-12-14',
            'end_date' => '2025-12-18',
            'status' => 'Approved'
        ]);
    }
}
