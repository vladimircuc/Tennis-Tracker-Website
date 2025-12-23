<?php

namespace App\Http\Controllers;

use App\Models\Tip;
use App\Http\Requests\StoreTipRequest;
use Illuminate\Support\Str;

class TipController extends Controller
{
    // /tips → list all tips
    public function index()
    {
        // Get all tips ordered by newest first
        $tips = Tip::orderBy('published_at', 'desc')->paginate(6);

        return view('pages.tips.index', compact('tips'));
    }

    // /tips/{slug} → show one tip
    public function show(Tip $tip)
    {
        return view('pages.tips.show', compact('tip'));
    }

    // Create tip form
    public function create()
    {
        return view('pages.tips.create');
    }

    // Store new tip
    public function store(StoreTipRequest $request)
    {
        $data = $request->validated();
        
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        $tip = Tip::create($data);

        return redirect()
            ->route('tips.show', $tip)
            ->with('success', 'Tip created successfully!');
    }

    // Edit tip form
    public function edit(Tip $tip)
    {
        return view('pages.tips.edit', compact('tip'));
    }

    // Update tip
    public function update(StoreTipRequest $request, Tip $tip)
    {
        $data = $request->validated();
        
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        $tip->update($data);

        return redirect()
            ->route('tips.show', $tip)
            ->with('success', 'Tip updated successfully!');
    }

    // Delete tip
    public function destroy(Tip $tip)
    {
        $tip->delete();

        return redirect()
            ->route('tips')
            ->with('success', 'Tip deleted successfully!');
    }
}

