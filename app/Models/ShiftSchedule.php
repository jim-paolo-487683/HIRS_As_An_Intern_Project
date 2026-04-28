<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;


class ShiftSchedule extends Model
{
    
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [

        'shift_uuid',
        'day_of_week',
        'required_am_time_in',
        'required_am_time_out',
        'required_pm_time_in',
        'required_pm_time_out',
        'break_minutes',
        'grace_period_minutes',
        'required_hours_per_day',
        'is_rest_day',
        'is_flexi',
        'flexi_time_from',
        'flexi_time_to',
        'cross_midnight',

    ];

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class, 'shift_uuid', 'uuid');
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($shift) {
            // Generate only if not set manually
            if (empty($shift->uuid)) {
                $shift->uuid = (string) Str::uuid();
            }
        });
    }
    // Accessor for has_schedules
    public function getHasSchedulesAttribute(): bool
    {
        // Returns true if this shift has any schedules
        return $this->shift_schedules()->exists();
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

 
}
