<?php

namespace App\Containers\AppSection\Dream\Models;

use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class DreamCategories extends ParentModel
{
    protected $table = 'dream.dream_categories';
    
    protected $fillable = [
        'name',
        'slug',
    ];
    
    public function dreams(): BelongsToMany
    {
        return $this->belongsToMany(Dream::class, 'dream.dream_category', 'category_id', 'dream_id');
    }
}
