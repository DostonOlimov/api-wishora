<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Containers\AppSection\File\Models\File;
use App\Ship\Parents\Tasks\Task as ParentTask;

class FindFileByHashTask extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    ) {}

    public function run(array $fileData): ?File
    {
        $file = $fileData['file'];
        $md5Hash = md5_file($file->getPathname());

        return $this->repository->findByField('md5sum', $md5Hash)->first();
    }
}
