<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OrganizationalUnit;
use Illuminate\Http\Request;
use App\Models\Asset;

use Inertia\Inertia;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $assets = Asset::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Important: preserves query parameters
        $units = OrganizationalUnit::latest()->get();
        return Inertia::render('Assets', [
            'assets' => $assets,
            'units' => $units,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    // Show a single Asset by UUID 
    public function show(Asset $asset)
    {
        return response()->json($asset);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unit_id' => 'required|exists:organizational_units,uuid',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'model_no' => 'nullable|string|max:255',
            'serial_no' => 'nullable|string|max:255|unique:assets,serial_no',
            'tag' => 'nullable|string|max:255',
            'category' => 'required|in:electronics,ppe,heavy_machinery,furniture,vehicle,other',
            'status'   => 'required|in:available,assigned,under_maintenance,disposed,lost,reserved',
            'condition' => 'required|in:new,good,fair,disposed',
            'quantity' => 'integer|min:1',
            'remarks' => 'nullable|string|max:255',
        ]);


        $data['organization_id'] = $request->user()->active_organization_id;

        Asset::create($data);

    }

    public function update(Request $request, Asset $asset)
    {

        $data = $request->validate([
            'unit_id' => 'required|exists:organizational_units,uuid',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'model_no' => 'nullable|string|max:255',
            'serial_no' => 'nullable|string|max:255',
            'tag' => 'nullable|string|max:255',
            'category' => 'required|in:electronics,ppe,heavy_machinery,furniture,vehicle,other',
            'status'          => 'required|in:available,assigned,under_maintenance,disposed,lost,reserved',
            'condition' => 'required|in:new,good,fair,disposed',
            'quantity' => 'integer|min:1',
            'remarks' => 'nullable|string|max:255',
        ]);

        $data['organization_id'] = $request->user()->active_organization_id;

      
        $asset->update($data);

    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

    }
}
