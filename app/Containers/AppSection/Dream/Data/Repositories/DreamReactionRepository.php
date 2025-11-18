<?php

namespace App\Containers\AppSection\Dream\Data\Repositories;

use App\Containers\AppSection\Dream\Models\DreamReaction;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of DreamReaction
 *
 * @extends ParentRepository<TModel>
 */
final class DreamReactionRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
