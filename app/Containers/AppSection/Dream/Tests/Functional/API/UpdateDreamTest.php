<?php

namespace App\Containers\AppSection\Dream\Tests\Functional\API;

use App\Containers\AppSection\Dream\Models\Dream;
use App\Containers\AppSection\Dream\Tests\Functional\ApiTestCase;
use App\Containers\AppSection\Dream\UI\API\Controllers\UpdateDreamController;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class UpdateDreamTest extends ApiTestCase
{
    // TODO: test
    public function testUpdateExistingDream(): void
    {
        $this->actingAs(User::factory()->createOne());
        $dream = Dream::factory()->createOne([
            // 'some_field' => 'new_field_value',
        ]);
        $data = [
            // 'some_field' => 'new_field_value',
        ];

        $response = $this->patchJson(action(UpdateDreamController::class, ['id' => $dream->getHashedKey()]), $data);

        $response->assertOk();
        $response->assertJson(
            fn (AssertableJson $json) =>
                $json->has('data')
                    ->where('data.type', 'Dream')
                    ->where('data.id', $dream->getHashedKey())
                    // ->where('data.some_field', $data['some_field'])
                    ->etc()
        );
    }
}
