@extends('layouts.app')
@section('title','Home')
@section('content')
@php
use Illuminate\Support\Str;
@endphp

@auth
<!-- Statistics Overview -->
<div class="grid gap-6 md:grid-cols-4 mb-6">
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h3 class="text-sm text-zinc-400 mb-1">Total Sessions</h3>
    <p class="text-3xl font-bold text-lime-400">{{ $totalSessions ?? 0 }}</p>
  </div>
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h3 class="text-sm text-zinc-400 mb-1">Total Matches</h3>
    <p class="text-3xl font-bold text-lime-400">{{ $totalMatches ?? 0 }}</p>
  </div>
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h3 class="text-sm text-zinc-400 mb-1">Win Rate</h3>
    <p class="text-3xl font-bold text-lime-400">{{ $winRate ?? 0 }}%</p>
    <p class="text-xs text-zinc-500 mt-1">{{ $wins ?? 0 }}W - {{ $losses ?? 0 }}L</p>
  </div>
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h3 class="text-sm text-zinc-400 mb-1">Practice Time</h3>
    <p class="text-3xl font-bold text-lime-400">{{ round(($totalPracticeMinutes ?? 0) / 60, 1) }}h</p>
    <p class="text-xs text-zinc-500 mt-1">{{ $totalPracticeMinutes ?? 0 }} minutes</p>
  </div>
</div>

<!-- Charts Row -->
<div class="grid gap-6 md:grid-cols-2 mb-6">
  <!-- Practice Sessions Over Time -->
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h2 class="text-xl font-semibold mb-4">Practice Sessions (Last 12 Weeks)</h2>
    <div class="h-64">
      <canvas id="sessionsChart"></canvas>
    </div>
  </div>

  <!-- Match Results Over Time -->
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h2 class="text-xl font-semibold mb-4">Match Results (Last 6 Months)</h2>
    <div class="h-64">
      <canvas id="matchesChart"></canvas>
    </div>
  </div>
</div>

<!-- Practice Minutes Chart -->
<div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10 mb-6">
  <h2 class="text-xl font-semibold mb-4">Practice Minutes (Last 12 Weeks)</h2>
  <div class="h-64">
    <canvas id="minutesChart"></canvas>
  </div>
</div>

<!-- Focus Areas & Recent Activity -->
<div class="grid gap-6 md:grid-cols-2">
  <!-- Top Focus Areas -->
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h2 class="text-xl font-semibold mb-4">Top Focus Areas</h2>
    @if($focusAreas && $focusAreas->count() > 0)
      <div class="space-y-3">
        @foreach($focusAreas as $focus)
          <div class="flex items-center justify-between">
            <span class="text-zinc-300">{{ $focus->focus }}</span>
            <span class="text-lime-400 font-semibold">{{ $focus->count }} sessions</span>
          </div>
          <div class="w-full bg-zinc-800 rounded-full h-2">
            <div class="bg-lime-400 h-2 rounded-full" style="width: {{ ($focus->count / $focusAreas->first()->count) * 100 }}%"></div>
          </div>
        @endforeach
      </div>
    @else
      <p class="text-zinc-400">No practice data yet. Start logging sessions!</p>
    @endif
  </div>

  <!-- This Week Summary -->
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h2 class="text-xl font-semibold mb-4">This Week</h2>
    <div class="space-y-3">
      <div class="flex items-center justify-between">
        <span class="text-zinc-300">Practice Sessions</span>
        <span class="text-lime-400 font-semibold">{{ $sessionsThisWeek ?? 0 }}</span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-zinc-300">Matches</span>
        <span class="text-lime-400 font-semibold">{{ $matchesThisWeek ?? 0 }}</span>
      </div>
      <div class="flex items-center justify-between">
        <span class="text-zinc-300">Practice Time</span>
        <span class="text-lime-400 font-semibold">{{ $totalMinutes ?? 0 }} min</span>
      </div>
    </div>
  </div>
</div>

<!-- Recent Activity -->
<div class="grid gap-6 md:grid-cols-2 mt-6">
  <!-- Recent Matches -->
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-xl font-semibold">Recent Matches</h2>
      <a href="{{ route('matches') }}" class="text-sm underline text-lime-400 hover:text-lime-300 transition-colors duration-150">View All</a>
    </div>
    @if($recentMatches && $recentMatches->count() > 0)
      <div class="space-y-3">
        @foreach($recentMatches as $match)
          <div class="flex items-center justify-between py-2 border-b border-white/10 last:border-0">
            <div>
              <p class="text-zinc-200 font-medium">{{ $match->opponent }}</p>
              <p class="text-sm text-zinc-400">{{ $match->played_on }} · {{ $match->scoreline }}</p>
            </div>
            @if($match->result === 'Win')
              <span class="px-2 py-1 rounded bg-lime-400 text-zinc-900 text-xs font-medium">Win</span>
            @else
              <span class="px-2 py-1 rounded bg-rose-500/90 text-white text-xs font-medium">Loss</span>
            @endif
          </div>
        @endforeach
      </div>
    @else
      <p class="text-zinc-400">No matches yet. <a href="{{ route('matches.create') }}" class="underline text-lime-400 hover:text-lime-300">Log your first match!</a></p>
    @endif
  </div>

  <!-- Recent Practice -->
  <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-xl font-semibold">Recent Practice</h2>
      <a href="{{ route('practice') }}" class="text-sm underline text-lime-400 hover:text-lime-300 transition-colors duration-150">View All</a>
    </div>
    @if($recentPractice && $recentPractice->count() > 0)
      <div class="space-y-3">
        @foreach($recentPractice as $session)
          <div class="py-2 border-b border-white/10 last:border-0">
            <p class="text-zinc-200 font-medium">{{ $session->focus }}</p>
            <p class="text-sm text-zinc-400">{{ $session->date }} · {{ $session->duration_min }} min · {{ $session->intensity ?? 'N/A' }}</p>
          </div>
        @endforeach
      </div>
    @else
      <p class="text-zinc-400">No practice sessions yet. <a href="{{ route('practice.create') }}" class="underline text-lime-400 hover:text-lime-300">Add your first session!</a></p>
    @endif
  </div>
