<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Applicant extends Model
{

  


    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
      
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'address',
        'contact_number',
        'email',
        'status',
    ];

    // Relationship to JobPosting
    // public function positionpost(): BelongsTo
    // {
    //     return $this->belongsTo(JobPosting::class, 'position_posted_id', 'uuid');
    // }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($applicants) {
            // Generate only if not set manually
            if (empty($applicants->uuid)) {
                $applicants->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
