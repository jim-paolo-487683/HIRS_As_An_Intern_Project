<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Role;
use App\Models\Feature;

use Illuminate\Support\Str;

class Permission extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'tag',
    ];

    public $timestamps = false;

    public function app_features()
    {
        return $this->belongsToMany(
            Feature::class, 
            'role_feature_permissions', 
            'permission_id', 
            'feature_id')
            ->withPivot('role_id');
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($permission) {
            // Generate only if not set manually
            if (empty($permission->uuid)) {
                $permission->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    public function roleFeatures()
    {
        return $this->hasMany(RoleFeaturePermission::class);
    }

    // public function roles()
    // {
    //     return $this->belongsToMany(
    //         Role::class,
    //         'role_permissions',
    //         'permission_id',
    //         'role_id'
    //     )->withPivot('module_id')->withTimestamps();
    // }

    // public function features()
    // {
    //     return $this->belongsToMany(
    //         Feature::class,
    //         table: 'feature_permissions',
    //         foreignPivotKey: 'permission_id',
    //         relatedPivotKey: 'feature_id'
    //     );
    // }
}
