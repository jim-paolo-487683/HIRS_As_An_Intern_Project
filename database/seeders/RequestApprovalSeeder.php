<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\LeaveRequest;
use App\Models\User;

class RequestApprovalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leave_request = LeaveRequest::where('employee_id', '019c0837-17b4-7360-aac5-8dae720c19cd')->first();
        // dd($leave_request);
        $user = User::where('email', 'chester07@example.com')->first();
        // dd($user->name);
        $leave_request->approvals()->create([
            'approved_by' => $user->uuid,
            'approval_date' => now(),
            'approval_sign' => 'Signed'
        ]);
    }
}
