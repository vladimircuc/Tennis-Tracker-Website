<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tip;
use App\Models\TennisMatch;
use App\Models\PracticeSession;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TennisTrackerSeeder extends Seeder
{
    public function run(): void
    {
        // Create or get demo user
        $user = User::firstOrCreate(
            ['email' => 'demo@tennistracker.test'],
            [
                'name' => 'Demo Player',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        // Create additional users
        $users = collect([$user]);
        for ($i = 1; $i <= 3; $i++) {
            $users->push(User::firstOrCreate(
                ['email' => "player{$i}@tennistracker.test"],
                [
                    'name' => "Player {$i}",
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]
            ));
        }

        // Create Tips
        $tips = [
            [
                'title' => 'Master Your Serve Consistency',
                'excerpt' => 'Learn how to serve consistently under pressure.',
                'body' => "Consistency in serving is one of the most important skills in tennis. Focus on your ball toss - it should be consistent every time. Practice your serve motion slowly at first, then gradually increase speed. Aim for a specific target on the service box and track your success rate. Remember, a consistent second serve is often more valuable than a powerful but unreliable first serve.\n\nKey points:\n- Keep your toss at the same height\n- Follow through completely\n- Practice daily, even if just 10 minutes\n- Track your first serve percentage",
                'category' => 'Serve',
                'difficulty' => 'Intermediate',
            ],
            [
                'title' => 'Improve Footwork with Ladder Drills',
                'excerpt' => 'Better positioning starts with faster feet.',
                'body' => "Footwork is the foundation of great tennis. Ladder drills help improve coordination, balance, and speed. Spend 15 minutes daily on quick steps, lateral movements, and direction changes. Start slow and focus on form, then gradually increase speed.\n\nTry these drills:\n- Two feet in each box\n- Lateral shuffles\n- In-and-out patterns\n- Single leg hops",
                'category' => 'Footwork',
                'difficulty' => 'Beginner',
            ],
            [
                'title' => 'Winning Mindset: Staying Focused',
                'excerpt' => 'Your mind controls your match - here\'s how to stay composed.',
                'body' => "Mental toughness is crucial in tennis. Take deep breaths before every serve. Avoid focusing on errors; focus on the next point. Develop a pre-serve routine that helps you reset. Visualize successful shots before executing them.\n\nMental strategies:\n- Breathe deeply between points\n- Have a short memory for mistakes\n- Focus on the process, not the score\n- Stay positive and confident",
                'category' => 'Mindset',
                'difficulty' => 'All Levels',
            ],
            [
                'title' => 'Perfect Your Backhand Technique',
                'excerpt' => 'Develop a reliable backhand that wins points.',
                'body' => "A strong backhand can be a game-changer. For a two-handed backhand, keep your non-dominant hand firm. For a one-handed backhand, focus on the follow-through. Practice cross-court and down-the-line shots equally. Work on both defensive and offensive backhands.",
                'category' => 'Groundstrokes',
                'difficulty' => 'Intermediate',
            ],
            [
                'title' => 'Net Play: When to Approach',
                'excerpt' => 'Master the art of coming to the net at the right time.',
                'body' => "Approaching the net requires good judgment. Come in behind a deep, well-placed shot. Move forward quickly but stay balanced. Keep your racket up and be ready for volleys. Practice your approach shots and volleys regularly.",
                'category' => 'Net Play',
                'difficulty' => 'Advanced',
            ],
            [
                'title' => 'Return of Serve Basics',
                'excerpt' => 'Turn defense into offense with better returns.',
                'body' => "Returning serve effectively can neutralize your opponent's advantage. Watch the ball from the moment it leaves your opponent's hand. Take the ball early when possible. Aim for depth and placement over power. Practice returning both first and second serves.",
                'category' => 'Return',
                'difficulty' => 'Intermediate',
            ],
            [
                'title' => 'Building Endurance for Long Matches',
                'excerpt' => 'Stay strong through three sets and beyond.',
                'body' => "Tennis requires both aerobic and anaerobic fitness. Include running, interval training, and court sprints in your routine. Focus on core strength for stability. Stay hydrated and fuel properly during matches. Build your endurance gradually.",
                'category' => 'Fitness',
                'difficulty' => 'All Levels',
            ],
            [
                'title' => 'Reading Your Opponent',
                'excerpt' => 'Learn to anticipate and react faster.',
                'body' => "Watch your opponent's body language, racket position, and court position. Notice patterns in their play. Anticipate based on court positioning. React quickly but don't commit too early. Practice with different playing styles.",
                'category' => 'Strategy',
                'difficulty' => 'Advanced',
            ],
            [
                'title' => 'Improving Your Forehand Power',
                'excerpt' => 'Add more pace without sacrificing control.',
                'body' => "Power comes from proper technique, not just strength. Use your legs and core to generate power. Rotate your hips and shoulders. Follow through completely. Practice hitting through the ball, not at it. Gradually increase pace as your control improves.",
                'category' => 'Groundstrokes',
                'difficulty' => 'Intermediate',
            ],
            [
                'title' => 'Dealing with Pressure Situations',
                'excerpt' => 'Stay calm and execute when it matters most.',
                'body' => "Pressure situations test your mental game. Stick to your game plan. Trust your training and technique. Breathe and stay relaxed. Focus on one point at a time. Remember, your opponent feels pressure too.",
                'category' => 'Mindset',
                'difficulty' => 'All Levels',
            ],
        ];

        foreach ($tips as $tipData) {
            Tip::firstOrCreate(
                ['slug' => Str::slug($tipData['title'])],
                array_merge($tipData, [
                    'published_at' => now()->subDays(rand(0, 60)),
                    'created_at' => now()->subDays(rand(0, 60)),
                    'updated_at' => now(),
                ])
            );
        }

        // Create Practice Sessions for each user
        $focusAreas = [
            'Serve Accuracy', 'Second Serve Consistency', 'Forehand Power',
            'Backhand Control', 'Volley Technique', 'Return of Serve',
            'Footwork', 'Endurance Training', 'Match Play', 'Baseline Consistency',
            'Approach Shots', 'Overhead Smash', 'Drop Shots', 'Lob Practice'
        ];

        $intensities = ['Low', 'Medium', 'High'];

        foreach ($users as $currentUser) {
            // Create practice sessions over the last 90 days
            for ($i = 0; $i < 25; $i++) {
                $date = Carbon::now()->subDays(rand(0, 90));
                PracticeSession::create([
                    'user_id' => $currentUser->id,
                    'date' => $date,
                    'duration_min' => rand(30, 180),
                    'focus' => $focusAreas[array_rand($focusAreas)],
                    'intensity' => $intensities[array_rand($intensities)],
                    'notes' => $this->getRandomPracticeNotes(),
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
        }

        // Create Matches for each user
        $opponents = [
            'Alex Johnson', 'Mark Davis', 'Ethan Lee', 'Chris Wilson',
            'Jordan Martinez', 'Taylor Brown', 'Casey Smith', 'Morgan Taylor',
            'Riley Anderson', 'Quinn Parker', 'Sam Williams', 'Drew Mitchell'
        ];

        $surfaces = ['Hard', 'Clay', 'Grass'];
        $locations = [
            'Lakeland Tennis Center', 'Winter Haven Courts', 'Orlando Sports Club',
            'Tampa Bay Tennis', 'Clearwater Courts', 'St. Petersburg Club',
            'Sarasota Tennis Center', 'Naples Courts'
        ];

        $scorePatterns = [
            ['6-4', '6-3'], ['6-2', '6-4'], ['7-5', '6-4'],
            ['4-6', '6-4', '6-2'], ['6-4', '3-6', '10-7'],
            ['6-1', '6-2'], ['7-6(5)', '6-4'], ['6-3', '6-3'],
            ['4-6', '5-7'], ['3-6', '4-6'], ['5-7', '4-6'],
            ['6-4', '2-6', '4-6'], ['1-6', '2-6']
        ];

        foreach ($users as $currentUser) {
            // Create matches over the last 120 days
            for ($i = 0; $i < 15; $i++) {
                $date = Carbon::now()->subDays(rand(0, 120));
                $scorePattern = $scorePatterns[array_rand($scorePatterns)];
                $scoreline = implode(' ', $scorePattern);
                
                // Determine result based on score
                $result = 'Win';
                if (str_contains($scoreline, '1-6') || str_contains($scoreline, '2-6') || 
                    (count($scorePattern) === 2 && (int)substr($scorePattern[0], 0, 1) < (int)substr($scorePattern[0], 2, 1))) {
                    $result = 'Loss';
                }

                TennisMatch::create([
                    'user_id' => $currentUser->id,
                    'played_on' => $date,
                    'opponent' => $opponents[array_rand($opponents)],
                    'scoreline' => $scoreline,
                    'result' => $result,
                    'surface' => $surfaces[array_rand($surfaces)],
                    'location' => $locations[array_rand($locations)],
                    'duration_min' => rand(60, 150),
                    'notes' => $this->getRandomMatchNotes($result),
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
            }
        }

        $this->command->info('✅ Seeded ' . count($tips) . ' tips');
        $this->command->info('✅ Seeded ' . (25 * count($users)) . ' practice sessions');
        $this->command->info('✅ Seeded ' . (15 * count($users)) . ' matches');
        $this->command->info('✅ Created ' . count($users) . ' users');
    }

    private function getRandomPracticeNotes(): string
    {
        $notes = [
            'Great session today. Felt strong and consistent.',
            'Worked on second serve placement. Need more practice.',
            'Focused on footwork and court positioning.',
            'Practiced cross-court shots. Improved accuracy.',
            'Worked on volleys at the net. Need to be more aggressive.',
            'Good baseline rally practice. Maintained consistency.',
            'Focused on serve and return. Both improving.',
            'Endurance training. Felt good throughout.',
            'Practiced overhead smashes. Need more work.',
            'Worked on drop shots and lobs. Good variety.',
            'Match play practice. Applied techniques well.',
            'Focused on mental game and staying composed.',
        ];
        return $notes[array_rand($notes)];
    }

    private function getRandomMatchNotes(string $result): string
    {
        if ($result === 'Win') {
            $notes = [
                'Strong baseline exchanges and good first serve percentage.',
                'Excellent forehand depth throughout match.',
                'Played consistently and stayed focused.',
                'Good net play and volley execution.',
                'Served well and returned effectively.',
                'Maintained composure under pressure.',
                'Executed game plan perfectly.',
            ];
        } else {
            $notes = [
                'Struggled with returns on second serve.',
                'Need to work on consistency.',
                'Had trouble with opponent\'s serve.',
                'Lost focus in key moments.',
                'Need to improve net play.',
                'Struggled with footwork and positioning.',
                'Good effort but opponent played better.',
            ];
        }
        return $notes[array_rand($notes)];
    }
}

