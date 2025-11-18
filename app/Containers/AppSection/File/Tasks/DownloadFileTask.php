<?php

namespace App\Containers\AppSection\File\Tasks;

use App\Containers\AppSection\File\Data\Repositories\FileRepository;
use App\Ship\Exceptions\NotFoundException;
use App\Ship\Parents\Tasks\Task as ParentTask;
use Exception;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadFileTask extends ParentTask
{
    public function __construct(
        protected readonly FileRepository $repository,
    )
    {
    }

    /**
     * @throws NotFoundException
     */
    public function run($id): BinaryFileResponse
    {
        try {
            $file = $this->repository->find($id);
            $filePath = Storage::disk('files')->path($file->path);
            if (file_exists($filePath)) {
                return response()->download($filePath);
            } else {
                throw new NotFoundException();
            }
        } catch (Exception $exception) {
            throw new NotFoundException($exception->getMessage());
        }
    }
}
