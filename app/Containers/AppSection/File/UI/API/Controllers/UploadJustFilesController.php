<?php

namespace App\Containers\AppSection\File\UI\API\Controllers;

use App\Containers\AppSection\File\Actions\CreateFileAction;
use App\Containers\AppSection\File\Models\File;
use App\Containers\AppSection\File\UI\API\Requests\UploadJustFilesRequest;
use App\Containers\AppSection\File\UI\API\Transformers\FileTransformer;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Exceptions\CreateResourceFailedException;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

class UploadJustFilesController extends ApiController
{
    public function __construct(
        private readonly CreateFileAction $action,
    )
    {
    }

    /**
     * @throws CreateResourceFailedException
     */
    public function __invoke(UploadJustFilesRequest $request): JsonResponse
    {
        $data = $request->validated();
        $file = $this->action->run(array_merge($data, [
            'model_type' => File::MODEL_TYPE_JUST_UPLOAD,
            'model_id' => null,
            'source' => File::SOURCE_UPLOADED,
            'application_step_id' => null
        ]));

        return $this->success($file, FileTransformer::class)->respond();
    }
}
