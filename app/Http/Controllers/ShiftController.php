<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Inertia\Inertia;

use App\Models\Shift;
use App\Models\ShiftSchedule;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $shifts = Shift::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Important: preserves query parameters

        return Inertia::render('Shifts', [
            'shifts' => $shifts,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',

        ]);

        Shift::create($data);

        
    }

    public function update(Request $request, Shift $shift)
    {

        $data = $request->validate([
            'name' => 'required|string|max:255',

        ]);

        $shift->update($data);


    }

    public function destroy(Shift $shift)
    {
        $shift->delete();

        return redirect()->route('shifts')->with('message', 'Shift Deleted Successfully');

    }
}
