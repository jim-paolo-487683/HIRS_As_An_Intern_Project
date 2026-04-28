<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\OrganizationalUnit;
use App\Models\Feature;
use App\Models\User;
use App\Models\ApprovalChain;

class ApprovalChainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $feature = Feature::where('tag', 'leave_requests')->first();
        // dd($feature);
        $unit = OrganizationalUnit::withoutGlobalScopes()->where('code', 'WEB-DEV')->first();
        // dd($unit);

        $description = "This approval chain is for leave requests";

        $is_active = 1;

        $user = User::where('email', 'sylvester04@example.com')->first();

        ApprovalChain::create([
            'feature_id' => $feature->uuid,
            'unit_id' => $unit->uuid,
            'description' => $description,
            'is_active' => $is_active,
            'created_by' => $user->uuid,
            'updated_by' => $user->uuid
        ]);

    }
}
