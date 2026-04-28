<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


use Illuminate\Support\Str;


class OvertimeRequest extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';


    protected $fillable = [
        'employee_id',
        'ot_date',
        'time_from',
        'time_to',
        'hours',
        'reason',
        'status',
        'submitted_at',
    ];

    protected $casts = [
        'ot_date' => 'date',
        'submitted_at' => 'datetime',
        // 'time_from' and 'time_to' can stay as strings or use accessor for Carbon
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'uuid');
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($role) {
            // Generate only if not set manually
            if (empty($role->uuid)) {
                $role->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
     
}
