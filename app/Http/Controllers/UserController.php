<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Employee;
use App\Models\Role;
use App\Models\OrganizationalUnit;
use App\Models\User;
use App\Models\Module;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $activeOrgId = session('active_organization_id');

        // dd($activeOrgId);

        if (!$activeOrgId) {
            abort(403, 'Please select an organization first.');
        }

        $search = $request->input('search');

        // 1. Employees: Filter by Shift Org AND exclude existing Users
        // $employees = Employee::whereHas('shift', function ($query) use ($activeOrgId) {
        //     $query->where('organization_id', $activeOrgId);
        // })
        //     // 🛡️ FIX: Force Eloquent to match UUID to employee_id, not integer ID
        //     ->whereDoesntHave('user', function ($query) {
        //         $query->whereNotNull('employee_id');
        //     })->with([
        //     'positions:uuid,name,unit_id', // Get position details
        //     'positions.unit:uuid,name'     // Get the unit name for the position
        // ])
        //     ->select('uuid', 'first_name', 'last_name', 'email')
        //     ->get();

        $employees = Employee::whereHas('shift', function ($query) use ($activeOrgId) {
            $query->where('organization_id', $activeOrgId);
        })
            ->whereDoesntHave('user', function ($query) {
                $query->whereNotNull('employee_id');
            })
            ->with([
                'positions:uuid,name,unit_id',
                'positions.unit:uuid,name'
            ])
            ->select('uuid', 'first_name', 'last_name', 'email')
            ->get();

        // dd($employees);

        // 2. Users: Filter strictly by the Ternary Path (User -> Unit -> Org)
        $users = User::with([
            'employee:uuid,first_name,last_name,status',
            'roles:uuid,name,code'
        ])
            ->whereIn('uuid', function ($query) use ($activeOrgId) {
                $query->select('user_role_unit.user_id')
                    ->from('user_role_unit')
                    ->join(
                        'organizational_units',
                        'user_role_unit.unit_id',
                        '=',
                        'organizational_units.uuid'
                    )
                    ->where('organizational_units.organization_id', $activeOrgId);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                            $employeeQuery->where('first_name', 'like', "%{$search}%")
                                ->orWhere('last_name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('roles', function ($roleQuery) use ($search) {
                            $roleQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(function ($user) {

                // remove duplicate roles by uuid
                $user->setRelation(
                    'roles',
                    $user->roles
                        ->unique('uuid')
                        ->values()
                );

                return $user;
            }); // Important: preserves query parameters

        // 3. Units & Roles for the Frontend
        // $units = OrganizationalUnit::withoutGlobalScopes()->get(['uuid', 'name', 'type']);
        $units = OrganizationalUnit::withoutGlobalScopes()
            ->with([
                'organization:uuid,name'
            ])
            ->get([
                'uuid',
                'name',
                'type',
                'organization_id',
            ]);

        $roles = Role::all(['uuid', 'name', 'code']);

        return Inertia::render('Users', [
            'users'     => $users,
            'employees' => $employees,
            'units'     => $units,
            'roles'     => $roles,
            'filters'   => [
                'search' => $search,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id'      => ['required', 'uuid', 'exists:employees,uuid'],
            'email'            => ['required', 'email', 'unique:users,email'],
            'password'         => ['required', 'string', 'min:12'],
            'assignments'      => ['required', 'array', 'min:1'],
            'assignments.*.role_id' => ['required', 'uuid', 'exists:roles,uuid'],
            'assignments.*.unit_ids' => ['required', 'array', 'min:1'],
            'assignments.*.unit_ids.*' => ['required', 'uuid', 'exists:organizational_units,uuid'],
        ]);

        DB::beginTransaction();

        try {
            // 1. Resolve Employee
            $employee = Employee::where('uuid', $validated['employee_id'])->firstOrFail();
            $name = $employee->first_name . ' ' . $employee->last_name;

            // 2. Create User
            $user = User::create([
                'employee_id' => $employee->uuid,
                'name'        => $name,
                'email'       => $validated['email'],
                'password'    => Hash::make($validated['password']),
            ]);

            // 3. Process Ternary Assignments
            $assignmentData = collect($validated['assignments'])
                ->flatMap(function ($assignment) use ($user) {

                    return collect($assignment['unit_ids'])->map(function ($unitId) use ($assignment, $user) {
                        return [
                            'user_id'    => $user->uuid,
                            'role_id'    => $assignment['role_id'],
                            'unit_id'    => $unitId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    });
                })
                ->values()
                ->toArray();

            // dd($assignmentData);

            // Bulk insert into the ternary pivot
            DB::table('user_role_unit')->insert($assignmentData);

            DB::commit();

            return redirect()->route('users')->with('success', "User created with " . count($assignmentData) . " assignments.");
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Ternary User Creation Failed', [
                'error' => $e->getMessage(),
                'payload' => $request->except('password')
            ]);

            return back()->withErrors(['error' => 'Could not create user: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(User $user)
    {
        $user->delete();


        return redirect()->back()->with('message', 'User Deleted Successfully');
    }

    // public function index(Request $request)
    // {
    //     $activeOrgId = session('active_organization_id');

    //     // dd($activeOrgId);

    //     if (!$activeOrgId) {
    //         abort(403, 'Please select an organization first.');
    //     }

    //     // 1. Employees: Filter by Shift Org AND exclude existing Users
    //     $employees = Employee::whereHas('shift', function ($query) use ($activeOrgId) {
    //         $query->where('organization_id', $activeOrgId);
    //     })
    //         // 🛡️ FIX: Force Eloquent to match UUID to employee_id, not integer ID
    //         ->whereDoesntHave('user', function ($query) {
    //             $query->whereNotNull('employee_id');
    //         })->with([
    //             'positions:uuid,name,unit_id', // Get position details
    //             'positions.unit:uuid,name'     // Get the unit name for the position
    //         ])
    //         ->select('uuid', 'first_name', 'last_name', 'email')
    //         ->get();

    //     // 2. Users: Filter strictly by the Ternary Path (User -> Unit -> Org)
    //     $users = User::with([
    //         'employee:uuid,first_name,last_name,status',
    //         'roles:uuid,name,code'
    //     ])
    //         ->whereIn('uuid', function ($query) use ($activeOrgId) {
    //             $query->select('user_role_unit.user_id')
    //                 ->from('user_role_unit')
    //                 ->join('organizational_units', 'user_role_unit.unit_id', '=', 'organizational_units.uuid')
    //                 ->where('organizational_units.organization_id', $activeOrgId);
    //         })
    //         ->latest()
    //         ->paginate(10);

    //     // 3. Units & Roles for the Frontend
    //     $units = OrganizationalUnit::where('organization_id', $activeOrgId)->get(['uuid', 'name', 'type']);
    //     $roles = Role::all(['uuid', 'name', 'code']);

    //     return Inertia::render('Users', [
    //         'users'     => $users,
    //         'employees' => $employees,
    //         'units'     => $units,
    //         'roles'     => $roles,
    //     ]);
    // }

    // public function updateRoles(Request $request, User $user)
    // {
    //     $validated = $request->validate([
    //         'roles' => ['array'],
    //         'roles.*' => ['uuid', 'exists:roles,uuid'],
    //     ]);

    //     $user->roles()->sync($validated['roles']);

    //     return back()->with('success', 'Roles updated successfully.');
    // }

    // public function deactivate(User $user)
    // {
    //     $user->update(['is_active' => false]);

    //     return back()->with('success', 'User access disabled.');
    // }
}
