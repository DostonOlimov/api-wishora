<?php

namespace App\Containers\AppSection\Authentication\Exceptions;

use App\Ship\Parents\Exceptions\HttpException as ParentHttpException;
use Symfony\Component\HttpFoundation\Response;

final class VerifyCodeException extends ParentHttpException
{
    public static function userVerifiedBefore(string $message = 'This user has already been verified!'): self
    {
        return new self(Response::HTTP_CONFLICT, $message);
    }

    public static function codeMismatch(string $message = 'Invalid verification code!'): self
    {
        return new self(Response::HTTP_UNPROCESSABLE_ENTITY, $message);
    }

    public static function codeExpired(string $message = 'Verification code has expired. Please request a new code!'): self
    {
        return new self(Response::HTTP_GONE, $message);
    }
}
