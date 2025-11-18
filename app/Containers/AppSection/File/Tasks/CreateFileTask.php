<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Containers\AppSection\File\Models\File;
use App\Ship\Exceptions\CreateResourceFailedException;
use App\Ship\Parents\Tasks\Task as ParentTask;

class CreateFileTask extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    ) {}

    /**
     * @throws CreateResourceFailedException
     */
    public function run(array $data): File
    {
        try {
            return File::query()->firstOrCreate([
                'model_type' => $data['model_type'],
                'model_id' => $data['model_id'],
                'source' => $data['source'],
                'type' => $data['type'],
                'path' => $data['path'],
            ],[
                'code' => $data['code'],
                'original_name' => $data['original_name'],
                'mime_type' => $data['mime_type'],
                'extension' => $data['extension'],
                'size' => $data['size'],
            ]);
        } catch (\Exception $exception) {
            throw new CreateResourceFailedException($exception->getMessage());
        }
    }
}
