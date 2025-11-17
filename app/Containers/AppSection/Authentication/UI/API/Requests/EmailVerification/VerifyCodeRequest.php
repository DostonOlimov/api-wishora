<?php

namespace App\Containers\AppSection\Authentication\UI\API\Requests\EmailVerification;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class VerifyCodeRequest extends ParentRequest
{
    protected array $decode = [
        'id',
    ];

    public function rules(): array
    {
      return [
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6',
        ];
    }

     public function authorize(): bool
    {
        return true;
    }
}
