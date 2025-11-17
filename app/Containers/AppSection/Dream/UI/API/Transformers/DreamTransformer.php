<?php

namespace App\Containers\AppSection\Dream\UI\API\Transformers;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Ship\Parents\Transformers\Transformer as ParentTransformer;

final class DreamTransformer extends ParentTransformer
{
    protected array $defaultIncludes = [];

    protected array $availableIncludes = [];

    public function transform(Dream $dream): array
    {
        return [
            'type' => $dream->getResourceKey(),
            'id' => $dream->getHashedKey(),
            'created_at' => $dream->created_at,
            'updated_at' => $dream->updated_at,
            'readable_created_at' => $dream->created_at->diffForHumans(),
            'readable_updated_at' => $dream->updated_at->diffForHumans(),
        ];
    }
}
