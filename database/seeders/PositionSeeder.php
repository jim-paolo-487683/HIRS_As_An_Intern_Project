<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Position;
use App\Models\OrganizationalUnit;
use App\Models\Organization;
use Illuminate\Support\Str;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        // $organization = Organization::where('code', 'BRG')->first();
        // // dd($organization);

        // if (!$organization) {
        //     $this->command->error('No Organization found. Seed OrganizationSeeder first!');
        //     return;
        // }

        // // 2. Fetch all Units for this organization 
        // // IMPORTANT: Use withoutGlobalScopes() because there is no session in CLI
        // $units = OrganizationalUnit::withoutGlobalScopes()
        //     ->where('organization_id', $organization->uuid)
        //     ->get();

        // if ($units->isEmpty()) {
        //     $this->command->error('No Organizational Units found. Seed OrganizationalUnitSeeder first!');
        //     return;
        // }

        // // 3. Define position data (Removed 'code' to match your migration)
        // $positions = [
        //     // Engineering & Tech
        //     ['name' => 'Fullstack Developer', 'unit_name' => 'Development', 'slots' => 5],
        //     ['name' => 'QA Engineer',        'unit_name' => 'QA',          'slots' => 3],
        //     ['name' => 'Engineering Lead',   'unit_name' => 'Engineering', 'slots' => 1],

        //     // Human Resources
        //     ['name' => 'HR Manager',         'unit_name' => 'Human Resources', 'slots' => 1],
        //     ['name' => 'Technical Recruiter', 'unit_name' => 'Recruitment',     'slots' => 2],
        //     ['name' => 'L&D Specialist',     'unit_name' => 'Training',        'slots' => 2],

        //     // Finance & Payroll
        //     ['name' => 'Finance Controller', 'unit_name' => 'Finance', 'slots' => 1],
        //     ['name' => 'Payroll Clerk',      'unit_name' => 'Payroll', 'slots' => 3],
        // ];

        // foreach ($positions as $data) {
        //     // Find the matching Unit by name from our fetched collection
        //     $unit = $units->firstWhere('name', $data['unit_name']);

        //     if (!$unit) {
        //         $this->command->warn("Unit '{$data['unit_name']}' not found. Skipping position '{$data['name']}'.");
        //         continue;
        //     }

        //     // 4. Create the Position
        //     Position::create([
        //         'unit_id' => $unit->uuid,
        //         'name'    => $data['name'],
        //         'slots'   => $data['slots']
        //         // 'status' and 'code' removed as they aren't in your migration
        //     ]);
        // }

        // $bridge_org = Organization::where('code', 'BRG')->first();

        $unit = OrganizationalUnit::withoutGlobalScopes()
            ->where('code', 'ENG-FB')
            ->first();

        // dd($unit);

        Position::create([
            'unit_id' => $unit->uuid,
            'name' => 'Super Administrator',
            'slots' => 10,
        ]);  

        // dd($unit);

        $this->command->info('Positions seeded successfully.');
    }
}
