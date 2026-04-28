<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Str;

class EmployeePosition extends Pivot
{
    protected $table = 'employee_positions';
    public $incrementing = false;

    // We don't put 'uuid' in fillable so it can't be overwritten
    protected $fillable = [
        'employee_id',
        'position_id',
        'salary_grade_id', 
        'salary', 
        'salary_mode',
        'hazard_pay',
        'transpo_allowance',
        'employment_status', 
        'is_primary', 
        'start_date',
        'end_date'
    ];

    public static function boot(): void
    {
        parent::boot();

        // Auto-generate UUID whenever a link is created
        static::creating(function ($pivot) {
            if (empty($pivot->uuid)) {
                $pivot->uuid = (string) Str::uuid();
            }
        });
    }
}
