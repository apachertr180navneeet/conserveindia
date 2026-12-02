<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Award;
use Illuminate\Http\Request;

class AwardController extends Controller
{
    public function index()
    {
        $awards = Award::orderByDesc('year')->orderBy('order')->get();
        return view('admin.awards.index', compact('awards'));
    }

    public function create()
    {
        return view('admin.awards.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'awarding_organisation' => 'required|string|max:255',
            'year' => 'required|integer|min:1990|max:2100',
            'era' => 'nullable|string|max:20',
            'category' => 'nullable|string|max:120',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'award_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('website/assets/images/awards'), $filename);
            $validated['image'] = 'assets/images/awards/' . $filename;
        }

        $validated['era'] = $validated['era'] ?: $this->resolveEra((int)$validated['year']);
        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $request->input('order', 0);

        Award::create($validated);

        return redirect()->route('admin.awards.index')->with('success', 'Award added successfully!');
    }

    public function edit(Award $award)
    {
        return view('admin.awards.edit', compact('award'));
    }

    public function update(Request $request, Award $award)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'awarding_organisation' => 'required|string|max:255',
            'year' => 'required|integer|min:1990|max:2100',
            'era' => 'nullable|string|max:20',
            'category' => 'nullable|string|max:120',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'award_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('website/assets/images/awards'), $filename);
            $validated['image'] = 'assets/images/awards/' . $filename;
        }

        $validated['era'] = $validated['era'] ?: $this->resolveEra((int)$validated['year']);
        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $request->input('order', 0);

        $award->update($validated);

        return redirect()->route('admin.awards.index')->with('success', 'Award updated successfully!');
    }

    public function destroy(Award $award)
    {
        $award->delete();
        return redirect()->route('admin.awards.index')->with('success', 'Award deleted successfully!');
    }

    private function resolveEra(int $year): string
    {
        if ($year >= 2020) {
            return '2020-2024';
        }
        if ($year >= 2015) {
            return '2015-2019';
        }
        return '2000-2013';
    }
}
