<?php

namespace App\Containers\AppSection\File\UI\API\Controllers;

use Apiato\Core\Exceptions\InvalidTransformerException;
use App\Containers\AppSection\File\Actions\FindFileByIdAction;
use App\Containers\AppSection\File\UI\API\Requests\FindFileByIdRequest;
use App\Containers\AppSection\File\UI\API\Transformers\FileTransformer;
use App\Ship\Exceptions\NotFoundException;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

class FindFileByIdController extends ApiController
{
    public function __construct(
        private readonly FindFileByIdAction $action
    ) {
    }

    /**
     * @param FindFileByIdRequest $request
     * @return JsonResponse
     * @throws NotFoundException
     */
    public function __invoke(FindFileByIdRequest $request): JsonResponse
    {
        $file = $this->action->run($request);

        return $this->success($file, FileTransformer::class)->respond();
    }
}
