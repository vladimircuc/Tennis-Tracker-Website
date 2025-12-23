<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Auth' }} — Tennis Tracker</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-200 min-h-screen flex flex-col">
  <header class="border-b border-white/10 bg-zinc-950/60 backdrop-blur">
    <div class="max-w-6xl mx-auto flex items-center justify-between py-4 px-4">
      <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold">
        @include('partials.logo')
        <span>Tennis Tracker</span>
      </a>
      <nav class="text-sm">
        <a href="{{ route('home') }}" class="text-zinc-300 hover:text-white hover:underline transition-colors duration-150">Home</a>
      </nav>
    </div>
  </header>

  <main class="flex-1 px-4">
    <div class="max-w-md mx-auto py-10">
      {{ $slot }}
    </div>
  </main>

  <footer class="mt-4 border-t border-white/10">
    <div class="max-w-6xl mx-auto px-4 py-3 text-xs text-zinc-400 text-center">
      © 2025 Tennis Tracker — Semester project
    </div>
  </footer>
</body>
</html>
