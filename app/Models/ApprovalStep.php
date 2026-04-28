<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;

class ApprovalStep extends Model
{
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'approval_chain_id',
        'role_id',
        'level'
    ];

    public function chain()
    {
        return $this->belongsTo(ApprovalChain::class, 'approval_chain_id', 'uuid');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id', 'uuid');
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($approval_step) {
            // Generate only if not set manually
            if (empty($approval_step->uuid)) {
                $approval_step->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
