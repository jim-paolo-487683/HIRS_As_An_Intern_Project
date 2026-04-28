<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\Permission;

use Illuminate\Support\Str;

class Feature extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['name', 'tag'];

    public $timestamps = false;

    public function toSearchableArray(): array
    {
        return [
            'uuid' => (string) $this->uuid,
            'tag' => $this->tag,
            'name' => $this->name,
        ];
    }

    /**
     * Get permissions for application roles
     */
    public function app_permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_feature_permissions', 'feature_id', 'permission_id')
            ->withPivot('role_id');
    }

    /**
     * Get all available permissions for this feature
     * This is the base permissions that can be assigned
     */
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'feature_permissions', 'feature_id', 'permission_id');
    }


    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($feature) {
            // Generate only if not set manually
            if (empty($feature->uuid)) {
                $feature->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    // public function rolePermissions()
    // {
    //     return $this->hasMany(RoleFeaturePermission::class);
    // }

    // public function roles()
    // {
    //     return $this->belongsToMany(
    //         Role::class, 
    //         table: 'feature_role',
    //         foreignPivotKey: 'feature_uuid', 
    //         relatedPivotKey: 'role_uuid');
    // }

    // public function permissions()
    // {
    //     return $this->belongsToMany(
    //         Permission::class,
    //         table: 'feature_permissions',
    //         foreignPivotKey: 'feature_id',
    //         relatedPivotKey: 'permission_id'
    //     );
    // }
}
