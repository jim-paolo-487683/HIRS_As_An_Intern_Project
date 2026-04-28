<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Asset;
use App\Models\OrganizationalUnit;
use Illuminate\Support\Str;
class AssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use withoutGlobalScopes for the same reason as your PositionSeeder
        $units = OrganizationalUnit::withoutGlobalScopes()->where('code', 'WEB-DEV-99')->first();

        if ($units->isEmpty()) {
            $this->command->error('No Units found. Seed OrganizationalUnitSeeder first!');
            return;
        }

        foreach ($units as $unit) {
            // Define assets based on the unit type
            $assetTemplates = $this->getTemplatesForUnit($unit->name);

            foreach ($assetTemplates as $template) {
                // If it's an electronic item, create individual serialized records
                if ($template['type'] === 'serialized') {
                    for ($i = 0; $i < 3; $i++) {
                        Asset::create([
                            'uuid' => (string) Str::uuid(),
                            'unit_id' => $unit->uuid,
                            'name' => $template['name'],
                            'category' => $template['category'],
                            'serial_no' => strtoupper(Str::random(10)),
                            'asset_tag' => 'TAG-' . rand(10000, 99999),
                            'status' => 'available',
                            'condition' => 'new',
                            'quantity' => 1,
                        ]);
                    }
                } else {
                    // If it's PPE/Bulk, create one record with high quantity
                    Asset::create([
                        'uuid' => (string) Str::uuid(),
                        'unit_id' => $unit->uuid,
                        'name' => $template['name'],
                        'category' => $template['category'],
                        'status' => 'available',
                        'condition' => 'new',
                        'quantity' => 50,
                    ]);
                }
            }
        }
    }

    private function getTemplatesForUnit(string $unitName): array
    {
        // Logic to provide specific gear based on the department name
        return match ($unitName) {
            'Development', 'QA', 'Engineering' => [
                ['name' => 'MacBook Pro M3', 'category' => 'Electronics', 'type' => 'serialized'],
                ['name' => 'Dell 27" Monitor', 'category' => 'Electronics', 'type' => 'serialized'],
            ],
            'Human Resources', 'Recruitment', 'Finance' => [
                ['name' => 'HP Laptop G9', 'category' => 'Electronics', 'type' => 'serialized'],
                ['name' => 'Ergonomic Chair', 'category' => 'Furniture', 'type' => 'bulk'],
            ],
            default => [
                ['name' => 'Standard Workstation', 'category' => 'Electronics', 'type' => 'serialized'],
                ['name' => 'Safety Vest', 'category' => 'PPE', 'type' => 'bulk'],
            ],
        };
    }
}
