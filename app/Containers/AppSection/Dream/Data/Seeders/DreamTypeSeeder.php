<?php

namespace App\Containers\AppSection\Dream\Data\Seeders;

use App\Ship\Parents\Seeders\Seeder as ParentSeeder;
use Illuminate\Support\Facades\DB;

final class DreamTypeSeeder extends ParentSeeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Dream', 'slug' => 'dream', 'editable_for_minutes' => 24*60],
            ['name' => 'Wish', 'slug' => 'wish', 'editable_for_minutes' => 30],
            ['name' => 'Plan', 'slug' => 'plan',  'editable_for_minutes' => 30],
            ['name' => 'Goal', 'slug' => 'goal', 'editable_for_minutes' => 24*60],
        ];

        DB::table('dream.dream_types')->insert($types);
    }
}
