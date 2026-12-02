<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImpactMetric;
use Illuminate\Http\Request;

class ImpactMetricController extends Controller
{
    public function index()
    {
        $metrics = ImpactMetric::orderBy('order')->get();
        return view('admin.impact-metrics.index', compact('metrics'));
    }

    public function create()
    {
        return view('admin.impact-metrics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'value' => 'required|integer|min:0',
            'suffix' => 'nullable|string|max:20',
            'unit' => 'nullable|string|max:50',
            'label' => 'required|string|max:255',
            'period' => 'nullable|string|max:100',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $request->input('order', 0);

        ImpactMetric::create($validated);

        return redirect()->route('admin.impact-metrics.index')->with('success', 'Impact metric added successfully!');
    }

    public function edit(ImpactMetric $impactMetric)
    {
        return view('admin.impact-metrics.edit', compact('impactMetric'));
    }

    public function update(Request $request, ImpactMetric $impactMetric)
    {
        $validated = $request->validate([
            'value' => 'required|integer|min:0',
            'suffix' => 'nullable|string|max:20',
            'unit' => 'nullable|string|max:50',
            'label' => 'required|string|max:255',
            'period' => 'nullable|string|max:100',
            'order' => 'nullable|integer',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $request->input('order', 0);

        $impactMetric->update($validated);

        return redirect()->route('admin.impact-metrics.index')->with('success', 'Impact metric updated successfully!');
    }

    public function destroy(ImpactMetric $impactMetric)
    {
        $impactMetric->delete();
        return redirect()->route('admin.impact-metrics.index')->with('success', 'Impact metric deleted successfully!');
    }
}
