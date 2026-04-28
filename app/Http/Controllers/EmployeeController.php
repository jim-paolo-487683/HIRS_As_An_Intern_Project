<?php

namespace App\Http\Controllers;

use App\Models\SalaryGrade;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Shift;
use App\Models\Asset;
use App\Models\AssetAssignment;   // <-- Add this
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {

        $search = $request->input('search');

        $employees = Employee::with(
            'shift',
            'positions:uuid,name,unit_id', // Get position details
            'positions.unit:uuid,name'     // Get the unit name for the position
        )

            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('middle_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('employee_id', 'like', "%{$search}%");
                });
            })

            ->latest()
            ->paginate(10)
            ->withQueryString();

        $positions = Position::where('slots', '>', 0)->select('id', 'uuid', 'name', 'slots')->get();

        return Inertia::render('Employee', [

            'employees' => $employees,
            'positions' => $positions,
            'filters' => [
                'search' => $search,
            ],

        ]);
    }

    public function create()
    {
        $positions = Position::where('slots', '>', 0)->select('id', 'uuid', 'unit_id', 'name', 'slots', 'is_fs')->get();
        // dd($positions);
        $salarygrades = SalaryGrade::select('id', 'uuid', 'organization_id', 'name', 'min_salary', 'max_salary')->get();
        // dd($salarygrades);
        $shifts = Shift::select('id', 'uuid', 'organization_id', 'name')->get();

        $assets = Asset::where('status', '=', 'available')->select('id', 'uuid', 'unit_id', 'name',)->get();

        return Inertia::render('employees/CreateEmployee', [

            'positions'   => $positions,
            'salarygrades'   => $salarygrades,
            'shifts'      => $shifts,
            'assets'      => $assets,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // ========================
            // Personal Information
            // ========================
            'first_name'       => 'required|string|max:255',
            'nick_name'       => 'nullable|string|max:255',
            'middle_name'      => 'nullable|string|max:255',
            'last_name'        => 'required|string|max:255',
            'suffix'       => 'nullable|string|max:255',
            'date_of_birth'    => 'required|date',
            'address'          => 'required|string|max:255',
            'civil_status'     => 'nullable|string|max:50',
            'blood_type'       => 'nullable|string|max:5',
            'height'           => 'nullable|numeric',
            'weight'           => 'nullable|numeric',
            'gender'           => 'nullable|string|max:10',
            'religion'         => 'nullable|string|max:50',
            'email'            => 'required|email|max:255|unique:employees,email',
            'contact_number'   => 'required|string|max:20',

            // ========================
            // Employment
            // ========================
            'shift_id'         => 'required|uuid|exists:shifts,uuid',
            'hire_date'    => 'required|date',
            'status' => 'required|in:active,on_leave,awol,suspended,resigned,terminated,archived',

            'assignments'                          => 'required|array|min:1',
            'assignments.*.position_id'            => 'required|uuid|exists:positions,uuid',
            'assignments.*.salary_grade_id'        => 'required|uuid|exists:salary_grades,uuid',
            'assignments.*.salary'                 => 'required|numeric|min:0',
            'assignments.*.salary_mode'        => 'required|string|max:50',
            'assignments.*.employment_status'        => 'required|string|max:50',
            'assignments.*.hazard_pay'         => 'nullable|numeric|min:0',
            'assignments.*.transpo_allowance'  => 'nullable|numeric|min:0',
            'assignments.*.is_primary'             => 'required|boolean',
            'assignments.*.start_date'              => 'nullable|date',
            'assignments.*.end_date'              => 'nullable|date',



            // NEW: Asset Validation (Array of UUIDs)
            'assignments.*.asset_ids'         => 'nullable|array',
            'assignments.*.asset_ids.*'       => 'exists:assets,uuid', // Check if asset exists
            // ========================
            // Onboarding Requirements
            // ========================


            'bio_data'              => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'birth_certificate'     => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'cedula'                => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'medical_certificate'   => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'nbi_clearance'         => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'police_clearance'      => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'barangay_clearance'    => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'transcript_of_records' => 'nullable|file|mimes:pdf,jpg,png|max:2048',



            'sss_no'        => 'nullable|string|max:20',
            'philhealth_no' => 'nullable|string|max:20',
            'pagibig_no'    => 'nullable|string|max:20',
            'tin_no'        => 'nullable|string|max:20',

            // ========================
            // Emergency Information
            // ========================
            'emergency_name'         => 'nullable|string|max:255',
            'emergency_relation'     => 'nullable|string|max:50',
            'emergency_contact'      => 'nullable|string|max:20',
            'emergency_contact'  => 'nullable|string|max:20',
            'emergency_address'      => 'nullable|string|max:255',

            // ========================
            // Background Information
            // ========================
            'father_name'       => 'nullable|string|max:255',
            'father_contact'    => 'nullable|string|max:20',
            'father_address'    => 'nullable|string|max:255',
            'mother_name'       => 'nullable|string|max:255',
            'mother_contact'    => 'nullable|string|max:20',
            'mother_address'    => 'nullable|string|max:255',
            'spouse_name'       => 'nullable|string|max:255',
            'spouse_contact'    => 'nullable|string|max:20',
            'spouse_address'    => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();

        try {
            /**
             * Employee numbering — EXACT seeder logic
             */


            // ---------------------------------------------------------
            // A. Create Employee
            // ---------------------------------------------------------
            // The Model's boot() method handles uuid, numbers, and display_id.
            // Eloquent ignores extra fields in $validated (like assignments) automatically.
            $employee = Employee::create($validated);

            // ---------------------------------------------------------
            // B. Create Statutory Info
            // ---------------------------------------------------------
            // "create" automatically sets employee_id = $employee->uuid
            $employee->statutory_info()->create($validated);


            // Employee ↔ Position pivot
            foreach ($validated['assignments'] as $assignment) {

                // 1. Attach Position
                $employee->positions()->attach($assignment['position_id'], [
                    'salary_grade_id'   => $assignment['salary_grade_id'],
                    'salary'            => $assignment['salary'],
                    'salary_mode'       => $assignment['salary_mode'],
                    'employment_status' => $assignment['employment_status'],
                    'hazard_pay'        => $assignment['hazard_pay'] ?? 0,
                    'transpo_allowance' => $assignment['transpo_allowance'] ?? 0,
                    'is_primary'        => $assignment['is_primary'],
                    'start_date'        => $assignment['start_date'],
                    'end_date'          => $assignment['end_date'],
                ]);

                // 2. Decrement Slots
                Position::where('uuid', $assignment['position_id'])
                    ->where('slots', '>', 0)
                    ->decrement('slots');

                // 3. ENTERPRISE ASSET ASSIGNMENT (Logic Fixed)
                // MAKE SURE your frontend sends the key 'asset_uuids' (plural)
                if (!empty($assignment['asset_ids'])) {

                    // Inside your foreach ($validated['assignments'] as $assignment) loop

                    // 1. HANDLE REMOVALS: If an asset was unselected in the UI, return it to the warehouse
                    AssetAssignment::where('employee_id', $employee->uuid)
                        ->where('position_id', $assignment['position_id'])
                        ->whereNotIn('asset_id', $assignment['asset_ids'] ?? []) // Assets no longer in the list
                        ->whereNull('returned_at')
                        ->get()
                        ->each(function ($oldAssignment) {
                            $oldAssignment->update([
                                'returned_at' => now(),
                                'remarks' => 'Auto-returned during assignment update'
                            ]);

                            // Make the physical asset available again
                            Asset::where('uuid', $oldAssignment->asset_id)->update(['status' => 'available']);
                        });

                    // 2. HANDLE ADDITIONS: Loop through the IDs sent from the frontend
                    foreach ($assignment['asset_ids'] as $assetUuid) {

                        // Check if this exact asset is already assigned to this role (prevent duplicates)
                        $isAlreadyThere = AssetAssignment::where('asset_id', $assetUuid)
                            ->where('employee_id', $employee->uuid)
                            ->where('position_id', $assignment['position_id'])
                            ->whereNull('returned_at')
                            ->exists();

                        if ($isAlreadyThere) {
                            continue;
                        }

                        // Strict check: Only grab the asset if it's currently available
                        $asset = Asset::where('uuid', $assetUuid)
                            ->where('status', 'available')
                            ->first();

                        if ($asset) {
                            AssetAssignment::create([
                                'asset_id'      => $asset->uuid,
                                'employee_id'   => $employee->uuid,
                                'position_id'   => $assignment['position_id'],
                                'assigned_at'   => now(),
                                'condition_out' => $asset->condition ?? 'good',
                                'issuer_id'     => Auth::user()?->uuid,
                                'remarks'       => "Issued for position: " . $assignment['position_id'],
                            ]);

                            // Mark as taken
                            $asset->update(['status' => 'assigned']);
                        } else {
                            Log::warning("Asset $assetUuid could not be assigned to {$employee->uuid} (Unavailable or not found).");
                        }
                    }
                }
            } // <--- CLOSE THE FOREACH HERE

            // ---------------------------------------------------------
            // D. Handle File Uploads
            // ---------------------------------------------------------

            $fileCategories = [
                'bio_data',
                'birth_certificate',
                'cedula',
                'medical_certificate',
                'nbi_clearance',
                'police_clearance',
                'barangay_clearance',
                'transcript_of_records'
            ];


            foreach ($fileCategories as $category) {
                if ($request->hasFile($category)) {
                    $file = $request->file($category);

                    // Store in private disk (not accessible via public URL)
                    $path = $file->store("employees/{$employee->uuid}/documents", 'public');

                    // Save metadata via relationship
                    $employee->documents()->create([
                        'category'  => $category,
                        'name'      => $file->getClientOriginalName(),
                        'size'      => $file->getSize(),
                        'type'      => $file->getMimeType(),
                        'path' => $path,
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('employee_create')
                ->with('message', 'Employee created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('EMPLOYEE_CREATE_FAILED', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'payload' => $validated,
            ]);

            return back()
                ->withErrors([
                    'error' => config('app.debug')
                        ? $e->getMessage()
                        : 'Failed to create employee.',
                ])
                ->withInput();
        }
    }


























    public function view(string $uuid)
    {
        $employees = Employee::with([ // <--- MUST have the opening bracket [
            'shift',
            'positions:uuid,name,unit_id',
            'positions.unit:uuid,name',
            'salary_grades:uuid,name,min_salary,max_salary',

            // This specific key => function syntax requires the array brackets
            'asset_assignments' => function ($query) {
                $query->whereNull('returned_at')
                    ->with('asset:uuid,name,brand,serial_no');
            },

            'statutory_info:uuid,employee_id,sss_no,philhealth_no,pagibig_no,tin_no',
            'documents:uuid,employee_id,category,name,size,type,path'
        ]) // <--- MUST have the closing bracket ]
            ->where('uuid', $uuid)
            ->firstOrFail();

        $assetsByPosition = $employees->asset_assignments->groupBy('position_id');

        // Transform documents collection into a keyed object
        $documentsByCategory = $employees->documents->keyBy('category');

        /**
         * REFINED POSITION QUERY:
         * Get positions with slots > 0 OR positions this employee already has.
         */
        $positions = Position::where('slots', '>', 0)
            ->orWhereHas('employees', function ($query) use ($uuid) {
                $query->where('employees.uuid', $uuid);
            })
            ->select('id', 'uuid', 'name', 'slots', 'is_fs', 'unit_id')
            ->get();

        $shifts = Shift::select('id', 'uuid', 'name')->get();
        $salarygrades = SalaryGrade::select('id', 'uuid', 'name', 'min_salary', 'max_salary')->get();
        $assets = Asset::where('status', '=', 'available')->select('id', 'uuid', 'unit_id', 'name',)->get();

        return Inertia::render('employees/ViewEmployee', [
            'employees'    => $employees,
            'documents'    => $documentsByCategory,
            'assetsByPosition' => $assetsByPosition,
            'positions'    => $positions,
            'salarygrades' => $salarygrades,
            'shifts'       => $shifts,
            'assets'       => $assets,
        ]);
    }














    public function update(Request $request, $uuid)
    {
        $employee = Employee::where('uuid', $uuid)->firstOrFail();

        // 1. Validation
        $validated = $request->validate([
            // --- Personal Info ---
            'first_name'      => 'required|string|max:255',
            'nick_name'       => 'nullable|string|max:255',
            'middle_name'     => 'nullable|string|max:255',
            'last_name'       => 'required|string|max:255',
            'suffix'          => 'nullable|string|max:255',
            'date_of_birth'   => 'required|date',
            'address'         => 'required|string|max:255',
            'civil_status'    => 'nullable|string|max:50',
            'blood_type'      => 'nullable|string|max:5',
            'height'          => 'nullable|numeric',
            'weight'          => 'nullable|numeric',
            'gender'          => 'nullable|string|max:10',
            'religion'        => 'nullable|string|max:50',
            'email'           => ['required', 'email', 'max:255', \Illuminate\Validation\Rule::unique('employees')->ignore($employee->id)],
            'contact_number'  => 'required|string|max:20',

            // --- Employment ---
            'shift_id'        => 'required|uuid|exists:shifts,uuid',
            'hire_date'       => 'required|date',
            'status'          => 'required|in:active,on_leave,awol,suspended,resigned,terminated,archived',

            // --- Assignments ---
            'assignments'                     => 'required|array|min:1',
            'assignments.*.position_id'       => 'required|uuid|exists:positions,uuid',
            'assignments.*.salary_grade_id'   => 'required|uuid|exists:salary_grades,uuid',
            'assignments.*.salary'            => 'required|numeric|min:0',
            'assignments.*.salary_mode'       => 'required|in:monthly,quincena,daily,hourly',
            'assignments.*.employment_status' => 'required|string|max:50',
            'assignments.*.hazard_pay'        => 'nullable|numeric|min:0',
            'assignments.*.transpo_allowance' => 'nullable|numeric|min:0',
            'assignments.*.is_primary'        => 'required|boolean',
            'assignments.*.start_date'        => 'nullable|date',
            'assignments.*.end_date'          => 'nullable|date',

            // FIX: Key must match frontend (asset_ids) not asset_uuids
            'assignments.*.asset_ids'   => 'nullable|array',
            'assignments.*.asset_ids.*' => 'exists:assets,uuid',

            // --- Statutory ---
            'sss_no'          => 'nullable|string|max:20',
            'philhealth_no'   => 'nullable|string|max:20',
            'pagibig_no'      => 'nullable|string|max:20',
            'tin_no'          => 'nullable|string|max:20',

            // --- Emergency & Background ---
            'emergency_name'     => 'nullable|string|max:255',
            'emergency_relation' => 'nullable|string|max:50',
            'emergency_contact'  => 'nullable|string|max:20',
            'emergency_address'  => 'nullable|string|max:255',
            'father_name'        => 'nullable|string|max:255',
            'father_contact'     => 'nullable|string|max:20',
            'father_address'     => 'nullable|string|max:255',
            'mother_name'        => 'nullable|string|max:255',
            'mother_contact'     => 'nullable|string|max:20',
            'mother_address'     => 'nullable|string|max:255',
            'spouse_name'        => 'nullable|string|max:255',
            'spouse_contact'     => 'nullable|string|max:20',
            'spouse_address'     => 'nullable|string|max:255',

            // --- Files ---
            'bio_data'              => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'birth_certificate'     => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'cedula'                => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'medical_certificate'   => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'nbi_clearance'         => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'police_clearance'      => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'barangay_clearance'    => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'transcript_of_records' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        DB::beginTransaction();

        try {
            // ---------------------------------------------------------
            // A. Update Basic Employee Info (FILTERED)
            // ---------------------------------------------------------
            // FIX: explicitly select only employee columns to avoid 'column not found' errors
            // or crashing due to file objects in the $validated array.
            $employeeData = collect($validated)->only([
                'first_name',
                'nick_name',
                'middle_name',
                'last_name',
                'suffix',
                'date_of_birth',
                'address',
                'civil_status',
                'blood_type',
                'height',
                'weight',
                'gender',
                'religion',
                'email',
                'contact_number',
                'shift_id',
                'hire_date',
                'status',
                'emergency_name',
                'emergency_contact',
                'emergency_address',
                'father_name',
                'father_contact',
                'father_address',
                'mother_name',
                'mother_contact',
                'mother_address',
                'spouse_name',
                'spouse_contact',
                'spouse_address'
            ])->toArray();

            $employee->update($employeeData);

            // ---------------------------------------------------------
            // B. Update Statutory Info (FILTERED)
            // ---------------------------------------------------------
            // FIX: pass only statutory fields, NOT the whole $validated array
            $statutoryData = collect($validated)->only([
                'sss_no',
                'philhealth_no',
                'pagibig_no',
                'tin_no'
            ])->toArray();

            $employee->statutory_info()->updateOrCreate(
                ['employee_id' => $employee->uuid],
                $statutoryData
            );

            // ---------------------------------------------------------
            // C. ASSET ASSIGNMENT SYNC (The Fix for Vanishing Assets)
            // ---------------------------------------------------------

            // 1. Get current active assignments
            $currentAssignments = AssetAssignment::where('employee_id', $employee->uuid)
                ->whereNull('returned_at')
                ->get();
            $currentAssetUuids = $currentAssignments->pluck('asset_id')->toArray();

            // 2. Get requested assets from all positions
            $requestedAssetUuids = collect($validated['assignments'] ?? [])
                ->pluck('asset_ids') // FIX: matches validation key
                ->flatten()
                ->filter()
                ->toArray();

            // 3. REMOVALS: Only return assets that are NOT in the new request
            $toReturnUuids = array_diff($currentAssetUuids, $requestedAssetUuids);

            if (!empty($toReturnUuids)) {
                AssetAssignment::where('employee_id', $employee->uuid)
                    ->whereIn('asset_id', $toReturnUuids)
                    ->whereNull('returned_at')
                    ->update([
                        'returned_at' => now(),
                        'remarks'     => 'Unassigned during update'
                    ]);

                Asset::whereIn('uuid', $toReturnUuids)->update(['status' => 'available']);
            }

            // 4. ADDITIONS: Only add assets that are new
            foreach ($validated['assignments'] ?? [] as $assignment) {
                $positionId = $assignment['position_id'];

                foreach ($assignment['asset_ids'] ?? [] as $assetUuid) {
                    // If not already assigned to this employee, create it
                    if (!in_array($assetUuid, $currentAssetUuids)) {
                        AssetAssignment::create([
                            'employee_id' => $employee->uuid,
                            'position_id' => $positionId,
                            'asset_id'  => $assetUuid,
                            'assigned_at' => now(),
                            'status'      => 'deployed'
                        ]);

                        Asset::where('uuid', $assetUuid)->update(['status' => 'assigned']);
                    }
                }
            }

            // ---------------------------------------------------------
            // D. Update Positions & Salaries (Smart Slots)
            // ---------------------------------------------------------

            // 1. Return slots for old positions
            $oldPositionIds = $employee->positions()->pluck('positions.uuid');
            if ($oldPositionIds->isNotEmpty()) {
                Position::whereIn('uuid', $oldPositionIds)->increment('slots');
            }

            // 2. Clear old links
            $employee->positions()->detach();

            // 3. Create new links and take slots
            foreach ($validated['assignments'] as $assign) {
                $employee->positions()->attach($assign['position_id'], [
                    'uuid'              => (string) \Illuminate\Support\Str::uuid(),
                    'salary_grade_id'   => $assign['salary_grade_id'],
                    'salary'            => $assign['salary'],
                    'salary_mode'       => $assign['salary_mode'],
                    'employment_status' => $assign['employment_status'],
                    'hazard_pay'        => $assign['hazard_pay'] ?? 0,
                    'transpo_allowance' => $assign['transpo_allowance'] ?? 0,
                    'is_primary'        => $assign['is_primary'],
                    'start_date'        => $assign['start_date'],
                    'end_date'          => $assign['end_date'],
                ]);

                Position::where('uuid', $assign['position_id'])
                    ->where('slots', '>', 0)
                    ->decrement('slots');
            }

            // ---------------------------------------------------------
            // E. Update Files
            // ---------------------------------------------------------
            $fileCategories = [
                'bio_data',
                'birth_certificate',
                'cedula',
                'medical_certificate',
                'nbi_clearance',
                'police_clearance',
                'barangay_clearance',
                'transcript_of_records'
            ];

            foreach ($fileCategories as $category) {
                if ($request->hasFile($category)) {
                    $file = $request->file($category);

                    $existingDoc = $employee->documents()->where('category', $category)->first();

                    if ($existingDoc && Storage::disk('public')->exists($existingDoc->path)) {
                        Storage::disk('public')->delete($existingDoc->path);
                    }

                    $path = $file->store("employees/{$employee->uuid}/documents", 'public');

                    $employee->documents()->updateOrCreate(
                        ['category' => $category],
                        [
                            'name' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                            'type' => $file->getMimeType(),
                            'path' => $path,
                        ]
                    );
                }
            }

            DB::commit();

            return redirect()
                ->route('employees')
                ->with('message', 'Employee updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            // Log the specific error for debugging
            Log::error('EMPLOYEE_UPDATE_FAILED', [
                'uuid'    => $uuid,
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile()
            ]);

            // Return the ACTUAL error message to the frontend so you know what failed
            return back()
                ->withErrors(['error' => 'Update failed: ' . $e->getMessage()])
                ->withInput();
        }
    }











    /**
     * Archive the employee instead of a hard delete.
     * This preserves data integrity while freeing up position slots.
     */
    public function archive(string $uuid)
    {
        // 1. Locate the employee
        $employee = Employee::where('uuid', $uuid)->firstOrFail();

        // Prevent re-archiving if they are already archived
        if ($employee->status === 'archived') {
            return back()->withErrors(['error' => 'This employee is already archived.']);
        }

        DB::beginTransaction();

        try {
            // 2. SLOT RECOVERY LOGIC
            // Get all positions currently held by this employee
            $currentPositionIds = $employee->positions()->pluck('positions.uuid');

            if ($currentPositionIds->isNotEmpty()) {
                // Increment the slots back to the pool so others can be hired
                Position::whereIn('uuid', $currentPositionIds)->increment('slots');
            }

            // 3. STATUS UPDATE
            // Change status to 'archived' (you might also want to set an 'end_date' here)
            $employee->update([
                'status' => 'archived',
            ]);

            // Optional: If you use Laravel SoftDeletes, you can still call delete() 
            // after setting the status to hide them from standard queries.
            // $employee->delete(); 

            DB::commit();

            return redirect()
                ->route('employees')
                ->with('message', 'Employee archived and position slots have been released.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('EMPLOYEE_ARCHIVE_FAILED', [
                'uuid' => $uuid,
                'message' => $e->getMessage()
            ]);

            return back()->withErrors(['error' => 'Failed to archive employee.']);
        }
    }







    public function destroy(Employee $employee)
    {

        $employee->delete();

        return redirect()->route('employees')->with('message', 'Employee Deleted Successfully');
    }
}
