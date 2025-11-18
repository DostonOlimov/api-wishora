<?php

namespace App\Containers\AppSection\Dream\Models;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Dream extends ParentModel
{
    use SoftDeletes;
    
    protected $table = 'dream.dreams';
    
    protected $fillable = [
        'user_id',
        'dream_type_id',
        'title',
        'content',
        'status',
        'visibility',
        'completed_at',
    ];
    
    protected $casts = [
        'completed_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function dreamType(): BelongsTo
    {
        return $this->belongsTo(DreamType::class, 'dream_type_id');
    }
    
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(DreamCategory::class, 'dream.dream_category', 'dream_id', 'category_id');
    }
    
    public function media(): HasMany
    {
        return $this->hasMany(DreamMedia::class, 'dream_id');
    }
    
    public function reactions(): HasMany
    {
        return $this->hasMany(DreamReaction::class, 'dream_id');
    }
    
    public function comments(): HasMany
    {
        return $this->hasMany(DreamComment::class, 'dream_id');
    }
}