@extends('layouts.app')
@section('title','Edit Practice Session')

@section('content')
<h1 class="text-3xl font-bold mb-6">Edit Practice Session</h1>

@if ($errors->any())
  <div class="mb-6 rounded-lg bg-rose-900/30 border border-rose-700 p-4">
    <ul class="list-disc pl-6 text-rose-300 text-sm">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('practice.update', $session) }}" class="grid gap-4 md:grid-cols-2 rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
  @csrf
  @method('PUT')

  <label class="block">
    <span class="text-sm text-zinc-400">Date</span>
    <input type="date" name="date" value="{{ old('date', $session->date) }}" max="{{ date('Y-m-d') }}" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" required>
  </label>

  <label class="block">
    <span class="text-sm text-zinc-400">Duration (min)</span>
    <input type="number" name="duration_min" value="{{ old('duration_min', $session->duration_min) }}" min="1" max="600" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" required>
  </label>

  <label class="block md:col-span-2">
    <span class="text-sm text-zinc-400">Focus</span>
    <input type="text" name="focus" value="{{ old('focus', $session->focus) }}" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" required>
  </label>

  <label class="block">
    <span class="text-sm text-zinc-400">Intensity</span>
    <select name="intensity" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">
      <option value="">Select intensity</option>
      <option value="Low" @selected(old('intensity', $session->intensity) === 'Low')>Low</option>
      <option value="Medium" @selected(old('intensity', $session->intensity) === 'Medium')>Medium</option>
      <option value="High" @selected(old('intensity', $session->intensity) === 'High')>High</option>
    </select>
  </label>

  <label class="block md:col-span-2">
    <span class="text-sm text-zinc-400">Notes</span>
    <textarea name="notes" rows="4" placeholder="What did you work on? What went well? What needs improvement?" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 placeholder:text-zinc-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">{{ old('notes', $session->notes) }}</textarea>
  </label>

  <div class="md:col-span-2 flex gap-3">
    <button type="submit" class="rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">Update Practice</button>
    <a href="{{ route('practice.show', $session) }}" class="rounded-lg bg-zinc-800 text-zinc-200 font-medium px-4 py-2 hover:bg-zinc-700 transition-colors duration-150">Cancel</a>
    <form method="POST" action="{{ route('practice.destroy', $session) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this practice session?');">
      @csrf
      @method('DELETE')
      <button type="submit" class="rounded-lg bg-red-600 text-white font-medium px-4 py-2 hover:bg-red-500 transition-colors duration-150">Delete</button>
    </form>
  </div>
</form>
@endsection

