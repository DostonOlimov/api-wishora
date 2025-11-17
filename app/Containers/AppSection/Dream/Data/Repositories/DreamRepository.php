<?php

namespace App\Containers\AppSection\Dream\Data\Repositories;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of Dream
 *
 * @extends ParentRepository<TModel>
 */
final class DreamRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
