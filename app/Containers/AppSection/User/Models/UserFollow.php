<?php

namespace App\Containers\AppSection\User\Models;

use App\Ship\Parents\Models\Model as ParentModel;

final class UserFollow extends ParentModel
{
    protected $table = 'profile.user_follows';
    protected $fillable = [
        'user_id',
        'follower_id',
        'followed_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function followers()
    {
        return $this->hasMany(User::class);
    }
}
