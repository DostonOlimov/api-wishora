<?php

namespace App\Containers\AppSection\User\Models;

use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class UserProfile extends ParentModel
{
    protected $table = 'profile.user_profiles';
    protected $fillable = [
        'user_id',
        'bio',
        'avatar',
        'cover_photo',
        'location',
        'website',
        'phone',
        'work',
        'education',
        'theme',
        'status',
        'about'
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}