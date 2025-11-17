<?php

namespace App\Containers\AppSection\Dream\Tests\Unit\Factories;

use App\Containers\AppSection\Dream\Data\Factories\DreamFactory;
use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(DreamFactory::class)]
final class DreamFactoryTest extends UnitTestCase
{
    public function testCreateDream(): void
    {
        $dream = Dream::factory()->make();

        $this->assertInstanceOf(Dream::class, $dream);
    }
}
