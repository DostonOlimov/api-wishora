<?php

namespace App\Containers\AppSection\File\Models;

use App\Ship\Parents\Models\Model as ParentModel;

class FileHistory extends ParentModel
{
    /**
     * A resource key to be used in the serialized responses.
     */
    protected string $resourceKey = 'FileHistory';

    protected $table = 'file_histories';

    protected $fillable = [
        'file_id',
        'user_id',
        'action',
        'data'
    ];

    protected $casts = [
        'data' => 'array'
    ];
}
