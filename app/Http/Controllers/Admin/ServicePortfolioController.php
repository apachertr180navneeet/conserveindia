<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServicePortfolioController extends Controller
{
    /**
     * Display the Services management list.
     */
    public function index(): View
    {
        $items = ServiceItem::orderBy('order')->latest('id')->get();

        return view('admin.services-module.index', compact('items'));
    }

    /**
     * Show the create form for a service item.
     */
    public function createItem(): View
    {
        return view('admin.services-module.create');
    }

    /**
     * Store a new service item with heading, description, and multiple images.
     */
    public function storeItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'heading' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
        ]);

        $uploadedImages = $this->handleImageUploads($request);
        $slug = Str::slug($validated['slug'] ?: $validated['heading']);
        if (ServiceItem::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        ServiceItem::create([
            'service_category_id' => null,
            'service_subcategory_id' => null,
            'heading' => $validated['heading'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'images' => $uploadedImages,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.services-module.index')
            ->with('success', 'Service item created successfully!');
    }

    /**
     * Show the edit form for a service item.
     */
    public function editItem(ServiceItem $item): View
    {
        return view('admin.services-module.edit', compact('item'));
    }

    /**
     * Update an existing service item, preserving or removing images and adding new ones.
     */
    public function updateItem(Request $request, ServiceItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'heading' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
        ]);

        $existingImages = is_array($item->images) ? $item->images : [];
        $removeImages = $request->input('remove_images', []);
        if (is_array($removeImages) && count($removeImages) > 0) {
            $existingImages = array_values(array_diff($existingImages, $removeImages));
        }

        $newImages = $this->handleImageUploads($request);
        $mergedImages = array_values(array_merge($existingImages, $newImages));

        $slug = Str::slug($validated['slug'] ?: $validated['heading']);
        if (ServiceItem::where('slug', $slug)->where('id', '!=', $item->id)->exists()) {
            $slug .= '-' . $item->id;
        }

        $item->update([
            'heading' => $validated['heading'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'images' => $mergedImages,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.services-module.index')
            ->with('success', 'Service item updated successfully!');
    }

    /**
     * Delete a service item.
     */
    public function destroyItem(ServiceItem $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('admin.services-module.index')
            ->with('success', 'Service item deleted successfully!');
    }

    /**
     * Upload multiple images to public/website/assets/images and return their relative paths.
     *
     * @return array<int, string>
     */
    private function handleImageUploads(Request $request): array
    {
        $paths = [];
        if (!$request->hasFile('images')) {
            return $paths;
        }

        foreach ($request->file('images') as $index => $file) {
            if ($file && $file->isValid()) {
                $filename = 'service_' . time() . '_' . $index . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('website/assets/images'), $filename);
                $paths[] = 'assets/images/' . $filename;
            }
        }

        return $paths;
    }
}
