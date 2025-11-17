<?php

namespace App\Containers\AppSection\Dream\Tests\Unit\Tasks;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Events\DreamsListed;
use App\Containers\AppSection\Dream\Tasks\ListDreamsTask;
use App\Containers\AppSection\Dream\Tests\UnitTestCase;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(ListDreamsTask::class)]
final class ListDreamsTaskTest extends UnitTestCase
{
    public function testListDreams(): void
    {
        Event::fake();
        Dream::factory()->count(3)->create();

        $foundDreams = app(ListDreamsTask::class)->run();

        $this->assertCount(3, $foundDreams);
        $this->assertInstanceOf(LengthAwarePaginator::class, $foundDreams);
        Event::assertDispatched(DreamsListed::class);
    }
}
