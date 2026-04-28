<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Employee;
use Illuminate\Support\Str;

class EmployeeTimeLogs extends Model
{
    use SoftDeletes;

    protected $fillable = [
        // Core Identifiers
        'employee_uuid',
        'date',
        'day_of_week',

        // Leave Information
        'on_leave',
        'type_of_leave',

        // Required/Scheduled Times
        'required_am_time_in',
        'required_am_time_out',
        'required_pm_time_in',
        'required_pm_time_out',

        // Schedule Parameters
        'break_minutes',
        'grace_period_minutes',
        'required_hours_per_day',
        'is_rest_day',
        'is_flexi',
        'flexi_time_from',
        'flexi_time_to',
        'cross_midnight',

        // Actual Time Logs (Clock In/Out)
        'am_time_in',
        'am_time_out',
        'pm_time_in',
        'pm_time_out',
    ];
    
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    public function employee()
    {
        return $this->belongsTo(Employee::class)->withTrashed();
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($employee_time_log) {
            // Generate only if not set manually
            if (empty($employee_time_log->uuid)) {
                $employee_time_log->uuid = (string) Str::uuid();
            }
        });
    }
}