</div>

<!-- Quick Actions -->
<div class="mt-6 rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
  <h2 class="text-xl font-semibold mb-4">Quick Actions</h2>
  <div class="flex flex-wrap gap-3">
    <a href="{{ route('practice.create') }}" class="rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">+ Add Practice</a>
    <a href="{{ route('matches.create') }}" class="rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">+ Log Match</a>
    <a href="{{ route('tips.create') }}" class="rounded-lg bg-zinc-800 text-zinc-200 font-medium px-4 py-2 hover:bg-zinc-700 transition-colors duration-150">+ Create Tip</a>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Wait for Chart to be available
  if (typeof Chart === 'undefined') {
    console.error('Chart.js is not loaded');
    return;
  }

  // Practice Sessions Chart
  const sessionsCtx = document.getElementById('sessionsChart');
  if (sessionsCtx) {
    const weeksData = @json($weeksData ?? []);
    new Chart(sessionsCtx, {
      type: 'line',
      data: {
        labels: weeksData.map(w => w.week),
        datasets: [{
          label: 'Sessions',
          data: weeksData.map(w => w.sessions),
          borderColor: 'rgb(163, 230, 53)',
          backgroundColor: 'rgba(163, 230, 53, 0.1)',
          tension: 0.4,
          fill: true
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              color: 'rgb(161, 161, 170)'
            },
            grid: {
              color: 'rgba(255, 255, 255, 0.1)'
            }
          },
          x: {
            ticks: {
              color: 'rgb(161, 161, 170)'
            },
            grid: {
              color: 'rgba(255, 255, 255, 0.1)'
            }
          }
        }
      }
    });
  }

  // Match Results Chart
  const matchesCtx = document.getElementById('matchesChart');
  if (matchesCtx) {
    const monthsData = @json($monthsData ?? []);
    new Chart(matchesCtx, {
      type: 'bar',
      data: {
        labels: monthsData.map(m => m.month),
        datasets: [
          {
            label: 'Wins',
            data: monthsData.map(m => m.wins),
            backgroundColor: 'rgba(163, 230, 53, 0.8)',
            borderColor: 'rgb(163, 230, 53)',
            borderWidth: 1
          },
          {
            label: 'Losses',
            data: monthsData.map(m => m.losses),
            backgroundColor: 'rgba(244, 63, 94, 0.8)',
            borderColor: 'rgb(244, 63, 94)',
            borderWidth: 1
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            labels: {
              color: 'rgb(161, 161, 170)'
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              color: 'rgb(161, 161, 170)'
            },
            grid: {
              color: 'rgba(255, 255, 255, 0.1)'
            }
          },
          x: {
            ticks: {
              color: 'rgb(161, 161, 170)'
            },
            grid: {
              color: 'rgba(255, 255, 255, 0.1)'
            }
          }
        }
      }
    });
  }

  // Practice Minutes Chart
  const minutesCtx = document.getElementById('minutesChart');
  if (minutesCtx) {
    const weeksDataMinutes = @json($weeksData ?? []);
    new Chart(minutesCtx, {
      type: 'bar',
      data: {
        labels: weeksDataMinutes.map(w => w.week),
        datasets: [{
          label: 'Minutes',
          data: weeksDataMinutes.map(w => w.minutes),
          backgroundColor: 'rgba(163, 230, 53, 0.6)',
          borderColor: 'rgb(163, 230, 53)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              color: 'rgb(161, 161, 170)'
            },
            grid: {
              color: 'rgba(255, 255, 255, 0.1)'
            }
          },
          x: {
            ticks: {
              color: 'rgb(161, 161, 170)'
            },
            grid: {
              color: 'rgba(255, 255, 255, 0.1)'
            }
          }
        }
      }
    });
  }
});
</script>
@endpush

@else
<!-- Guest View -->
<div class="grid gap-6 md:grid-cols-2">
  <section class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h1 class="text-2xl font-bold mb-2">Welcome to Tennis Tracker</h1>
    <p class="text-zinc-300 mb-4">Track practices, log match results, and watch your progress improve over time.</p>
    <div class="flex gap-3">
      <a href="{{ route('register') }}" class="inline-block rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">Sign Up</a>
      <a href="{{ route('login') }}" class="inline-block rounded-lg bg-zinc-800 text-zinc-200 font-medium px-4 py-2 hover:bg-zinc-700 transition-colors duration-150">Login</a>
    </div>
  </section>
  <section class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
    <h2 class="text-xl font-semibold mb-3">Features</h2>
    <ul class="space-y-2 text-zinc-300">
      <li>✓ Track practice sessions and match results</li>
      <li>✓ View statistics and progress over time</li>
      <li>✓ Read and share tennis tips</li>
      <li>✓ Monitor your improvement with charts</li>
    </ul>
  </section>
</div>
@endauth
@endsection
