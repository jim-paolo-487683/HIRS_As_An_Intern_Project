<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class JobPosting extends Model
{
    use SoftDeletes;


    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'position_id',
        'description',
        'employment_type',
        'salary_range',
        'status',
    ];

    // Job Posting belongs to a Position
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'uuid');
    }


    // Relation to applicants
    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class, 'job_post_id', 'uuid');
    }


    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($jobPosting) {
            // Generate only if not set manually
            if (empty($jobPosting->uuid)) {
                $jobPosting->uuid = (string) Str::uuid();
            }
        });
    }

     public function getRouteKeyName()
    {
        return 'uuid';
    }
}
