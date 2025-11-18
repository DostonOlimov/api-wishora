<?php

namespace App\Containers\AppSection\File\Exceptions;

use App\Ship\Parents\Exceptions\Exception as ParentException;
use Symfony\Component\HttpFoundation\Response;

class FileExistsException extends ParentException
{
    protected $code = Response::HTTP_BAD_REQUEST;
    protected $message = 'This file already exists.';
}
