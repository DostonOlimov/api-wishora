<?php

namespace App\Containers\AppSection\File\Actions;

use App\Containers\AppSection\File\Tasks\DeleteFileTask;
use App\Containers\AppSection\File\Tasks\DeleteFileTaskById;
use App\Containers\AppSection\File\Tasks\FindFileByCodeTask;
use App\Containers\AppSection\File\Tasks\FindFileByIdTask;
use App\Ship\Exceptions\DeleteResourceFailedException;
use App\Ship\Exceptions\NotFoundException;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Support\Facades\Storage;

class DeleteFileActionById extends ParentAction
{
    public function __construct(
        private readonly DeleteFileTaskById $deleteFileTask,
        private readonly FindFileByIdTask $findFileByIdTask,
    )
    {
    }

    /**
     * @throws DeleteResourceFailedException
     * @throws NotFoundException
     */
    public function run($id): bool
    {
        $file = $this->findFileByIdTask->run($id);
        if(Storage::disk('files')->exists($file->path))
            Storage::disk('files')->delete($file->path);
        return $this->deleteFileTask->run($id);
    }
}
