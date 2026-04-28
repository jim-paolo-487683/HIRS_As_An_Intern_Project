<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ApprovalChain;
use App\Models\Role;
use App\Models\ApprovalStep;

class ApprovalStepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Approval Step for supervisor role
        $approval_chain_leave_request = ApprovalChain::whereHas('feature', function ($query) {
            $query->where('tag', 'leave_requests');
        })->with('feature')
            ->first();

        $role_unit_supervisor = Role::where('tag', 'unit_supervisor')->first();
        // dd($approval_chain_leave_request->uuid);
        ApprovalStep::create([
            'approval_chain_id' => $approval_chain_leave_request->uuid,
            'role_id' => $role_unit_supervisor->uuid
        ]);

        // Approval Step for hr_head role
        $role_hr_head = Role::where('tag', 'hr_head')->first();
        // dd($role_hr_head);
        ApprovalStep::create([
            'approval_chain_id' => $approval_chain_leave_request->uuid,
            'role_id' => $role_hr_head->uuid
        ]);

        // Approval Step for super admin
        $role_super_admin = Role::where('tag', 'super_administrator')->first();
        // dd($role_super_admin);
        ApprovalStep::create([
            'approval_chain_id' => $approval_chain_leave_request->uuid,
            'role_id' => $role_super_admin->uuid
        ]);
    }
}
