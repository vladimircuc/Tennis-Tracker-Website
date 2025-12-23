@extends('layouts.app')

@section('title', 'Match Tracker')

@section('content')
<div class="max-w-6xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6">Match Tracker</h1>

    {{-- flash success --}}
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-emerald-900/30 border border-emerald-700 p-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- add button for logged-in users --}}
    @auth
        <div class="mb-4">
            <a href="{{ route('matches.create') }}"
               class="inline-block rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">
                + Log Match
            </a>
        </div>
    @endauth

    @if($matches->count())
        <div class="overflow-x-auto rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-zinc-400 border-b border-white/10">
                        <th class="py-2 pr-4">Date</th>
                        <th class="py-2 pr-4">Opponent</th>
                        <th class="py-2 pr-4">Score</th>
                        <th class="py-2 pr-4">Result</th>
                        <th class="py-2 pr-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach($matches as $match)
                        <tr>
                            <td class="py-2 pr-4">{{ $match->played_on->toDateString() }}</td>
                            <td class="py-2 pr-4">{{ $match->opponent }}</td>
                            <td class="py-2 pr-4">{{ $match->scoreline }}</td>
                            <td class="py-2 pr-4">
                                @if($match->result === 'Win')
                                    <span class="px-2 py-0.5 rounded bg-lime-400 text-zinc-900">Win</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-rose-500/90">Loss</span>
                                @endif
                            </td>
                            <td class="py-2 pr-4">
                                <a href="{{ route('matches.show', $match->id) }}"
                                   class="underline text-lime-400 hover:text-lime-300 transition-colors duration-150">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ $matches->links() }}
        </div>
    @else
        <p class="text-zinc-400">No matches recorded yet.</p>
    @endif
</div>
@endsection
