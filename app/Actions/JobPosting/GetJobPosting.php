<?php

namespace App\Actions\JobPosting;

use App\Models\JobPosting;

class GetJobPosting
{
    public function handle(JobPosting $jobPosting)
    {
        return $jobPosting;
    }
}
