<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ApprovalWorkflow extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'company_uuid',
        'code',
        'name',
        'is_active',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->uuid ??= (string) Str::uuid();
        });
    }

    // Steps in this workflow
    public function steps()
    {
        return $this->hasMany(
            ApprovalWorkflowStep::class,
            'approval_workflow_uuid',
            'uuid'
        )->orderBy('step_order');
    }

    public function getRouteKeyName()
    {
        return 'uuid';
    }
}
