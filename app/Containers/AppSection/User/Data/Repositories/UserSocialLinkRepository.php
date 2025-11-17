<?php

namespace App\Containers\AppSection\User\Data\Repositories;

use App\Containers\AppSection\User\Models\UserSocialLink;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of UserSocialLink
 *
 * @extends ParentRepository<TModel>
 */
final class UserSocialLinkRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
