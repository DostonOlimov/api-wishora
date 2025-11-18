<?php

namespace App\Containers\AppSection\Dream\Data\Repositories;

use App\Containers\AppSection\Dream\Models\DreamComment;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

/**
 * @template TModel of DreamComment
 *
 * @extends ParentRepository<TModel>
 */
final class DreamCommentRepository extends ParentRepository
{
    protected $fieldSearchable = [
        // 'id' => '=',
    ];
}
