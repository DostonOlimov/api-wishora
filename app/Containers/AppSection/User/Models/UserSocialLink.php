<?php

namespace App\Containers\AppSection\User\Models;

use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class UserSocialLink extends ParentModel
{
    protected $table = 'profile.user_social_links';
    protected $fillable = [
        'user_id',
        'platform',
        'url',
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
