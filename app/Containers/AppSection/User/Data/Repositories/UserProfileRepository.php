<?php

namespace App\Containers\AppSection\User\Data\Repositories;

use App\Containers\AppSection\User\Models\UserProfile;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of UserProfile
 *
 * @extends ParentRepository<TModel>
 */
final class UserProfileRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
