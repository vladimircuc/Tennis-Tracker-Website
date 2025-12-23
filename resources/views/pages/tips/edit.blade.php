@extends('layouts.app')
@section('title', 'Edit Tip')

@section('content')
<div class="max-w-3xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-6">Edit Tip</h1>

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-rose-900/30 border border-rose-700 p-4">
            <ul class="list-disc pl-6 text-rose-300 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tips.update', $tip) }}" class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-zinc-400 mb-1">Title *</label>
            <input type="text" name="title" value="{{ old('title', $tip->title) }}" required
                   class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">
        </div>

        <div>
            <label class="block text-sm text-zinc-400 mb-1">Excerpt</label>
            <input type="text" name="excerpt" value="{{ old('excerpt', $tip->excerpt) }}"
                   class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">
        </div>

        <div>
            <label class="block text-sm text-zinc-400 mb-1">Body *</label>
            <textarea name="body" rows="8" required
                      class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 placeholder:text-zinc-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">{{ old('body', $tip->body) }}</textarea>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm text-zinc-400 mb-1">Category</label>
                <input type="text" name="category" value="{{ old('category', $tip->category) }}"
                       class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">
            </div>

            <div>
                <label class="block text-sm text-zinc-400 mb-1">Difficulty</label>
                <select name="difficulty"
                        class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">
                    <option value="">Select difficulty</option>
                    <option value="Beginner" @selected(old('difficulty', $tip->difficulty) === 'Beginner')>Beginner</option>
                    <option value="Intermediate" @selected(old('difficulty', $tip->difficulty) === 'Intermediate')>Intermediate</option>
                    <option value="Advanced" @selected(old('difficulty', $tip->difficulty) === 'Advanced')>Advanced</option>
                    <option value="All Levels" @selected(old('difficulty', $tip->difficulty) === 'All Levels')>All Levels</option>
                </select>
            </div>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">Update Tip</button>
            <a href="{{ route('tips.show', $tip) }}" class="rounded-lg bg-zinc-800 text-zinc-200 font-medium px-4 py-2 hover:bg-zinc-700 transition-colors duration-150">Cancel</a>
            <form method="POST" action="{{ route('tips.destroy', $tip) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this tip?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg bg-red-600 text-white font-medium px-4 py-2 hover:bg-red-500 transition-colors duration-150">Delete</button>
            </form>
        </div>
    </form>
</div>
@endsection

