<?php

namespace App\Containers\AppSection\Dream\Data\Repositories;

use App\Containers\AppSection\Dream\Models\DreamCategories;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of DreamCategories
 *
 * @extends ParentRepository<TModel>
 */
final class DreamCategoriesRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
