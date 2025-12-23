<?php

namespace App\Http\Controllers;

use App\Models\PracticeSession;

class PracticeSessionController extends Controller
{
    // /practice → list all sessions
    public function index()
    {
        $sessions = \App\Models\PracticeSession::where('user_id', auth()->id())
            ->orderByDesc('date')
            ->paginate(10);

        return view('pages.practice.index', compact('sessions'));
    }

    public function show(\App\Models\PracticeSession $practiceSession)
    {
        abort_unless($practiceSession->user_id === auth()->id(), 403);

        return view('pages.practice.show', ['session' => $practiceSession]);
    }


    public function create()
    {
        return view('pages.practice.create');
    }

    public function store(\App\Http\Requests\StorePracticeSessionRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $session = \App\Models\PracticeSession::create($data);

        return redirect()
            ->route('practice.show', $session->id)
            ->with('success', 'Practice session added.');
    }

    public function edit(\App\Models\PracticeSession $practiceSession)
    {
        abort_unless($practiceSession->user_id === auth()->id(), 403);
        return view('pages.practice.edit', ['session' => $practiceSession]);
    }

    public function update(\App\Http\Requests\StorePracticeSessionRequest $request, \App\Models\PracticeSession $practiceSession)
    {
        abort_unless($practiceSession->user_id === auth()->id(), 403);
        
        $data = $request->validated();
        $practiceSession->update($data);

        return redirect()
            ->route('practice.show', $practiceSession->id)
            ->with('success', 'Practice session updated successfully.');
    }

    public function destroy(\App\Models\PracticeSession $practiceSession)
    {
        abort_unless($practiceSession->user_id === auth()->id(), 403);
        
        $practiceSession->delete();

        return redirect()
            ->route('practice')
            ->with('success', 'Practice session deleted successfully.');
    }
}
