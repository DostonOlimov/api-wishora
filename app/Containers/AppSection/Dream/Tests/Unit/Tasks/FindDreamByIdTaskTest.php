<?php

namespace App\Containers\AppSection\Dream\Tests\Unit\Tasks;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Events\DreamRequested;
use App\Containers\AppSection\Dream\Tasks\FindDreamByIdTask;
use App\Containers\AppSection\Dream\Tests\UnitTestCase;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(FindDreamByIdTask::class)]
final class FindDreamByIdTaskTest extends UnitTestCase
{
    public function testFindDreamById(): void
    {
        Event::fake();
        $dream = Dream::factory()->createOne();

        $foundDream = app(FindDreamByIdTask::class)->run($dream->id);

        $this->assertEquals($dream->id, $foundDream->id);
        Event::assertDispatched(DreamRequested::class);
    }
}
