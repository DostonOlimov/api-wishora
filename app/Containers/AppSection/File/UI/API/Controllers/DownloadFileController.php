<?php

namespace App\Containers\AppSection\File\UI\API\Controllers;

use Apiato\Core\Exceptions\InvalidTransformerException;
use App\Containers\AppSection\File\Actions\DownloadFileAction;
use App\Containers\AppSection\File\UI\API\Requests\FindFileByIdRequest;
use App\Ship\Exceptions\NotFoundException;
use App\Ship\Parents\Controllers\ApiController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadFileController extends ApiController
{
    public function __construct(
        private readonly DownloadFileAction $action
    )
    {
    }

    /**
     * @throws InvalidTransformerException|NotFoundException
     */
    public function __invoke($code)
    {
        return $this->action->run($code);
    }
}
