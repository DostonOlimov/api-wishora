<?php

namespace App\Containers\AppSection\Dream\Models;

use App\Containers\AppSection\File\Models\File;
use App\Ship\Parents\Models\Model as ParentModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class DreamMedia extends ParentModel
{
    protected $table = 'dream.dream_media';
    
    protected $fillable = [
        'dream_id',
        'file_id',
    ];
    
    public function dream(): BelongsTo
    {
        return $this->belongsTo(Dream::class);
    }
    
    public function file(): BelongsTo
    {
        return $this->belongsTo(File::class);
    }
}