<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;

use App\Models\LeaveRequest;

class TypeOfLeave extends Model
{
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'description',
        'tag',
        'number_of_day_allowed',
    ];

    public function leave_requests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($type_of_leave) {
            // Generate only if not set manually
            if (empty($type_of_leave->uuid)) {
                $type_of_leave->uuid = (string) Str::uuid();
            }
        });
    }
}
