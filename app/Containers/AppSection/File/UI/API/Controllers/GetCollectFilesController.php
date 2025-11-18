<?php

namespace App\Containers\AppSection\File\UI\API\Controllers;

use Apiato\Core\Exceptions\CoreInternalErrorException;
use Apiato\Core\Exceptions\InvalidTransformerException;
use App\Containers\AppSection\File\Actions\GetCollectFilesAction;
use App\Containers\AppSection\File\UI\API\Requests\ListFilesRequest;
use App\Containers\AppSection\File\UI\API\Transformers\FileTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;
use Prettus\Repository\Exceptions\RepositoryException;

class GetCollectFilesController extends ApiController
{
    public function __construct(
        private readonly GetCollectFilesAction $action
    )
    {
    }

    /**
     * @throws InvalidTransformerException
     * @throws CoreInternalErrorException
     * @throws RepositoryException
     */
    public function __invoke(ListFilesRequest $request): JsonResponse
    {
        $files = $this->action->run($request);

        return $this->success($files, FileTransformer::class)->respond();
    }
}
