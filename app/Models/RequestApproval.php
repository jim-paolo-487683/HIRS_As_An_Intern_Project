<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;
use App\Models\User;

class RequestApproval extends Model
{

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['approvable_type', 'approvable_id', 'approved_by', 'approval_date','approval_sign'];

    public function approvable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'approved_by', 'uuid');
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($request_approval) {
            // Generate only if not set manually
            if (empty($request_approval->uuid)) {
                $request_approval->uuid = (string) Str::uuid();
            }
        });
    }
}
