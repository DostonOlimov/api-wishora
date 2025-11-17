<?php

namespace App\Containers\AppSection\Dream\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class FindDreamByIdRequest extends ParentRequest
{
    protected array $decode = [
        'id',
    ];

    public function rules(): array
    {
        return [];
    }
}
