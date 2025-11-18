<?php

namespace App\Containers\AppSection\Dream\Data\Repositories;

use App\Containers\AppSection\Dream\Models\DreamType;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of DreamType
 *
 * @extends ParentRepository<TModel>
 */
final class DreamTypeRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
