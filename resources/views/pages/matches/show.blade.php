@extends('layouts.app')

@section('title', 'Match vs ' . $match->opponent)

@section('content')
<div class="max-w-3xl mx-auto py-10">
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-emerald-900/30 border border-emerald-700 p-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <h1 class="text-4xl font-bold mb-4">Match vs {{ $match->opponent }}</h1>

    <div class="text-zinc-400 mb-6 space-y-1">
        <p><strong>Date:</strong> {{ $match->played_on->toDateString() }}</p>
        <p><strong>Result:</strong> {{ $match->result }}</p>
        <p><strong>Score:</strong> {{ $match->scoreline }}</p>
        <p><strong>Surface:</strong> {{ $match->surface ?? 'N/A' }}</p>
        <p><strong>Location:</strong> {{ $match->location ?? 'N/A' }}</p>
        <p><strong>Duration:</strong> {{ $match->duration_min ?? '—' }} minutes</p>
    </div>

    @if($match->notes)
        <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
            <h2 class="text-xl font-semibold mb-2">Notes</h2>
            <p class="text-zinc-300">{{ $match->notes }}</p>
        </div>
    @endif

    <div class="mt-8 flex gap-3">
        <a href="{{ route('matches') }}" class="inline-block underline text-lime-400 hover:text-lime-300 transition-colors duration-150">← Back to Matches</a>
        <a href="{{ route('matches.edit', $match) }}" class="inline-block underline text-zinc-300 hover:text-white transition-colors duration-150">Edit</a>
        <form method="POST" action="{{ route('matches.destroy', $match) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this match?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="underline text-red-400 hover:text-red-300 transition-colors duration-150">Delete</button>
        </form>
    </div>
</div>
@endsection
