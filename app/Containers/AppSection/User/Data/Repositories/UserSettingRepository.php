<?php

namespace App\Containers\AppSection\User\Data\Repositories;

use App\Containers\AppSection\User\Models\UserSetting;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of UserSetting
 *
 * @extends ParentRepository<TModel>
 */
final class UserSettingRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
