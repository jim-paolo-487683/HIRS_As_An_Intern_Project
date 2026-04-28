<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Organization;
use App\Models\OrganizationalUnit; // Ensure this model exists
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void

    {
        //     // 1. Fetch Orgs and units (Bypass scopes to see everything during seed)
        //     $orgs = Organization::with(['units' => function ($query) {
        //         $query->withoutGlobalScopes();
        //     }])->get();

        //     // 2. Fetch Roles
        //     $essRole = Role::where('code', 'employee_self_service')->first();
        //     $itRole = Role::where('code', 'it')->first();
        //     $specialistRoles = Role::whereNotIn('code', ['employee_self_service', 'it'])->get();

        //     if ($orgs->isEmpty() || !$essRole || !$itRole) {
        //         $this->command->error("Seeding failed: Missing Organizations, Units, or Roles.");
        //         return;
        //     }

        //     // Get employees who don't have a user account yet
        //     $employees = Employee::whereDoesntHave('user')->get();

        //     foreach ($employees as $index => $employee) {
        //         // Assign this user to ONE specific organization (round-robin)
        //         $targetOrg = $orgs[$index % $orgs->count()];

        //         // Create the User (Identity Only)
        //         $user = User::firstOrCreate(
        //             ['email' => $employee->email],
        //             [
        //                 'uuid' => (string) Str::uuid(),
        //                 'employee_id' => $employee->uuid,
        //                 'name' => "{$employee->first_name} {$employee->last_name}",
        //                 'password' => Hash::make('password123'),
        //                 'email_verified_at' => now(),
        //                 // NOTE: active_organization_id column is NOT used here
        //             ]
        //         );

        //         // 3. Link User to Organization THROUGH Units (Ternary Table)
        //         // We get units belonging ONLY to the target organization
        //         $units = $targetOrg->units;

        //         if ($units->isNotEmpty()) {
        //             if ($index === 0) {
        //                 // GLOBAL IT USER: Assigned to ALL units within their ONE assigned Org
        //                 foreach ($units as $unit) {
        //                     $this->assign($user->uuid, $itRole->uuid, $unit->uuid);
        //                     $this->assign($user->uuid, $essRole->uuid, $unit->uuid);
        //                 }
        //                 $this->command->info("✔ IT User [{$user->email}] linked to all units in Org: {$targetOrg->name}");
        //             } else {
        //                 // REGULAR USER: Linked to the first unit of their assigned Org
        //                 $assignedRole = $specialistRoles->isEmpty()
        //                     ? $essRole
        //                     : $specialistRoles[($index - 1) % $specialistRoles->count()];

        //                 $unit = $units->first();
        //                 $this->assign($user->uuid, $assignedRole->uuid, $unit->uuid);
        //                 $this->assign($user->uuid, $essRole->uuid, $unit->uuid);

        //                 $this->command->line("✔ User [{$user->email}] linked to Unit [{$unit->name}] in Org: {$targetOrg->name}");
        //             }
        //         } else {
        //             $this->command->warn("⚠ Org [{$targetOrg->name}] has no units. User [{$user->email}] created with no assignments.");
        //         }
        //     }
        // }

        // /**
        //  * Helper to populate the ternary pivot table
        //  */
        // private function assign($userId, $roleId, $unitId)
        // {
        //     DB::table('user_role_unit')->updateOrInsert([
        //         'user_id' => $userId,
        //         'role_id' => $roleId,
        //         'unit_id' => $unitId,
        //     ], [
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ]);
        ///////////////////////////////////////////////////////////////////
        // 1. Get ONE role
        $role = Role::where('tag', 'super_administrator')->first();
        // dd($role->name);
        // 2. Get employee
        $employee = Employee::where('email', 'kkreiger@example.com')->first();
        // dd($employee->first_name);
        // 3. Get ALL units (ignore global scopes)
        $units = OrganizationalUnit::withoutGlobalScopes()->get();
        // dd($units);
        // 3. Get single unit (ignore global scopes)
        // $unit = OrganizationalUnit::where('code', 'STAT-99')->withoutGlobalScopes()->first();
        // dd($unit->name);
        // $user = User::where('email', 'kkreiger@example.com')->first();
        // dd($user->roles);

        // $units = OrganizationalUnit::withoutGlobalScopes()->get();
        // dd($units);

        // if (!$role || !$employee || $units->isEmpty()) {
        //     $this->command->error('Missing role, employee, or units');
        //     return;
        // }

        // 4. Create ONE user
        $user = User::firstOrCreate(
            ['email' => $employee->email],
            [
                'employee_id' => $employee->uuid,
                'name' => $employee->first_name . ' ' . $employee->last_name,
                'password' => 'password123',
            ]
        );
        
        // 5. Assign role to ALL units
        foreach ($units as $unit) {
            DB::table('user_role_unit')->updateOrInsert(
                [
                    'user_id' => $user->uuid,
                    'role_id' => $role->uuid,
                    'unit_id' => $unit->uuid,
                ],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
        
        // Single unit assign
        // Choose unit to be assign
            // DB::table('user_role_unit')->updateOrInsert(
            //     [
            //         'user_id' => $user->uuid,
            //         'role_id' => $role->uuid,
            //         'unit_id' => $unit->uuid,
            //     ]
            // );

        $this->command->info(
            "User [{$user->email}] assigned role [{$role->tag}] to ALL units successfully."
        );
    }
}
