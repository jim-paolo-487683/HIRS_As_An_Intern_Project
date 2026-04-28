<?php

namespace App\Http\Controllers;

use App\Models\Offboarding;
use App\Models\Employee;
use App\Models\AssetAssignment;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
class OffboardingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $search = $request->input('search');

        $employees = Employee::select('uuid', 'employee_id', 'first_name', 'middle_name', 'last_name', 'email', 'status')
            ->whereIn('status', ['resigned', 'terminated'])
        ->with([
                'positions:uuid,name,unit_id', // Get position details
                'positions.unit:uuid,name',     // Get the unit name for the position


                'asset_assignments' => function ($query) {
                    $query->whereNull('returned_at')
                        ->with('asset:uuid,unit_id,name,brand,serial_no,category', 'asset.unit:uuid,name',);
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

        return Inertia::render('Offboarding', [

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
    public function show(Offboarding $offboarding)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Offboarding $offboarding)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AssetAssignment $assignment)
    {
        // 1. Validate the Input
        $validated = $request->validate([
            'condition_in' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:500',
        ]);

        // Use a transaction to ensure both updates happen, or neither does
        DB::transaction(function () use ($assignment, $validated) {

            // 2. Update the "Paper Trail" (The Assignment Record)
            $assignment->update([
                'condition_in' => $validated['condition_in'],
                'remarks'      => $validated['remarks'],
                'returned_at'  => now(), // Marks it as officially returned
            ]);

            // 3. Update the "Physical Item" (The Asset Inventory)
            // We access the related asset via the relationship
            $assignment->asset()->update([
                'status'    => 'available', // Make it ready for the next employee
                'condition' => $validated['condition_in'], // Update its current physical state
            ]);
        });

        // 4. Return Response (Inertia will handle the toast notification)
        return back()->with('success', 'Asset successfully returned to inventory.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Offboarding $offboarding)
    {
        //
    }
}
