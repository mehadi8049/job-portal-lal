<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Model;

class MobileOtp extends Model
{
    protected $table = 'mobile_otps';

    protected $fillable = [
        'user_id',
        'mobile',
        'code_hash',
        'purpose',
        'attempts',
        'expires_at',
        'verified_at',
    ];

    protected $dates = [
        'expires_at',
        'verified_at',
        'created_at',
        'updated_at',
    ];

    protected $hidden = [
        'code_hash',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at === null || $this->expires_at->isPast();
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }
}
