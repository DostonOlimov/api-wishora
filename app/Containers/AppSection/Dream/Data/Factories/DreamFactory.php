<?php

namespace App\Containers\AppSection\Dream\Data\Factories;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Ship\Parents\Factories\Factory as ParentFactory;

/**
 * @template TModel of Dream
 *
 * @extends ParentFactory<TModel>
 */
final class DreamFactory extends ParentFactory
{
    /** @var class-string<TModel> */
    protected $model = Dream::class;

    public function definition(): array
    {
        return [];
    }
}
