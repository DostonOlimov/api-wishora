<?php

namespace App\Containers\AppSection\File\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

class DeleteFileRequest extends ParentRequest
{
    protected array $access = [
        'permissions' => '',
        'roles' => '',
    ];

//    protected array $decode = [
//        'id',
//    ];

    protected array $urlParameters = [
        'code',
    ];

    public function rules(): array
    {
        return [
             'code' => 'required',
        ];
    }

    public function authorize(): bool
    {
        return $this->check([
            'hasAccess',
        ]);
    }
}
