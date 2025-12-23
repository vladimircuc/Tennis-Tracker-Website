<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatchesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('matches')->insert([
            [
                'played_on' => '2025-09-19',
                'opponent' => 'Alex Johnson',
                'scoreline' => '6-4 3-6 10-7',
                'result' => 'Win',
                'location' => 'Lakeland Tennis Center',
                'surface' => 'Hard',
                'duration_min' => 90,
                'notes' => 'Strong baseline exchanges and good first serve percentage.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'played_on' => '2025-09-15',
                'opponent' => 'Mark Davis',
                'scoreline' => '4-6 5-7',
                'result' => 'Loss',
                'location' => 'Winter Haven Courts',
                'surface' => 'Clay',
                'duration_min' => 80,
                'notes' => 'Struggled with returns on second serve.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'played_on' => '2025-09-10',
                'opponent' => 'Ethan Lee',
                'scoreline' => '6-2 6-3',
                'result' => 'Win',
                'location' => 'Orlando Sports Club',
                'surface' => 'Hard',
                'duration_min' => 70,
                'notes' => 'Excellent forehand depth throughout match.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
