@extends('layouts.app')

@section('title', 'Tennis Tips')

@section('content')
<div class="max-w-6xl mx-auto py-10">
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-emerald-900/30 border border-emerald-700 p-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold">Tennis Tips</h1>
        @auth
            <a href="{{ route('tips.create') }}" class="rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">+ Create Tip</a>
        @endauth
    </div>

    @if($tips->count())
        <div class="grid gap-6 md:grid-cols-2">
            @foreach($tips as $tip)
                <div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
                    <h2 class="font-semibold text-xl mb-2">{{ $tip->title }}</h2>
                    <p class="text-zinc-400 mb-3">{{ $tip->excerpt }}</p>
                    <div class="flex items-center justify-between text-sm text-zinc-500">
                        <span>{{ $tip->category ?? 'General' }}</span>
                        <span>{{ $tip->difficulty ?? '' }}</span>
                    </div>
                    <a href="{{ route('tips.show', $tip->slug) }}" class="mt-4 inline-block underline text-lime-400 hover:text-lime-300 transition-colors duration-150">
                        Read more →
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $tips->links() }}
        </div>
    @else
        <p class="text-zinc-400">No tips available yet.</p>
    @endif
</div>
@endsection
