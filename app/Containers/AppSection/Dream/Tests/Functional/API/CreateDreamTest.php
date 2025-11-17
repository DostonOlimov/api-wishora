<?php

namespace App\Containers\AppSection\Dream\Tests\Functional\API;

use App\Containers\AppSection\Dream\Tests\Functional\ApiTestCase;
use App\Containers\AppSection\Dream\UI\API\Controllers\CreateDreamController;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class CreateDreamTest extends ApiTestCase
{
    public function testCreateDream(): void
    {
        $this->actingAs(User::factory()->createOne());
        $data = [
            // TODO: test
            // 'something' => 'value',
        ];

        $response = $this->postJson(action(CreateDreamController::class), $data);

        $response->assertCreated();
        $response->assertJson(
            fn (AssertableJson $json) =>
                $json->has('data')
                    ->where('data.type', 'Dream')
                    // ->where('data.something', $data['something'])
                    ->etc()
        );
    }
}
