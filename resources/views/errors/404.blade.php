@extends('layouts.app')
@section('title','404')
@section('content')
<h1 class="text-2xl font-bold mb-4">404 — Page Not Found</h1>
<p class="text-zinc-300">Sorry, we couldn’t find that page.</p>
<a href="{{ route('home') }}" class="mt-4 inline-block px-3 py-1.5 rounded-lg border border-white/10 hover:bg-white/10">
  Back to Home
</a>
@endsection
