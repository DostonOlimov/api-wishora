<?php

namespace App\Containers\AppSection\Dream\Models;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class DreamReaction extends ParentModel
{
    protected $table = 'dream.dream_reactions';
    
    protected $fillable = [
        'dream_id',
        'user_id',
        'reaction',
    ];
    
    public function dream(): BelongsTo
    {
        return $this->belongsTo(Dream::class);
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}