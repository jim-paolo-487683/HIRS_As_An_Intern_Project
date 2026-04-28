<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class AssetEmployee extends Model
{
    use SoftDeletes;

    protected $table = 'asset_employee';

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'asset_uuid',
        'employee_uuid',
        'assigned_at',
        'returned_at',
        'status',
        'remarks',
    ];

    protected $dates = [
        'assigned_at',
        'returned_at',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Relationship to Employee
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_uuid', 'uuid');
    }

    /**
     * Relationship to Asset
     */
    public function asset()
    {
        return $this->belongsTo(Asset::class, 'asset_uuid', 'uuid');
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($asset) {
            if (empty($asset->uuid)) {
                $asset->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
