<?php

namespace App\Http\Controllers;

use App\Models\Onboarding;
use App\Models\Employee;
use App\Models\SalaryGrade;
use App\Models\Position;
use App\Models\Shift;
use App\Models\Asset;
use App\Models\AssetAssignment;   // <-- Add this
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index(Request $request)
    {

      $search = $request->input('search');

        $employees = Employee::with([
             'shift',
            'positions:uuid,name,unit_id',
            'positions.unit:uuid,name',
            'salary_grades:uuid,name,min_salary,max_salary',

            // This specific key => function syntax requires the array brackets
            'asset_assignments' => function ($query) {
                $query->whereNull('returned_at')
                    ->with('asset:uuid,name,brand,serial_no', 'position:id,uuid');
            },

            'statutory_info:uuid,employee_id,sss_no,philhealth_no,pagibig_no,tin_no',
            'documents:uuid,employee_id,category,name,size,type,path'
    ])
        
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
        ->paginate(25)
        ->withQueryString(); 





        $positions = Position::where('slots', '>', 0)->select('id', 'uuid', 'name', 'slots')->get();
       

        $salarygrades = SalaryGrade::select('id', 'uuid', 'name', 'min_salary', 'max_salary')->get();


        return Inertia::render('Files', [

            'employees' => $employees,
            'positions' => $positions,

            'salarygrades' => $salarygrades,
            'filters' => [
            'search' => $search,
            ],

        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */

    public function show(string $uuid)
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

        return Inertia::render('files/ViewFiles', [
            'employees'    => $employees,
            'documents'    => $documentsByCategory,
            'assetsByPosition' => $assetsByPosition,
            'positions'    => $positions,
            'salarygrades' => $salarygrades,
            'shifts'       => $shifts,
            'assets'       => $assets,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Onboarding $onboarding)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Onboarding $onboarding)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Onboarding $onboarding)
    {
        //
    }
}
