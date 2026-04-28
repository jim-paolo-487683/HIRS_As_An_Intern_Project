<?php

namespace App\Http\Controllers;

use App\Mail\ApplicantStatusUpdated;
use App\Models\Applicant;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class ApplicantController extends Controller
{
    public function index()
    {
        $pending = Applicant::with('positionpost.position')
            ->where('status', 'pending')
            ->latest()
            ->paginate(10, ['*'], 'pending_page');

     

        $accepted = Applicant::with('positionpost.position')
            ->where('status', 'accepted')
            ->latest()
            ->paginate(10, ['*'], 'accepted_page');

        $rejected = Applicant::with('positionpost.position')
            ->where('status', 'rejected')
            ->latest()
            ->paginate(10, ['*'], 'rejected_page');

       

        return Inertia::render('Applicants', [
            'pendingApplicants' => $pending,
            'acceptedApplicants' => $accepted,
            'rejectedApplicants' => $rejected,
        ]);
    }
    public function view(string $uuid)
    {
        $applicant = Applicant::with([
            'positionpost.position',
         
        ])->where('uuid', $uuid)->firstOrFail();

        return Inertia::render('career/ViewApplicant', [
            'applicant' => $applicant,
        ]);
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'position_posted_id' => 'required|string|exists:job_postings,uuid',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:Male,Female,Other',
            'address' => 'nullable|string|max:500',
            'email' => 'required|email|max:255',
            'contact_number' => ['required', 'string', 'regex:/^\d{11}$/'],
            'resume_path' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'cover_letter_path' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Handle resume
        if ($request->hasFile('resume_path')) {
            $resume = $request->file('resume_path');
            $storedPath = $resume->store('resumes', 'public');
            $data['resume_path'] = basename($storedPath); // store only the file name
        }

        // Handle cover letter
        if ($request->hasFile('cover_letter_path')) {
            $coverLetter = $request->file('cover_letter_path');
            $storedPath = $coverLetter->store('cover_letters', 'public');
            $data['cover_letter_path'] = basename($storedPath); // store only the file name
        }

        $applicant = Applicant::create($data);

        return redirect()->route('positionsavailable')
            ->with('success', 'Application submitted successfully!');
    }

    public function approve(Applicant $applicant)
    {
        $applicant->update(['status' => 'accepted']);

        // Send email notification
        Mail::to($applicant->email)->queue(new ApplicantStatusUpdated($applicant));

        return redirect()->route('applicants')
            ->with('success', 'Applicant approved successfully!');
    }

    /**
     * Reject the applicant.
     */
    public function reject(Applicant $applicant)
    {
        $applicant->update(['status' => 'rejected']);

        // Send email notification
        Mail::to($applicant->email)->queue(new ApplicantStatusUpdated($applicant));

        return redirect()->route('applicants')
            ->with('success', 'Applicant rejected successfully!');
    }


    public function update(Request $request, Applicant $applicant)
    {
        $data = $request->validate([
            'status' => 'required|string|in:Pending,Reviewed,Accepted,Rejected',
        ]);

        $applicant->update(['status' => $data['status']]);

        // Send email notification
        Mail::to($applicant->email)->send(new ApplicantStatusUpdated($applicant));

        return redirect()->route('applicants')
            ->with('success', 'Applicant status updated successfully!');
    }

    public function destroy(Applicant $applicant)
    {
        $applicant->delete();

        return redirect()->route('applicants')->with('message', 'Applicant Deleted Successfully');

    }
}
