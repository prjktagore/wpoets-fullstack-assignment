<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function frontend()
    {
        $tabs = Slide::select('tab_name')
            ->distinct()
            ->orderBy('tab_name')
            ->get();

        $slides = Slide::orderBy('id')
            ->get()
            ->groupBy('tab_name');

        return view('frontend', compact('tabs', 'slides'));
    }

    public function index()
    {
        $slides = Slide::latest()->get();

        return view('slides.index', compact('slides'));
    }

    public function create()
    {
        return view('slides.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tab_name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|string|max:255',
        ]);

        Slide::create($validated);

        return redirect()
            ->route('slides.index')
            ->with('success', 'Slide created successfully.');
    }

    public function edit(Slide $slide)
    {
        return view('slides.edit', compact('slide'));
    }

    public function update(Request $request, Slide $slide)
    {
        $validated = $request->validate([
            'tab_name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|string|max:255',
        ]);

        $slide->update($validated);

        return redirect()
            ->route('slides.index')
            ->with('success', 'Slide updated successfully.');
    }

    public function destroy(Slide $slide)
    {
        $slide->delete();

        return redirect()
            ->route('slides.index')
            ->with('success', 'Slide deleted successfully.');
    }
}