<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TipsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tips')->insert([
            [
                'title' => 'Master Your Serve Consistency',
                'slug' => 'serve-consistency',
                'excerpt' => 'Learn how to serve consistently under pressure.',
                'body' => 'Focus on your toss and rhythm. Practice with a target each day to improve accuracy.',
                'category' => 'Serve',
                'difficulty' => 'Intermediate',
                'published_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Improve Footwork with Ladder Drills',
                'slug' => 'footwork-ladder-drills',
                'excerpt' => 'Better positioning starts with faster feet.',
                'body' => 'Ladder drills help improve coordination and balance. Spend 15 minutes daily on quick steps.',
                'category' => 'Footwork',
                'difficulty' => 'Beginner',
                'published_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Winning Mindset: Staying Focused',
                'slug' => 'mental-game-focus',
                'excerpt' => 'Your mind controls your match — here’s how to stay composed.',
                'body' => 'Take deep breaths before every serve. Avoid focusing on errors; focus on the next point.',
                'category' => 'Mindset',
                'difficulty' => 'All Levels',
                'published_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
