<?php

namespace App\Containers\AppSection\Dream\Models;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class DreamComment extends ParentModel
{
    protected $table = 'dream.dream_comments';
    
    protected $fillable = [
        'dream_id',
        'user_id',
        'parent_id',
        'content',
    ];
    
    public function dream(): BelongsTo
    {
        return $this->belongsTo(Dream::class);
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function parent(): BelongsTo
    {
        return $this->belongsTo(DreamComment::class, 'parent_id');
    }
    
    public function replies(): HasMany
    {
        return $this->hasMany(DreamComment::class, 'parent_id');
    }
}