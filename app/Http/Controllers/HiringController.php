<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\JobPosting;
use Inertia\Inertia;

class HiringController extends Controller
{
    public function index()
    {

        //     $jobPosting = JobPosting::with('department')->latest()->paginate(10);

        //     // Eager load jobPost relationship
        //     $applicants = Applicant::with('jobPost')
        // ->latest()
        // ->paginate(10)
        // ->through(fn ($applicant) => [
        //     'id' => $applicant->id,
        //     'job_post_id' => $applicant->job_post_id,
        //     'jobPost' => $applicant->jobPost
        //         ? [
        //             'id' => $applicant->jobPost->id,
        //             'job_title' => $applicant->jobPost->job_title,
        //           ]
        //         : null,
        //     'full_name' => $applicant->full_name,
        //     'email' => $applicant->email,
        //     'phone' => $applicant->phone,
        //     'resume_path' => $applicant->resume_path,
        //     'cover_letter' => $applicant->cover_letter,
        //     'status' => $applicant->status,
        // ]);

        //     return Inertia::render('Hiring', compact('jobPosting', 'applicants'));
    }
}
