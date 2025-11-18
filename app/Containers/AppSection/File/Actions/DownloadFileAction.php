<?php

namespace App\Containers\AppSection\File\Actions;

use App\Containers\AppSection\File\Tasks\DownloadFileTask;
use App\Containers\AppSection\File\Tasks\GetFileBlobTask;
use App\Containers\AppSection\File\UI\API\Requests\FindFileByIdRequest;
use App\Ship\Exceptions\NotFoundException;
use App\Ship\Parents\Actions\Action as ParentAction;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadFileAction extends ParentAction
{
    public function __construct(
        private readonly GetFileBlobTask $findFileByIdTask,
    )
    {
    }

    /**
     * @throws NotFoundException
     */
    public function run($code)
    {
        return $this->findFileByIdTask->run($code);
    }
}
