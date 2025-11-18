<?php

namespace App\Containers\AppSection\File\UI\API\Transformers;

use App\Containers\AppSection\Application\UI\API\Transformers\ApplicationTransformer;
use App\Containers\AppSection\File\Models\File;
use App\Ship\Parents\Transformers\Transformer as ParentTransformer;
use League\Fractal\Resource\Item;

class FileTransformer extends ParentTransformer
{
    protected $relations = [
    ];

    protected $load = [];

    public function transform(File $file): array
    {
        $response = [
            'object' => $file->getResourceKey(),
            'id' => $file->getHashedKey(),
            'code' => $file->code,
            'mime_type' => $file->mime_type,
            'original_name' => $file->original_name,
            'number' => $file->number,
            'number_date' => $file->number_date,
            'type' => $file->type,
            'size' => $file->size,
            'model_type' => $file->model_type,
            'model_id' => $file->model_id,
            'application_step_id' => $file->application_step_id,
            'status' => $file->status,
            'md5sum' => $file->md5sum,
            'in_queue' => $file->in_queue,
            'created_at' => $file->created_at,
            'updated_at' => $file->updated_at,
        ];

        return ifAdmin([
            'real_id' => $file->id,
            'readable_created_at' => $file->created_at?->diffForHumans(),
            'readable_updated_at' => $file->updated_at?->diffForHumans(),
        ], $response);
    }
}
