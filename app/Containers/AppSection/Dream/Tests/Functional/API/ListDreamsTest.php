<?php

namespace App\Containers\AppSection\Dream\Tests\Functional\API;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Tests\Functional\ApiTestCase;
use App\Containers\AppSection\Dream\UI\API\Controllers\ListDreamsController;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class ListDreamsTest extends ApiTestCase
{
    public function testListDreamsByAdmin(): void
    {
        $this->actingAs(User::factory()->createOne());
        Dream::factory()->count(2)->create();

        $response = $this->getJson(action(ListDreamsController::class));

        $response->assertOk();
        $response->assertJson(
            static fn (AssertableJson $json) =>
                $json->has('data', 2)
                    ->etc()
        );
    }
}
