<?php

namespace App\Containers\AppSection\SocialAuth\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class GoogleLoginRequest extends ParentRequest
{
    protected array $access = [
        'permissions' => '',
        'roles' => '',
    ];

    protected array $decode = [
        // ...
    ];

    public function rules(): array
    {
        return [
            'access_token' => 'required|string',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}