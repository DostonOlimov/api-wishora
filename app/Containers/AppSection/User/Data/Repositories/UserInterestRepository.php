<?php

namespace App\Containers\AppSection\User\Data\Repositories;

use App\Containers\AppSection\User\Models\UserInterest;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of UserInterest
 *
 * @extends ParentRepository<TModel>
 */
final class UserInterestRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
