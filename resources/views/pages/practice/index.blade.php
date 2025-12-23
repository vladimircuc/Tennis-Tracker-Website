@extends('layouts.app')

@section('title', 'Practice Log')

@section('content')
<div class="max-w-6xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6">Practice Log</h1>

    {{-- flash success --}}
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-emerald-900/30 border border-emerald-700 p-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    {{-- add button for logged-in users --}}
    @auth
        <div class="mb-4">
            <a href="{{ route('practice.create') }}"
               class="inline-block rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">
                + Add Practice
            </a>
        </div>
    @endauth

    @if($sessions->count())
        <div class="grid gap-6 md:grid-cols-2">
            @foreach($sessions as $session)
                <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
                    <h2 class="font-semibold mb-2">{{ $session->focus }}</h2>
                    <p class="text-zinc-400 mb-3">
                        {{ $session->date }} · {{ $session->duration_min }} min ·
                        {{ $session->intensity ?? 'N/A' }} intensity
                    </p>
                    @if($session->notes)
                        <p class="text-sm text-zinc-300 mb-3">{{ $session->notes }}</p>
                    @endif
                    <a href="{{ route('practice.show', $session->id) }}" class="underline text-lime-400 hover:text-lime-300 transition-colors duration-150">
                        View Details →
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $sessions->links() }}
        </div>
    @else
        <p class="text-zinc-400">No practice sessions logged yet.</p>
    @endif
</div>
@endsection
