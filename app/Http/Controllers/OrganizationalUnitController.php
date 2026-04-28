<?php

namespace App\Http\Controllers;

use App\Models\OrganizationalUnit;
use App\Models\Organization;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class OrganizationalUnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    // public function index(Request $request)
    // {
    //     $activeOrgUuid = Session::get('active_organization_id');

    //     $organization = Organization::where('uuid', $activeOrgUuid)->firstOrFail();

    //     Log::info('[OrganizationalUnitController@index] Active organization context', [
    //         'active_organization_id' => session('active_organization_id'),
    //         'user_id' => $request->user()?->uuid,
    //     ]);


    //     $units = OrganizationalUnit::orderBy('level')
    //         ->orderBy('name')
    //         ->get();

    //     Log::info('[OrganizationalUnitController@index] Units loaded', [
    //         'count' => $units->count(),
    //         'organization_id' => $activeOrgUuid,
    //         'unit_names' => $units->pluck('name')->toArray(), // Collect names only
    //     ]);

    //     return Inertia::render('OrganizationChart', [

    //         'organization' => [
    //             'uuid' => $organization->uuid,
    //             'name' => $organization->name,
    //             'type' => 'organization', // Explicit type for Vue Flow styling
    //         ],

    //             'organizationalUnits' => $units->map(fn($unit) => [
    //             'uuid'      => $unit->uuid,
    //             'parent_id' => $unit->parent_id,
    //             'type'      => $unit->type,
    //             'name'      => $unit->name,
    //             'code'      => $unit->code,
    //             'level'     => $unit->level,
    //         ]),
    //     ]);
    // }
    public function index(Request $request)
    {
        $activeOrgUuid = session('active_organization_id');

        // 1. Ensure the organization exists and belongs to the user context
        $organization = Organization::where('uuid', $activeOrgUuid)->firstOrFail();

        Log::info('[OrganizationalUnitController@index] Active context', [
            'org_id' => $activeOrgUuid,
            'user_id' => $request->user()?->uuid,
        ]);

        // 2. Fetch units. 
        // Since 'level' is gone, we sort by 'name'.
        // We filter by 'organization_id' using the scope we defined in the model.
        $units = OrganizationalUnit::forOrganization($activeOrgUuid)
            ->orderBy('name')
            ->get();

        Log::info('[OrganizationalUnitController@index] Units loaded', [
            'count' => $units->count(),
            'unit_names' => $units->pluck('name'),
        ]);

        return Inertia::render('OrganizationChart', [
            'organization' => [
                'uuid' => $organization->uuid,
                'name' => $organization->name,
                'type' => 'organization',
            ],

            // Map the units for the frontend
            'organizationalUnits' => $units->map(fn($unit) => [
                'uuid'        => $unit->uuid,
                'parent_id'   => $unit->parent_id, // Essential for Vue Flow connections
                'type'        => $unit->type,
                'name'        => $unit->name,
                'code'        => $unit->code,
                'description' => $unit->description,
                // If your frontend ABSOLUTELY needs a level, 
                // you can use the dynamic attribute we discussed:
                // 'level'    => $unit->depth, 
            ]),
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
        // Debug: Log the raw request
        Log::info('Raw Request Data:', $request->all());

        // dd($request->all());

        // 1️⃣ Validate request
        $data = $request->validate([
            'parent_id' => 'nullable|uuid|exists:organizational_units,uuid',
            'type' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:255',
            'head' => 'nullable|string|max:255',
            'level' => 'required|integer|min:1',
        ]);

        // Debug: Log validated data
        Log::info('Validated Data:', $data);

        // 2️⃣ Assign company ID
        $data['organization_id'] = $request->user()->active_organization_id;

        dd($request->user());

        // Debug: Log data before create
        Log::info('Data Before Create:', $data);

        // 3️⃣ Create the unit
        $unit = OrganizationalUnit::create($data);

        // Debug: Log created unit
        Log::info('Created Unit:', $unit->toArray());

        return redirect()->back()->with('success', 'Organizational structure saved successfully.');
    }

    private function calculatePath($parentId, $uuid)
    {
        if (!$parentId) {
            return $uuid;
        }

        $parent = OrganizationalUnit::where('uuid', $parentId)->first();
        return $parent ? "{$parent->path}/{$uuid}" : $uuid;
    }
    /**
     * Display the specified resource.
     */
    public function show(Request $request, OrganizationalUnit $unit)
    {
        // Get pagination parameters for positions and assets separately
        $positionsPage = $request->input('positions', 1);
        $assetsPage = $request->input('assets', 1);

        // Paginate positions with independent page parameter
        $positions = $unit->positions()
            ->latest()
            ->paginate(20, ['*'], 'positions')
            ->withQueryString();

        // Paginate assets with independent page parameter
        $assets = $unit->assets()
            ->latest()
            ->paginate(20, ['*'], 'assets')
            ->withQueryString();

        return Inertia::render('OrganizationChart', [
            // Pass the unit details
            'selectedUnit' => [
                'uuid'  => $unit->uuid,
                'label' => $unit->name,
                'type'  => $unit->type,
                'code'  => $unit->code,
            ],
            // These are now independent paginated objects
            'positions' => $positions,
            'assets' => $assets,
        ]);
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrganizationalUnit $organizationalUnit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OrganizationalUnit $unit) // Changed to $unit
    {
        // 1️⃣ Validate request
        $data = $request->validate([
            'parent_id' => 'nullable|uuid|exists:organizational_units,uuid',
            'type'      => 'required|string|max:255',
            'name'      => 'required|string|max:255',
            'code'      => 'nullable|string|max:255',
            'head'      => 'nullable|string|max:255',
            'level'     => 'required|integer|min:1',
        ]);

        // If the unit is NOT a level 1 unit (which belongs to company), 
        // and the request parent_id is null, it might be an accidental overwrite.
        if ($unit->level > 1 && is_null($data['parent_id'])) {
            unset($data['parent_id']); // This prevents the ID from being set to null
        }

        $unit->update($data);

        return redirect()->back()->with('success', 'Unit updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrganizationalUnit $unit)
    {
        $unit->delete();


        return redirect()->back()->with('message', 'Unit Deleted Successfully');
    }
}
