<?php

namespace App\Containers\AppSection\File\Data\Repositories;

use App\Containers\AppSection\File\Models\File;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

class FileRepository extends ParentRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'code' => '=',
    ];

    public function model(): string
    {
        return File::class;
    }

    public function deleteFile($code): bool
    {
        return $this->model->where('code', $code)->delete();
    }
}
