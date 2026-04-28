<?php

namespace App\Http\Controllers;

use App\Models\Compensation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CompensationController extends Controller
{
    public function index()
    {

        $compensation = Compensation::latest()->paginate(10);

        return Inertia::render('Compensation', compact('compensation'));
    }

    public function create()
    {
        return Inertia::render('compensation/Create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([

            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Compensation::create($data);

        return redirect()->route('compensation')->with('message', 'Compensation Added Successfully');

    }

    public function edit(Compensation $compensation)
    {

        return Inertia::render('compensation/Edit', compact('compensation'));

    }

    public function update(Request $request, Compensation $compensation)
    {

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $compensation->update($data);

        return redirect()->route('compensation')->with('message', 'Compensation Updated Successfully');

    }

    public function destroy(Compensation $compensation)
    {
        $compensation->delete();

        return redirect()->route('compensation')->with('message', 'Compensation Deleted Successfully');

    }
}
