<?php

namespace App\Containers\AppSection\User\Data\Repositories;

use App\Containers\AppSection\User\Models\UserFollow;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of UserFollow
 *
 * @extends ParentRepository<TModel>
 */
final class UserFollowRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
