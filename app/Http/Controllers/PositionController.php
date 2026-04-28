<?php

namespace App\Http\Controllers;

use App\Models\Position;
use App\Models\OrganizationalUnit;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PositionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $positions = Position::with(['unit:uuid,name,type']) // Only fetch columns you need
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('unit', function ($unitQuery) use ($search) {
                            $unitQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Important: preserves query parameters

        $units = OrganizationalUnit::latest()->get();

        return Inertia::render('Positions', [
            'positions' => $positions,
            'units' => $units,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'unit_id' => 'required|exists:organizational_units,uuid',
            'name' => 'required|string|max:255',
            'slots' => 'required|integer|min:1',
            'is_fs'   => 'required|boolean',
        ]);

       
        $data['organization_id'] = $request->user()->active_organization_id;

        Position::create($data);
    }

    public function update(Request $request, Position $position)
    {

        $data = $request->validate([
            'unit_id' => 'required|exists:organizational_units,uuid',
            'name' => 'required|string|max:255',
            'slots' => 'required|integer|min:1',
            'is_fs'   => 'required|boolean',
        ]);


        $data['organization_id'] = $request->user()->active_organization_id;

        $position->update($data);
    }

    public function destroy(Position $position)
    {
        $position->delete();

       // Position::findOrFail($position->uuid)->delete();

        //return redirect()->route('positions')->with('message', 'position Deleted Successfully');

    }
}
