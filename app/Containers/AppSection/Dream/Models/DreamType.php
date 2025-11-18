<?php

namespace App\Containers\AppSection\Dream\Models;

use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class DreamType extends ParentModel
{
    protected $table = 'dream.dream_types';
    
    protected $fillable = [
        'name',
        'slug',
        'editable_for_minutes',
        'description',
    ];
    
    protected $casts = [
        'editable_for_minutes' => 'integer',
    ];
    
    public function dreams(): HasMany
    {
        return $this->hasMany(Dream::class, 'dream_type_id');
    }
}