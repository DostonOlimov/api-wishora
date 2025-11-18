<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Ship\Exceptions\DeleteResourceFailedException;
use App\Ship\Exceptions\NotFoundException;
use App\Ship\Parents\Tasks\Task as ParentTask;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeleteFileTask extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    )
    {
    }

    /**
     * @param mixed $code
     *
     * @throws DeleteResourceFailedException
     * @throws NotFoundException
     */
    public function run($code)
    {
        try {
            return $this->repository->deleteFile($code);
        } catch (ModelNotFoundException) {
            throw new NotFoundException();
        } catch (\Exception) {
            throw new DeleteResourceFailedException();
        }
    }
}
