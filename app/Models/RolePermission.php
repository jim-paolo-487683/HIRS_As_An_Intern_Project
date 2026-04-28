<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class RolePermission extends Pivot
{
    protected $table = 'role_permissions';

    protected $fillable = [
        'role_uuid',
        'permission_uuid',
        'module_uuid',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_uuid', 'uuid');
    }

    public function permission()
    {
        return $this->belongsTo(Permission::class, 'permission_uuid', 'uuid');
    }
}