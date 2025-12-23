@extends('layouts.app')
@section('title','Log Match')

@section('content')
<h1 class="text-3xl font-bold mb-6">Log Match</h1>

@if ($errors->any())
  <div class="mb-6 rounded-lg bg-rose-900/30 border border-rose-700 p-4">
    <ul class="list-disc pl-6 text-rose-300 text-sm">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form method="POST" action="{{ route('matches.store') }}" class="grid gap-4 md:grid-cols-2 rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
  @csrf

  <label class="block">
    <span class="text-sm text-zinc-400">Date</span>
    <input type="date" name="played_on" value="{{ old('played_on', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" required>
  </label>

  <label class="block">
    <span class="text-sm text-zinc-400">Opponent</span>
    <input type="text" name="opponent" value="{{ old('opponent') }}" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" required>
  </label>

  <label class="block">
    <span class="text-sm text-zinc-400">Scoreline</span>
    <input type="text" name="scoreline" value="{{ old('scoreline') }}" placeholder="6-4 3-6 10-7" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" required>
  </label>

  <label class="block">
    <span class="text-sm text-zinc-400">Result</span>
    <select name="result" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" required>
      <option value="Win"  @selected(old('result')==='Win')>Win</option>
      <option value="Loss" @selected(old('result')==='Loss')>Loss</option>
    </select>
  </label>

  <label class="block">
    <span class="text-sm text-zinc-400">Surface</span>
    <select name="surface" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">
      <option value="">Select surface</option>
      <option value="Hard" @selected(old('surface') === 'Hard')>Hard</option>
      <option value="Clay" @selected(old('surface') === 'Clay')>Clay</option>
      <option value="Grass" @selected(old('surface') === 'Grass')>Grass</option>
    </select>
  </label>

  <label class="block">
    <span class="text-sm text-zinc-400">Location</span>
    <input type="text" name="location" value="{{ old('location') }}" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">
  </label>

  <label class="block">
    <span class="text-sm text-zinc-400">Duration (min)</span>
    <input type="number" name="duration_min" value="{{ old('duration_min') }}" min="1" max="600" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">
  </label>

  <label class="block md:col-span-2">
    <span class="text-sm text-zinc-400">Notes</span>
    <textarea name="notes" rows="4" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150">{{ old('notes') }}</textarea>
  </label>

  <div class="md:col-span-2 flex gap-3">
    <button type="submit" class="rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">Save</button>
    <a href="{{ route('matches') }}" class="underline text-zinc-300 hover:text-white transition-colors duration-150">Cancel</a>
  </div>
</form>
@endsection
