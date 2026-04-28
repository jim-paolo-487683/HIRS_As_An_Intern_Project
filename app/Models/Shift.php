<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use App\Traits\BelongsToOrganization;

class Shift extends Model
{

    use BelongsToOrganization; // This triggers the automatic WHERE clause
    use SoftDeletes;

    /**
     * Mass assignable attributes.
     * 'uuid' is removed for security; handled by boot() instead.
     */
    protected $fillable = [
        'organization_id',
        'name',
    ];

    /**
     * Accessors to include when converting to Array/JSON (Inertia/Vue).
     */
    protected $appends = [
        'has_schedules',
    ];

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Use UUID for Route Model Binding.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * System-controlled UUID generation.
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * The Organization owning this shift.
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'uuid');
    }

    /**
     * Daily breakdown of times (Monday - Sunday).
     */
    public function schedules(): HasMany
    {
        // Links to the internal 'id' for database join performance
        return $this->hasMany(ShiftSchedule::class, 'shift_id')
            ->orderBy('day_of_week');
    }

    /**
     * Employees assigned to this shift.
     */
    public function employees(): HasMany
    {
        return $this->hasMany(User::class, 'shift_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getHasSchedulesAttribute(): bool
    {
        return $this->schedules()->exists();
    }

    /**
     * Transforms schedules into a keyed object for easy Frontend access.
     */
    public function getSchedulesByDayAttribute(): array
    {
        $dayNames = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];

        return $this->schedules->mapWithKeys(function ($schedule) use ($dayNames) {
            $dayName = $dayNames[$schedule->day_of_week] ?? 'unknown';
            return [$dayName => [
                'start_time'  => $schedule->start_time,
                'end_time'    => $schedule->end_time,
                'is_rest_day' => (bool) $schedule->is_rest_day,
            ]];
        })->toArray();
    }
}
