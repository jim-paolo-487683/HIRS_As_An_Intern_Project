<?php

namespace App\Actions\JobPosting;

use App\Models\JobPosting;

class UpdateJobPosting
{
    public function handle(JobPosting $jobPosting, array $data)
    {
        return $jobPosting->update($data);
    }
}
