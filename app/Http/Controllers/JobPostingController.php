<?php

namespace App\Http\Controllers;

use App\Actions\JobPosting\CreateJobPosting;
use App\Actions\JobPosting\DeleteJobPosting;
use App\Actions\JobPosting\UpdateJobPosting;
use App\Models\JobPosting;
use App\Models\Position;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JobPostingController extends Controller
{
    public function index()
    {
        $positions = Position::where('slots', '>', 0)
            ->select('id', 'uuid', 'name', 'slots')
            ->get();

        $jobPosting = JobPosting::with('position',)->latest()->paginate(10);

        return Inertia::render('Hiring', [
            'jobPosting' => $jobPosting,
            'positions' => $positions,
        ]);
    }

    public function store(Request $request, CreateJobPosting $createJobPosting)
    {
        // Validate the request
        $data = $request->validate([
            'position_id' => 'required|string|exists:positions,uuid',
            'description' => 'required|string|max:1000',
            'employment_type' => 'required|string|in:Full-Time,Part-Time',
            'experience_required' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'status' => 'required|string|in:Open,Closed,Pending',
        ]);

        // dd($data);

        $position = Position::findOrFail($data['position_id']);

        // Handle creation via service class
        $createJobPosting->handle($data);

        // Redirect with success message
        return redirect()
            ->route('hiring')
            ->with('success', 'Position Addedd Successfully.');
    }

    public function update(Request $request, UpdateJobPosting $updateJobPosting, JobPosting $jobPosting)
    {

        $data = $request->validate([
            'position_id' => 'required|string|exists:positions,uuid',
            'description' => 'required|string|max:1000',
            'employment_type' => 'required|string|max:255',
            'experience_required' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'status' => 'required|string|in:Open,Closed,Pending',
        ]);

        $updateJobPosting->handle($jobPosting, $data);

        return redirect()->route('hiring')->with('message', 'Position Updated Successfully');
    }

    public function destroy(DeleteJobPosting $deleteJobPosting, JobPosting $jobPosting)
    {

        // if ($jobPosting->position) {
        //     $jobPosting->position->increment('slot');
        // }

        $deleteJobPosting->handle($jobPosting);

        return redirect()->route('hiring')->with('message', 'Position Deleted Successfully');
    }
}
