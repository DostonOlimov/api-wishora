<?php

namespace App\Containers\AppSection\Dream\Tests\Functional\API;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Tests\Functional\ApiTestCase;
use App\Containers\AppSection\Dream\UI\API\Controllers\FindDreamByIdController;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class FindDreamByIdTest extends ApiTestCase
{
    public function testFindDream(): void
    {
        $this->actingAs(User::factory()->createOne());
        $dream = Dream::factory()->createOne();

        $response = $this->getJson(action(FindDreamByIdController::class, ['id' => $dream->getHashedKey()]));

        $response->assertOk();
        $response->assertJson(
            fn (AssertableJson $json) =>
                $json->has('data')
                    ->where('data.id', $dream->getHashedKey())
                    ->etc()
        );
    }
}
