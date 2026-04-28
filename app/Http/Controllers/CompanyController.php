<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;

use Inertia\Inertia;


class CompanyController extends Controller
{
    // List all companies
    public function index(Request $request)
    {

        $companies = Company::latest()
            ->paginate(10);

        return Inertia::render('Company', compact('companies'));
    }

    // Show a single company by UUID
    public function show(Company $company)
    {
        return response()->json($company);
    }

    // Create a new company



    public function store(Request $request)
    {
        $data = $request->validate([
           
            'company_name' => 'required|string|max:255',
            'company_code' => 'required|string|unique:companies,company_code',
            'company_status' => 'nullable|string|in:Active,Inactive',

        ]);

        Company::create($data);

        return redirect()
            ->route('companies')
            ->with('message', 'Company Created Successfully');
    }

    // Update an existing company


    public function update(Request $request, Company $company)
    {

        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_code' => 'required|string|unique:companies,company_code',
            'company_status' => 'nullable|string|in:Active,Inactive',

        ]);

        $company->update($data);

        return redirect()->route('companies')->with('message', 'Company Updated Successfully');
    }

    // Soft delete a company
    public function destroy(Company $company)
    {
        $company->delete();

        return redirect()->route('companies')->with('message', 'Company Deleted Successfully');
    }
}
