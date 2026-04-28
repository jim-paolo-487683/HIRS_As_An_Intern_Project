<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Employee;
use Illuminate\Support\Str;

class Attendance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'employee_uuid',
        'date',
        'time_in',
        'time_out',
        'total_hours',
        'status',
        'late_minutes',
        'overtime_hours'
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

        static::creating(function ($attendance) {
            // Generate only if not set manually
            if (empty($attendance->uuid)) {
                $attendance->uuid = (string) Str::uuid();
            }
        });
    }
}
