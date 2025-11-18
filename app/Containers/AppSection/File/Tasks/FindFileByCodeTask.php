<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Containers\AppSection\File\Models\File;
use App\Ship\Exceptions\NotFoundException;
use App\Ship\Parents\Tasks\Task as ParentTask;

class FindFileByCodeTask extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    ) {}

    /**
     * @param mixed $code
     *
     * @throws NotFoundException
     */
    public function run(string $code): File
    {
        try {
            return File::query()->whereCode($code)->firstOrFail();
        } catch (\Exception) {
            throw new NotFoundException();
        }
    }
}
