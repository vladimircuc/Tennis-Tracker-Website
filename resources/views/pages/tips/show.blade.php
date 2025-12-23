@extends('layouts.app')

@section('title', $tip->title)

@section('content')
<div class="max-w-3xl mx-auto py-10">
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-emerald-900/30 border border-emerald-700 p-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    <h1 class="text-4xl font-bold mb-4">{{ $tip->title }}</h1>

    <p class="text-sm text-zinc-500 mb-6">
        Category: {{ $tip->category ?? 'General' }} · Difficulty: {{ $tip->difficulty ?? 'N/A' }}
    </p>

    <article class="prose prose-invert">
        {!! nl2br(e($tip->body)) !!}
    </article>

    <div class="mt-8 flex gap-3">
        <a href="{{ route('tips') }}" class="inline-block underline text-lime-400 hover:text-lime-300 transition-colors duration-150">← Back to Tips</a>
        @auth
            <a href="{{ route('tips.edit', $tip) }}" class="inline-block underline text-zinc-300 hover:text-white transition-colors duration-150">Edit</a>
        @endauth
    </div>
</div>
@endsection
