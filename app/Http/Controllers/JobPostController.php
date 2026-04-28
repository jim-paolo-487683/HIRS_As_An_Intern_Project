<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JobPostController extends Controller
{
    public function index()
    {

        $jobposts = JobPost::latest()->paginate(10);

        return Inertia::render('Hiring', compact('jobposts'));
    }

    public function create()
    {

        return Inertia::render('hiring/jobpost/Create', []);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'job_title' => 'required|string|max:255',
            'department_id' => 'required|integer|min:1',
            'job_description' => 'required|string|max:1000',
            'employment_type' => 'required|string|max:255',
            'experience_required' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'posted_date' => 'required|date',
            'closing_date' => 'required|date|after_or_equal:posted_date',
            'hire_date' => 'required|date|after_or_equal:posted_date',
            'status' => 'required|string|in:Open,Closed,Pending',

        ]);

        JobPost::create($data);

        return redirect()->route('hiring_index')->with('message', 'Job Posted Successfully');
    }

    public function edit(JobPost $jobpost)
    {

        return Inertia::render('hiring/jobpost/Edit', compact('jobpost'));
    }

    public function update(Request $request, JobPost $jobpost)
    {

        $data = $request->validate([
            'job_title' => 'required|string|max:255',
            'department_id' => 'required|integer|min:1',
            'job_description' => 'required|string|max:1000',
            'employment_type' => 'required|string|max:255',
            'experience_required' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'posted_date' => 'required|date',
            'closing_date' => 'required|date|after_or_equal:posted_date',
            'hire_date' => 'required|date|after_or_equal:posted_date',
            'status' => 'required|string|in:Open,Closed,Pending',
        ]);

        $jobpost->update($data);

        return redirect()->route('hiring_index')->with('message', 'Compensation Updated Successfully');
    }

    public function destroy(JobPost $jobpost)
    {
        $jobpost->delete();

        return redirect()->route('hiring_index')->with('message', 'Compensation Deleted Successfully');
    }
}
