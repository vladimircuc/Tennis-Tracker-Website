<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PracticeSessionsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('practice_sessions')->insert([
            [
                'date' => '2025-09-18',
                'duration_min' => 120,
                'focus' => 'Serve Accuracy',
                'intensity' => 'High',
                'notes' => 'Practiced 2nd serves under pressure, 75% success.',
                'drills_json' => json_encode(['serve_targets' => 5, 'reps' => 60]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => '2025-09-16',
                'duration_min' => 90,
                'focus' => 'Groundstrokes',
                'intensity' => 'Medium',
                'notes' => 'Worked on consistency and cross-court control.',
                'drills_json' => json_encode(['backhand_crosscourt' => 30, 'forehand_downline' => 25]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => '2025-09-14',
                'duration_min' => 60,
                'focus' => 'Footwork',
                'intensity' => 'Low',
                'notes' => 'Light session with agility ladder drills.',
                'drills_json' => json_encode(['ladder_reps' => 10]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
