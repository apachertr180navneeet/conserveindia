<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderBy('order')->get();
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'nullable|url|max:255',
            'order' => 'nullable|integer',
            'logo' => 'required|file|mimes:svg,png,jpg,jpeg,webp|max:2048',
        ]);

        $file = $request->file('logo');
        $filename = 'partner_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('website/assets/images/partners/verified'), $filename);
        $validated['logo'] = 'assets/images/partners/verified/' . $filename;
        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $request->input('order', 0);

        Partner::create($validated);

        return redirect()->route('admin.partners.index')->with('success', 'Partner added successfully!');
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'nullable|url|max:255',
            'order' => 'nullable|integer',
            'logo' => 'nullable|file|mimes:svg,png,jpg,jpeg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'partner_' . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('website/assets/images/partners/verified'), $filename);
            $validated['logo'] = 'assets/images/partners/verified/' . $filename;
        }

        $validated['is_active'] = $request->has('is_active');
        $validated['order'] = $request->input('order', 0);

        $partner->update($validated);

        return redirect()->route('admin.partners.index')->with('success', 'Partner updated successfully!');
    }

    public function destroy(Partner $partner)
    {
        $partner->delete();
        return redirect()->route('admin.partners.index')->with('success', 'Partner deleted successfully!');
    }
}
