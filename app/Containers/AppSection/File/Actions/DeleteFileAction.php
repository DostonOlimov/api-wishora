<?php

namespace App\Containers\AppSection\File\Actions;

use App\Containers\AppSection\File\Tasks\DeleteFileTask;
use App\Containers\AppSection\File\Tasks\FindFileByCodeTask;
use App\Containers\AppSection\File\UI\API\Requests\DeleteFileRequest;
use App\Ship\Exceptions\DeleteResourceFailedException;
use App\Ship\Exceptions\NotFoundException;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Support\Facades\Storage;

class DeleteFileAction extends ParentAction
{
    public function __construct(
        private readonly DeleteFileTask $deleteFileTask,
        private readonly FindFileByCodeTask $findFileByCodeTask,
    )
    {
    }

    /**
     * @throws DeleteResourceFailedException
     * @throws NotFoundException
     */
    public function run($code): bool
    {
        $file = $this->findFileByCodeTask->run($code);
        if(Storage::disk('files')->exists($file->path))
            Storage::disk('files')->delete($file->path);
        return $this->deleteFileTask->run($code);
    }
}
