<?php

namespace App\Containers\AppSection\User\Exceptions;

use App\Ship\Parents\Exceptions\HttpException as ParentHttpException;
use Symfony\Component\HttpFoundation\Response;

final class UserNotFoundException extends ParentHttpException
{
    public static function notFoundByEmail(string $message = 'User not found with given email!'): self
    {
        return new self(Response::HTTP_NOT_FOUND, $message);
    }
}
