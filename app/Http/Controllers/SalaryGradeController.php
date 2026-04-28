<?php

namespace App\Http\Controllers;

use App\Models\SalaryGrade;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SalaryGradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $salarygrades = SalaryGrade::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Important: preserves query parameters

        return Inertia::render('SalaryGrades', [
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
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'min_salary' => 'required|numeric|min:1',   
            'mid_salary' => 'required|numeric|min:1',   
            'max_salary' => 'required|numeric|min:1',   

        ]);

        SalaryGrade::create($data);

    }

    /**
     * Display the specified resource.
     */
    public function show(SalaryGrade $salaryGrade)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SalaryGrade $salaryGrade)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SalaryGrade $salarygrade)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SalaryGrade $salarygrade)
    {
         $salarygrade->delete();
    }

   
}
