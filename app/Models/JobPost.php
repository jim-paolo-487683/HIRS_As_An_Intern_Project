<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    protected $fillable = [
        'job_title',
        'department_id',
        'job_description',
        'employment_type',
        'experience_required',
        'salary_range',
        'posted_date',
        'closing_date',
        'hire_date',
        'status',
    ];
}
