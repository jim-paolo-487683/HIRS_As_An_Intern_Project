<?php

namespace App\Actions\JobPosting;

use App\Models\JobPosting;

class CreateJobPosting
{
    public function handle(array $data): JobPosting
    {
        return JobPosting::create($data);
    }
}