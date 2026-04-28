<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Support\Str;

class Leave extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'employee_uuid',
        'position',
        'type_of_leave',
        'purpose_of_leave',
        'date_filled',
        'start_date',
        'end_date',
        'status'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($leave) {
            // Generate only if not set manually
            if (empty($leave->uuid)) {
                $leave->uuid = (string) Str::uuid();
            }
        });
    }
}
