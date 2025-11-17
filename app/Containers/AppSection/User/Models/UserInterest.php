<?php

namespace App\Containers\AppSection\User\Models;

use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class UserInterest extends ParentModel
{
    protected $table = 'profile.user_interests';
    protected $fillable = [
        'user_id',
        'interest',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
