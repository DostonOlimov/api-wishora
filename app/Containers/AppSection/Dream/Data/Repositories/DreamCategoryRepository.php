<?php

namespace App\Containers\AppSection\Dream\Data\Repositories;

use App\Containers\AppSection\Dream\Models\DreamCategory;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of DreamCategory
 *
 * @extends ParentRepository<TModel>
 */
final class DreamCategoryRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
