<?php

namespace App\Actions\JobPosting;

use App\Models\JobPosting;

class GetAllJobPostings
{
    public function handle()
    {
        return JobPosting::all();
    }
}
