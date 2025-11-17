<?php

namespace App\Containers\AppSection\User\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

class CheckEmailRegisteredRequest extends ParentRequest
{
    protected array $decode = [];

    protected array $urlParameters = [
        'email',
    ];

    public function rules(): array
    {
        return [
            'email' => ['required'],
        ];
    }
    
    public function authorize(): bool
    {
        return true;
    }
}