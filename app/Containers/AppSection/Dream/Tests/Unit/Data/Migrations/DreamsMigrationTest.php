<?php

namespace App\Containers\AppSection\Dream\Tests\Unit\Data\Migrations;

use App\Containers\AppSection\Dream\Tests\UnitTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
final class DreamsMigrationTest extends UnitTestCase
{
    public function testDreamsTableHasExpectedColumns(): void
    {
        $columns = [
            'id' => 'int8',
            'created_at' => 'timestamp',
            'updated_at' => 'timestamp',
        ];

        $this->assertDatabaseTable('dreams', $columns);
    }
}
