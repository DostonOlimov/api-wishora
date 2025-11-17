<?php

namespace App\Containers\AppSection\Dream\Tests\Functional\API;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Tests\Functional\ApiTestCase;
use App\Containers\AppSection\Dream\UI\API\Controllers\DeleteDreamController;
use App\Containers\AppSection\User\Models\User;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class DeleteDreamTest extends ApiTestCase
{
    public function testDeleteExistingDream(): void
    {
        $this->actingAs(User::factory()->createOne());
        $dream = Dream::factory()->createOne();

        $response = $this->deleteJson(action(DeleteDreamController::class, ['id' => $dream->getHashedKey()]));

        $response->assertNoContent();
    }
}
