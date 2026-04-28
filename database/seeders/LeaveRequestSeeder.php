<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Employee;
use App\Models\TypeOfLeave;
use App\Models\LeaveRequest;
use App\Models\ApprovalChain;


class LeaveRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employee = Employee::where('email', 'qkulas@example.com')->first();
        // dd($employee);
        $type_of_leave = TypeOfLeave::where('tag', 'sick_leave')->first();
        // dd($type_of_leave);

        $approval_chain = ApprovalChain::where('description', 'This approval chain is for leave requests')->first();
        // dd($approval_chain);
        LeaveRequest::create([
            'employee_id' => $employee->uuid,
            'approval_chain_id' => $approval_chain->uuid,
            'type_of_leave_id' => $type_of_leave->uuid,
            'purpose_of_leave' => "I'm having a fever",
            'start_date' => '2026-02-01',
            'end_date' => '2026-02-10',
            'date_filed' => '2026-01-30'
        ]);
    }
}
