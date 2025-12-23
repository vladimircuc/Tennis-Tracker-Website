<?php

namespace App\Http\Controllers;

use App\Models\TennisMatch;

class TennisMatchController extends Controller
{
    // /matches → list all matches
    public function index()
    {
        $matches = \App\Models\TennisMatch::where('user_id', auth()->id())
            ->orderByDesc('played_on')
            ->paginate(10);

        return view('pages.matches.index', compact('matches'));
    }

    public function show(\App\Models\TennisMatch $tennisMatch)
    {
        // Block access to others' records
        abort_unless($tennisMatch->user_id === auth()->id(), 403);

        return view('pages.matches.show', ['match' => $tennisMatch]);
    }


    public function create()
    {
        return view('pages.matches.create');
    }

    public function store(\App\Http\Requests\StoreTennisMatchRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $match = \App\Models\TennisMatch::create($data);

        return redirect()
            ->route('matches.show', $match->id)
            ->with('success', 'Match logged successfully.');
    }

    public function edit(\App\Models\TennisMatch $tennisMatch)
    {
        abort_unless($tennisMatch->user_id === auth()->id(), 403);
        return view('pages.matches.edit', ['match' => $tennisMatch]);
    }

    public function update(\App\Http\Requests\StoreTennisMatchRequest $request, \App\Models\TennisMatch $tennisMatch)
    {
        abort_unless($tennisMatch->user_id === auth()->id(), 403);
        
        $data = $request->validated();
        $tennisMatch->update($data);

        return redirect()
            ->route('matches.show', $tennisMatch->id)
            ->with('success', 'Match updated successfully.');
    }

    public function destroy(\App\Models\TennisMatch $tennisMatch)
    {
        abort_unless($tennisMatch->user_id === auth()->id(), 403);
        
        $tennisMatch->delete();

        return redirect()
            ->route('matches')
            ->with('success', 'Match deleted successfully.');
    }
}
