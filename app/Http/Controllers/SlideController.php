<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function frontend()
    {
        $tabs = Slide::select('tab_name')->distinct()->get();

        $slides = Slide::all()->groupBy('tab_name');

        return view('frontend', compact('tabs', 'slides'));
    }

    public function index()
    {
        $slides = Slide::all();

        return view('slides.index', compact('slides'));
    }

    public function create()
    {
        return view('slides.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tab_name' => 'required',
            'title' => 'required',
            'description' => 'required',
            'image' => 'required'
        ]);

        Slide::create($request->all());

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
        $request->validate([
            'tab_name' => 'required',
            'title' => 'required',
            'description' => 'required',
            'image' => 'required'
        ]);

        $slide->update($request->all());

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
