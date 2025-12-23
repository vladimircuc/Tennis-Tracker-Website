@extends('layouts.app')

@section('title', 'Practice on ' . $session->date)

@section('content')
<div class="max-w-3xl mx-auto py-10">
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-emerald-900/30 border border-emerald-700 p-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <h1 class="text-4xl font-bold mb-4">Practice — {{ $session->focus }}</h1>

    <div class="text-zinc-400 mb-6 space-y-1">
        <p><strong>Date:</strong> {{ $session->date }}</p>
        <p><strong>Duration:</strong> {{ $session->duration_min }} min</p>
        <p><strong>Intensity:</strong> {{ $session->intensity ?? 'N/A' }}</p>
    </div>

    @if($session->notes)
        <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
            <h2 class="text-xl font-semibold mb-2">Notes</h2>
            <p class="text-zinc-300">{{ $session->notes }}</p>
        </div>
    @endif


    <div class="mt-8 flex gap-3">
        <a href="{{ route('practice') }}" class="inline-block underline text-lime-400 hover:text-lime-300 transition-colors duration-150">← Back to Practice</a>
        <a href="{{ route('practice.edit', $session) }}" class="inline-block underline text-zinc-300 hover:text-white transition-colors duration-150">Edit</a>
        <form method="POST" action="{{ route('practice.destroy', $session) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this practice session?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="underline text-red-400 hover:text-red-300 transition-colors duration-150">Delete</button>
        </form>
    </div>
</div>
@endsection
