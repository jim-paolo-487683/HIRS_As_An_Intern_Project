<?php

namespace App\Actions\JobPosting;

use App\Models\JobPosting;

class DeleteJobPosting
{
    public function handle(JobPosting $jobPosting)
    {
        return $jobPosting->delete();
    }
}
