<?php

namespace App\Containers\AppSection\Dream\Data\Seeders;

use App\Ship\Parents\Seeders\Seeder as ParentSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class DreamCategorySeeder extends ParentSeeder
{
    public function run(): void
    {
        $categories = [
            'Goals', 'Ambitions', 'Visions', 'Aspirations', 'Self-Improvement', 'Habits', 'Milestones',
            'Personal Growth', 'Health', 'Fitness', 'Wellness', 'Creativity', 'Career Growth', 'Entrepreneurship',
            'Financial Success', 'Education', 'Skills Development', 'Relationships', 'Family', 'Travel', 'Adventure',
            'Spirituality', 'Legacy', 'Purpose'
        ];

        foreach ($categories as $name) {
            DB::table('dream.dream_categories')->insert([
                'name' => $name,
                'slug' => Str::slug($name),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
