<?php

namespace App\Containers\AppSection\File\Data\Criterias;
use App\Ship\Parents\Criterias\Criteria as ParentCriteria;
use Prettus\Repository\Contracts\RepositoryInterface as PrettusRepositoryInterface;

class WhereNumberNotNullCriteria extends ParentCriteria
{
    public function __construct(
    ) {
    }

    public function apply($model, PrettusRepositoryInterface $repository)
    {
        return $model->whereNotNull('number');
    }
}