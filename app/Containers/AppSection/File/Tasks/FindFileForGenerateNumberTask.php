<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\File\Data\Criterias\WhereNumberNotNullCriteria;
use App\Containers\AppSection\File\Data\Criterias\WhereTypeCriteria;
use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Containers\AppSection\File\Models\File;
use App\Ship\Exceptions\NotFoundException;
use App\Ship\Parents\Tasks\Task as ParentTask;

class FindFileForGenerateNumberTask extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    ) {
    }

    /**
     * @throws NotFoundException
     */
    public function run($type): ?File
    {
        try {
            return $this->repository
                ->pushCriteria(new WhereTypeCriteria($type))
                ->pushCriteria(new WhereNumberNotNullCriteria())
                ->orderBy('created_at', 'desc')->first();
        } catch (\Exception) {
            throw new NotFoundException();
        }
    }
}
