<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Str;
use App\Models\User;

class RequestRejections extends Model
{
    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['rejectable_type', 'rejectable_id', 'rejected_by', 'reason', 'rejection_date'];

    public function rejectable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'rejected_by', 'uuid');
    }

    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($request_rejection) {
            // Generate only if not set manually
            if (empty($request_rejection->uuid)) {
                $request_rejection->uuid = (string) Str::uuid();
            }
        });
    }
}
