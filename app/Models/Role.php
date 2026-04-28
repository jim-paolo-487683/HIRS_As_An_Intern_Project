<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Models\User;
use App\Models\Feature;
use App\Models\Permission;

use Illuminate\Support\Str;


class Role extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['name', 'code', 'tag'];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_role_unit',
            'role_id',
            'user_id'
        )
            ->withPivot('unit_id');
    }

    public function units()
    {
        return $this->belongsToMany(
            User::class,
            'user_role_unit',
            'role_id',
            'unit_id'
        )
            ->withPivot('user_id');
    }

    public function role()
    {
        return $this->belongsToMany(
            Role::class,
            'user_role_unit',
            'unit_id',
            'role_id'
        )
            ->withPivot('user_id');
    }

    public function app_features()
    {
        return $this->belongsToMany(
            Feature::class, 
            'role_feature_permissions', 
            'role_id', 
            'feature_id')
            ->withPivot('permission_id');
    }

    public function app_permissions()
    {
        return $this->belongsToMany(
            Permission::class, 
            'role_feature_permissions', 'role_id', 
            'permission_id')
            ->withPivot('feature_id');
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

    // public function features()
    // {
    //     return $this->belongsToMany(
    //         Feature::class,
    //         'role_feature_permissions',
    //         'role_id',
    //         'permission_id'
    //     )->withPivot('module_id')->withTimestamps();
    // }

    // public function permissions()
    // {
    //     return $this->belongsToMany(
    //         Permission::class,
    //         'role_permissions',
    //         'role_id',
    //         'permission_id'
    //     )->withPivot('module_id')->withTimestamps();
    // }
}
