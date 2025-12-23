<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Tennis Tracker')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-200 min-h-screen flex flex-col">
    <!-- Header -->
    <header class="border-b border-white/10 bg-zinc-950/60 backdrop-blur">
        <div class="max-w-6xl mx-auto flex items-center justify-between py-4 px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold">
                @include('partials.logo')
                <span>Tennis Tracker</span>
            </a>

            <nav class="flex items-center gap-2 text-sm">
                @php
                    $item = fn($name, $route) => [
                      'name'=>$name,'route'=>$route,'active'=> request()->routeIs($route)
                    ];
                    $links = [
                      $item('Home','home'),
                      $item('Tips','tips'),
                      $item('Practice Log','practice'),
                      $item('Match Tracker','matches'),
                      $item('Contact','contact'),
                    ];
                @endphp

                @foreach($links as $l)
                    <a href="{{ route($l['route']) }}"
                       class="px-3 py-1.5 rounded-full transition-colors duration-150
                              {{ $l['active'] ? 'bg-lime-400 text-zinc-900 font-medium hover:bg-lime-300' : 'text-zinc-300 hover:bg-white/10 hover:text-white' }}">
                        {{ $l['name'] }}
                    </a>
                @endforeach

                @auth
                    <span class="mx-2 text-zinc-400 hidden sm:inline">Hi, {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-full transition-colors duration-150 text-zinc-300 hover:bg-white/10 hover:text-white">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-full transition-colors duration-150 text-zinc-300 hover:bg-white/10 hover:text-white">Login</a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 rounded-full transition-colors duration-150 text-zinc-300 hover:bg-white/10 hover:text-white">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Main -->
    <main class="flex-1 px-4">
        {{-- unify page width + spacing; pages can add more if they want --}}
        <div class="max-w-6xl mx-auto py-10">
            @yield('content')
        </div>
    </main>

    <!-- Sticky footer (always at bottom, centered) -->
    <footer class="mt-4 border-t border-white/10">
        <div class="max-w-6xl mx-auto px-4 py-3 text-xs text-zinc-400 text-center">
            © 2025 Tennis Tracker — Semester project
        </div>
    </footer>
    
    @stack('scripts')
</body>
</html>
