<?php

namespace Modules\User\Entities;

use Illuminate\Database\Eloquent\Model;

class ProfileView extends Model
{
    protected $table = 'profile_views';

    protected $fillable = [
        'user_id',
        'viewer_id',
        'ip_address',
        'user_agent',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    public function user()
    {
        return $this->belongsTo('Modules\User\Entities\User', 'user_id');
    }

    public function viewer()
    {
        return $this->belongsTo('Modules\User\Entities\User', 'viewer_id');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
