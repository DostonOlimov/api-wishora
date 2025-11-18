<?php

namespace App\Containers\AppSection\Dream\Data\Repositories;

use App\Containers\AppSection\Dream\Models\DreamMedia;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of DreamMedia
 *
 * @extends ParentRepository<TModel>
 */
final class DreamMediaRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
