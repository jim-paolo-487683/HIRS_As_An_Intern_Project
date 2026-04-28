<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class StatutoryInfo extends Model
{

    use SoftDeletes;
    // Since we are using UUIDs as primary keys
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
       
        'employee_id',
        'sss_no',
        'philhealth_no',
        'pagibig_no',
        'tin_no',
    ];

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($statutoryinfo) {
            // Generate only if not set manually
            if (empty($statutoryinfo->uuid)) {
                $statutoryinfo->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
    /**
     * Get the employee that owns the statutory info.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'uuid');
    }
}
