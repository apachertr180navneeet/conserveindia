<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('id')->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'lead_text' => 'nullable|string',
            'content' => 'nullable|string',
            'banner_image' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('banner_image')) {
            $file = $request->file('banner_image');
            $filename = 'page_' . $page->page_key . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('website/assets/images'), $filename);
            $validated['banner_image'] = 'assets/images/' . $filename;
        }

        if ($request->boolean('remove_banner')) {
            $validated['banner_image'] = null;
        }

        if ($request->has('extra_data') && is_array($request->input('extra_data'))) {
            $incoming = array_map(fn($v) => is_null($v) ? '' : $v, $request->input('extra_data'));
            $extra = array_replace_recursive($page->extra_data ?? [], $incoming);

            if ($request->hasFile('extra_images')) {
                foreach ($request->file('extra_images') as $key => $imgFile) {
                    if ($imgFile && $imgFile->isValid()) {
                        $imgName = 'page_' . $page->page_key . '_' . $key . '_' . time() . '.' . $imgFile->getClientOriginalExtension();
                        $imgFile->move(public_path('website/assets/images'), $imgName);
                        $extra[$key] = 'assets/images/' . $imgName;
                    }
                }
            }

            $validated['extra_data'] = $extra;
        }

        $validated['is_active'] = $request->has('is_active');

        $page->update($validated);

        return redirect()->route('admin.pages.index')->with('success', 'Page "' . $page->page_name . '" updated successfully!');
    }
}
