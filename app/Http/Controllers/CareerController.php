<?php

namespace App\Http\Controllers;

use App\Mail\ApplicantStatusUpdated;
use App\Models\Applicant;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class CareerController extends Controller
{
    public function index()
    {
        // Load only open job postings with required relationships
        $jobposts = JobPosting::with(['position', 'position.department'])
            ->where('status', 'Open')
            ->latest()
            ->paginate(10);

        return Inertia::render('Careers', [
            'jobposts' => $jobposts,
        ]);
    }

}
