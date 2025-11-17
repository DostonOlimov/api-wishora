<?php

namespace App\Containers\AppSection\Dream\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Dream\Actions\CreateDreamAction;
use App\Containers\AppSection\Dream\Actions\DeleteDreamAction;
use App\Containers\AppSection\Dream\Actions\FindDreamByIdAction;
use App\Containers\AppSection\Dream\Actions\ListDreamsAction;
use App\Containers\AppSection\Dream\Actions\UpdateDreamAction;
use App\Containers\AppSection\Dream\UI\API\Requests\CreateDreamRequest;
use App\Containers\AppSection\Dream\UI\API\Requests\DeleteDreamRequest;
use App\Containers\AppSection\Dream\UI\API\Requests\FindDreamByIdRequest;
use App\Containers\AppSection\Dream\UI\API\Requests\ListDreamsRequest;
use App\Containers\AppSection\Dream\UI\API\Requests\UpdateDreamRequest;
use App\Containers\AppSection\Dream\UI\API\Transformers\DreamTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class Controller extends ApiController
{
    public function create(CreateDreamRequest $request, CreateDreamAction $action): JsonResponse
    {
       $dream = $action->run($request);

       return Response::create($dream, DreamTransformer::class)->created();
    }

    public function findById(FindDreamByIdRequest $request, FindDreamByIdAction $action): JsonResponse
    {
        $dream = $action->run($request);

        return Response::create($dream, DreamTransformer::class)->ok();
    }

    public function list(ListDreamsRequest $request, ListDreamsAction $action): JsonResponse
    {
        $dreams = $action->run($request);

        return Response::create($dreams, DreamTransformer::class)->ok();
    }

    public function update(UpdateDreamRequest $request, UpdateDreamAction $action): JsonResponse
    {
        $dream = $action->run($request);

        return Response::create($dream, DreamTransformer::class)->ok();
    }

    public function delete(DeleteDreamRequest $request, DeleteDreamAction $action): JsonResponse
    {
        $action->run($request);

        return Response::noContent();
    }
}
