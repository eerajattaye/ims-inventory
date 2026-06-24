<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'Production', 'slug' => 'production', 'color' => '#10b981'],
            ['name' => 'Development', 'slug' => 'development', 'color' => '#6366f1'],
            ['name' => 'Critical', 'slug' => 'critical', 'color' => '#ef4444'],
            ['name' => 'Legacy', 'slug' => 'legacy', 'color' => '#f59e0b'],
            ['name' => 'Cloud', 'slug' => 'cloud', 'color' => '#3b82f6'],
            ['name' => 'On-Premise', 'slug' => 'on-premise', 'color' => '#8b5cf6'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }
    }
}
