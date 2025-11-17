<?php

namespace App\Containers\AppSection\Dream\Tests\Unit\Tasks;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Events\DreamDeleted;
use App\Containers\AppSection\Dream\Tasks\DeleteDreamTask;
use App\Containers\AppSection\Dream\Tests\UnitTestCase;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(DeleteDreamTask::class)]
final class DeleteDreamTaskTest extends UnitTestCase
{
    public function testDeleteDream(): void
    {
        Event::fake();
        $dream = Dream::factory()->createOne();

        $result = app(DeleteDreamTask::class)->run($dream->id);

        $this->assertEquals(1, $result);
        Event::assertDispatched(DreamDeleted::class);
    }
}
