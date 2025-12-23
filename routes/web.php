<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TipController;
use App\Http\Controllers\TennisMatchController;
use App\Http\Controllers\PracticeSessionController;

// Home
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        $thisWeekStart = now()->startOfWeek()->format('Y-m-d');
        $thisWeekEnd = now()->endOfWeek()->format('Y-m-d');
        
        // This week stats
        $sessionsThisWeek = \App\Models\PracticeSession::where('user_id', $user->id)
            ->whereBetween('date', [$thisWeekStart, $thisWeekEnd])
            ->count();
            
        $matchesThisWeek = \App\Models\TennisMatch::where('user_id', $user->id)
            ->whereBetween('played_on', [$thisWeekStart, $thisWeekEnd])
            ->count();
            
        $totalMinutes = \App\Models\PracticeSession::where('user_id', $user->id)
            ->whereBetween('date', [$thisWeekStart, $thisWeekEnd])
            ->sum('duration_min');
        
        // Overall stats
        $totalSessions = \App\Models\PracticeSession::where('user_id', $user->id)->count();
        $totalMatches = \App\Models\TennisMatch::where('user_id', $user->id)->count();
        $totalPracticeMinutes = \App\Models\PracticeSession::where('user_id', $user->id)->sum('duration_min');
        
        // Win/Loss stats
        $wins = \App\Models\TennisMatch::where('user_id', $user->id)->where('result', 'Win')->count();
        $losses = \App\Models\TennisMatch::where('user_id', $user->id)->where('result', 'Loss')->count();
        $winRate = $totalMatches > 0 ? round(($wins / $totalMatches) * 100, 1) : 0;
        
        // Last 12 weeks data for charts
        $weeksData = [];
        for ($i = 11; $i >= 0; $i--) {
            $weekStart = now()->subWeeks($i)->startOfWeek()->format('Y-m-d');
            $weekEnd = now()->subWeeks($i)->endOfWeek()->format('Y-m-d');
            $weekLabel = now()->subWeeks($i)->startOfWeek();
            
            $weeksData[] = [
                'week' => $weekLabel->format('M d'),
                'sessions' => \App\Models\PracticeSession::where('user_id', $user->id)
                    ->whereBetween('date', [$weekStart, $weekEnd])
                    ->count(),
                'minutes' => \App\Models\PracticeSession::where('user_id', $user->id)
                    ->whereBetween('date', [$weekStart, $weekEnd])
                    ->sum('duration_min') ?? 0,
                'matches' => \App\Models\TennisMatch::where('user_id', $user->id)
                    ->whereBetween('played_on', [$weekStart, $weekEnd])
                    ->count(),
            ];
        }
        
        // Last 6 months match results
        $monthsData = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthStart = now()->subMonths($i)->startOfMonth()->format('Y-m-d');
            $monthEnd = now()->subMonths($i)->endOfMonth()->format('Y-m-d');
            $monthLabel = now()->subMonths($i)->startOfMonth();
            
            $monthMatches = \App\Models\TennisMatch::where('user_id', $user->id)
                ->whereBetween('played_on', [$monthStart, $monthEnd])
                ->get();
            
            $monthsData[] = [
                'month' => $monthLabel->format('M Y'),
                'wins' => $monthMatches->where('result', 'Win')->count(),
                'losses' => $monthMatches->where('result', 'Loss')->count(),
            ];
        }
        
        // Recent activity
        $recentMatches = \App\Models\TennisMatch::where('user_id', $user->id)
            ->orderByDesc('played_on')
            ->limit(5)
            ->get();
            
        $recentPractice = \App\Models\PracticeSession::where('user_id', $user->id)
            ->orderByDesc('date')
            ->limit(5)
            ->get();
        
        // Focus areas
        $focusAreas = \App\Models\PracticeSession::where('user_id', $user->id)
            ->whereNotNull('focus')
            ->selectRaw('focus, COUNT(*) as count')
            ->groupBy('focus')
            ->orderByDesc('count')
            ->limit(5)
            ->get();
            
        return view('pages.home', compact(
            'sessionsThisWeek', 'matchesThisWeek', 'totalMinutes',
            'totalSessions', 'totalMatches', 'totalPracticeMinutes',
            'wins', 'losses', 'winRate',
            'weeksData', 'monthsData',
            'recentMatches', 'recentPractice', 'focusAreas'
        ));
    }
    return view('pages.home');
})->name('home');


// Contact (static)
Route::view('/contact', 'pages.contact')->name('contact');

// Tips (public list)
Route::get('/tips', [TipController::class, 'index'])->name('tips');

// Tip management (auth-only) - specific routes must come before parameterized routes
Route::middleware('auth')->group(function () {
    Route::get('/tips/create', [TipController::class, 'create'])->name('tips.create');
    Route::post('/tips', [TipController::class, 'store'])->name('tips.store');
    Route::get('/tips/{tip}/edit', [TipController::class, 'edit'])->name('tips.edit');
    Route::put('/tips/{tip}', [TipController::class, 'update'])->name('tips.update');
    Route::delete('/tips/{tip}', [TipController::class, 'destroy'])->name('tips.destroy');
});

// Tips detail (public) - must come after specific routes like /tips/create
Route::get('/tips/{tip}', [TipController::class, 'show'])->name('tips.show');

// Auth-only: Matches + Practice (create/store/list/detail/edit/delete)
Route::middleware('auth')->group(function () {
    // Matches
    Route::get('/matches/create', [TennisMatchController::class, 'create'])->name('matches.create');
    Route::post('/matches',        [TennisMatchController::class, 'store'])->name('matches.store');
    Route::get('/matches',         [TennisMatchController::class, 'index'])->name('matches');
    Route::get('/matches/{tennisMatch}', [TennisMatchController::class, 'show'])
        ->whereNumber('tennisMatch')->name('matches.show');
    Route::get('/matches/{tennisMatch}/edit', [TennisMatchController::class, 'edit'])
        ->whereNumber('tennisMatch')->name('matches.edit');
    Route::put('/matches/{tennisMatch}', [TennisMatchController::class, 'update'])
        ->whereNumber('tennisMatch')->name('matches.update');
    Route::delete('/matches/{tennisMatch}', [TennisMatchController::class, 'destroy'])
        ->whereNumber('tennisMatch')->name('matches.destroy');

    // Practice
    Route::get('/practice/create', [PracticeSessionController::class, 'create'])->name('practice.create');
    Route::post('/practice',       [PracticeSessionController::class, 'store'])->name('practice.store');
    Route::get('/practice',        [PracticeSessionController::class, 'index'])->name('practice');
    Route::get('/practice/{practiceSession}', [PracticeSessionController::class, 'show'])
        ->whereNumber('practiceSession')->name('practice.show');
    Route::get('/practice/{practiceSession}/edit', [PracticeSessionController::class, 'edit'])
        ->whereNumber('practiceSession')->name('practice.edit');
    Route::put('/practice/{practiceSession}', [PracticeSessionController::class, 'update'])
        ->whereNumber('practiceSession')->name('practice.update');
    Route::delete('/practice/{practiceSession}', [PracticeSessionController::class, 'destroy'])
        ->whereNumber('practiceSession')->name('practice.destroy');
});

// Breeze auth routes (login, register, etc.)
require __DIR__.'/auth.php';

// Optional: Breeze's /dashboard → our home (kept to avoid broken links after login)
Route::get('/dashboard', fn () => redirect()->route('home'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Custom 404
Route::fallback(fn () => response()->view('errors.404', [], 404));
