<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\TypeOfLeave;

class TypeOfLeaveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // specific realistic leave types
        $leaves = [
            [
                'name' => 'Vacation Leave',
                'description' => 'Paid time off for personal leisure or rest.',
                'tag' => 'vacation_leave',
                'number_of_day_allowed' => 15,
            ],
            [
                'name' => 'Sick Leave',
                'description' => 'Time off due to illness or medical appointments.',
                'tag' => 'sick_leave',
                'number_of_day_allowed' => 12,
            ],
            [
                'name' => 'Emergency Leave',
                'description' => 'Unforeseen circumstances requiring immediate attention.',
                'tag' => 'emergency_leave',
                'number_of_day_allowed' => 3,
            ],
            [
                'name' => 'Maternity Leave',
                'description' => 'Leave for expectant or new mothers.',
                'tag' => 'maternity_leave',
                'number_of_day_allowed' => 105, // Adjusted for common statutory standards
            ],
            [
                'name' => 'Paternity Leave',
                'description' => 'Leave for new fathers.',
                'tag' => 'paternity_leave',
                'number_of_day_allowed' => 7,
            ],
        ];

        foreach ($leaves as $leave) {
            TypeOfLeave::create([
                'name' => $leave['name'],
                'description' => $leave['description'],
                'tag' => $leave['tag'],
                'number_of_day_allowed' => $leave['number_of_day_allowed'],
            ]);
        }
    }
}
