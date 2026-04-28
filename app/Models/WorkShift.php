<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class WorkShift extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'shift_name',
        'start_time',
        'end_time'
    ];

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    public function employees()
    {
        return $this->belongsToMany(
            Employee::class,
            table: 'employee_work_shift',
            foreignPivotKey: 'work_shift_uuid',
            relatedPivotKey: 'employee_uuid'
        );
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($workShift) {
            // Generate only if not created manually
            if (empty($workShift->uuid)) {
                $workShift->uuid = (string) Str::uuid();
            }
        });
    }
}
