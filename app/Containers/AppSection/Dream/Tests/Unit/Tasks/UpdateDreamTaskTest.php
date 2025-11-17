<?php

namespace App\Containers\AppSection\Dream\Tests\Unit\Tasks;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Events\DreamUpdated;
use App\Containers\AppSection\Dream\Tasks\UpdateDreamTask;
use App\Containers\AppSection\Dream\Tests\UnitTestCase;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(UpdateDreamTask::class)]
final class UpdateDreamTaskTest extends UnitTestCase
{
    // TODO TEST
    public function testUpdateDream(): void
    {
        Event::fake();
        $dream = Dream::factory()->createOne();
        $data = [
            // 'some_field' => 'new_field_data',
        ];

        $updatedDream = app(UpdateDreamTask::class)->run($data, $dream->id);

        $this->assertEquals($dream->id, $updatedDream->id);
        // $this->assertEquals($data['some_field'], $updatedDream->some_field);
        Event::assertDispatched(DreamUpdated::class);
    }
}
