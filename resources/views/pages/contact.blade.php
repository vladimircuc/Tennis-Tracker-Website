@extends('layouts.app')
@section('title','Contact')
@section('content')
<h1 class="text-2xl font-bold mb-4">Contact</h1>
<div class="rounded-2xl bg-zinc-900/60 p-6 ring-1 ring-white/10">
  <form class="grid gap-4 md:grid-cols-2">
    <input class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 placeholder:text-zinc-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" placeholder="Name">
    <input type="email" class="w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 placeholder:text-zinc-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" placeholder="Email">
    <input class="md:col-span-2 w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 placeholder:text-zinc-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" placeholder="Subject">
    <textarea rows="5" class="md:col-span-2 w-full rounded-lg bg-zinc-950 border border-white/10 p-2 text-sm text-zinc-200 placeholder:text-zinc-500 focus:border-lime-400 focus:ring-1 focus:ring-lime-400 focus:outline-none transition-colors duration-150" placeholder="Message"></textarea>
    <button type="button" class="md:col-span-2 rounded-lg bg-lime-400 text-zinc-900 font-medium px-4 py-2 hover:bg-lime-300 transition-colors duration-150">Send (stub)</button>
  </form>
</div>
@endsection
