<?php

namespace App\Containers\AppSection\Dream\Tests\Unit\Tasks;

use App\Containers\AppSection\Dream\Events\DreamCreated;
use App\Containers\AppSection\Dream\Tasks\CreateDreamTask;
use App\Containers\AppSection\Dream\Tests\UnitTestCase;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(CreateDreamTask::class)]
final class CreateDreamTaskTest extends UnitTestCase
{
    public function testCreateDream(): void
    {
        Event::fake();
        $data = [];

        $dream = app(CreateDreamTask::class)->run($data);

        $this->assertModelExists($dream);
        Event::assertDispatched(DreamCreated::class);
    }
}
