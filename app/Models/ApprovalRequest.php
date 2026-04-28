<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ApprovalRequest extends Model
{
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'approval_workflow_uuid',
        'approvable_type',
        'approvable_uuid',
        'requested_by_user_uuid',
        'status',
        'current_step',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->uuid ??= (string) Str::uuid();
        });
    }

    public function workflow()
    {
        return $this->belongsTo(
            ApprovalWorkflow::class,
            'approval_workflow_uuid',
            'uuid'
        );
    }

    // public function actions()
    // {
    //     return $this->hasMany(
    //         ApprovalAction::class,
    //         'approval_request_uuid',
    //         'uuid'
    //     );
    // }

}
