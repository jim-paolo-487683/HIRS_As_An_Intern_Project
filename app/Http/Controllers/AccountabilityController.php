<?php

namespace App\Http\Controllers;

use App\Models\Accountability;
use App\Models\Employee;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AccountabilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $search = $request->input('search');

        $employees = Employee::select('uuid','employee_id','first_name','middle_name','last_name','email', 'status')
            ->with([
            'positions:uuid,name,unit_id', // Get position details
            'positions.unit:uuid,name',     // Get the unit name for the position


            'asset_assignments' => function($query) {
            $query->whereNull('returned_at')
                  ->with('asset:uuid,unit_id,name,brand,serial_no', 'asset.unit:uuid,name', ); 
        },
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

        return Inertia::render('Accountability', [

            'employees' => $employees,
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
    public function show(Accountability $accountability)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Accountability $accountability)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Accountability $accountability)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Accountability $accountability)
    {
        //
    }
}
