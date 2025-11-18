<?php

namespace App\Containers\AppSection\File\Actions;

use App\Containers\AppSection\File\Models\File;
use App\Containers\AppSection\File\Tasks\CreateFileTask;
use App\Containers\AppSection\File\Tasks\StoreFileToFolderTask;
use App\Ship\Exceptions\CreateResourceFailedException;
use App\Ship\Parents\Actions\Action as ParentAction;

class CreateFileAction extends ParentAction
{
    public function __construct(
        private readonly CreateFileTask $createFileTask,
        private readonly StoreFileToFolderTask $storeFileToFolderTask
    ) {}

    /**
     * @throws CreateResourceFailedException
     */
    public function run($params): array
    {
        $res = [];
        foreach ($params['files'] as $item) {
            $resultUploadedFile = $this->storeFileToFolderTask->run($item, $params);
            $data = [
                'model_type' => $params['model_type'],
                'model_id' => $params['model_id'],
                'source' => File::SOURCE_UPLOADED,
                'type' => $params['step_id'],
                'application_step_id' => $params['application_step_id']??null,
            ];
            $res[] = $this->createFileTask->run(array_merge($data, $resultUploadedFile->except('file')->toArray()));
        }
        return $res;

    }
}
