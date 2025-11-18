<?php

namespace App\Containers\AppSection\File\Actions;

use App\Containers\AppSection\File\Models\File;
use App\Containers\AppSection\File\UI\API\Requests\ListFilesRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

class GetCollectFilesAction extends ParentAction
{
    public function __construct()
    {
    }


    public function run(ListFilesRequest $request): mixed
    {
        return File::query()->where('source', File::SOURCE_UPLOADED)->where('type', File::TYPE_FOR_VIDEO_INSTRUCTION)->get();
    }
}
