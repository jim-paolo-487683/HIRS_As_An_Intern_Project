<?php

namespace Database\Seeders;

use App\Models\Shift;
use App\Models\Organization;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Get the Organization to link these shifts to
        $organization = Organization::where('code', 'USI')->first();

        // dd($organization);

        if (!$organization) {
            $this->command->error('No Organization found. Please seed organizations first!');
            return;
        }

        // 2. Define only the 'name' as per your migration
        $shiftNames = [
            'Regular Shift',
            'Night/Graveyard Shift',
            'Hybrid Shift',
            'Morning Part-Time Shift',
        ];

        foreach ($shiftNames as $name) {
            Shift::create([
                'organization_id' => $organization->uuid,
                'name'            => $name,
                // uuid, created_at, and updated_at are handled by the Model/Laravel
            ]);
        }

        $this->command->info('Shifts seeded successfully for: ' . $organization->name);
    }
}
