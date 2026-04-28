<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleFeaturePermission extends Model
{
    protected $table = 'role_feature_permissions';

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }

    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }
}
