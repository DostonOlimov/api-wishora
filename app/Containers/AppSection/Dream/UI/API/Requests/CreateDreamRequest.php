<?php

namespace App\Containers\AppSection\Dream\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class CreateDreamRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [];
    }
}
