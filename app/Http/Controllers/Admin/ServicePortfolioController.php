<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\ServiceItem;
use App\Models\ServiceSubcategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServicePortfolioController extends Controller
{
    /**
     * Display the Services management dashboard (Items, Categories, Subcategories).
     */
    public function index(Request $request): View
    {
        $categories = ServiceCategory::with(['subcategories' => fn ($q) => $q->orderBy('order')])
            ->orderBy('order')
            ->get();

        $subcategories = ServiceSubcategory::with('category')
            ->orderBy('order')
            ->get();

        $itemsQuery = ServiceItem::with(['category', 'subcategory'])->orderBy('order')->latest('id');

        if ($request->filled('category_id')) {
            $itemsQuery->where('service_category_id', (int) $request->input('category_id'));
        }
        if ($request->filled('subcategory_id')) {
            $itemsQuery->where('service_subcategory_id', (int) $request->input('subcategory_id'));
        }

        $items = $itemsQuery->get();

        return view('admin.services-module.index', compact('categories', 'subcategories', 'items'));
    }

    /**
     * Store a new service category.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $slug = Str::slug($validated['name']);
        if (ServiceCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        ServiceCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.services-module.index', ['tab' => 'categories'])
            ->with('success', 'Service Category created successfully!');
    }

    /**
     * Update an existing service category.
     */
    public function updateCategory(Request $request, ServiceCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.services-module.index', ['tab' => 'categories'])
            ->with('success', 'Service Category updated successfully!');
    }

    /**
     * Delete a service category.
     */
    public function destroyCategory(ServiceCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.services-module.index', ['tab' => 'categories'])
            ->with('success', 'Service Category deleted successfully!');
    }

    /**
     * Store a new service subcategory.
     */
    public function storeSubcategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        ServiceSubcategory::create([
            'service_category_id' => (int) $validated['service_category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'description' => $validated['description'] ?? null,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.services-module.index', ['tab' => 'subcategories'])
            ->with('success', 'Service Subcategory created successfully!');
    }

    /**
     * Update an existing service subcategory.
     */
    public function updateSubcategory(Request $request, ServiceSubcategory $subcategory): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $subcategory->update([
            'service_category_id' => (int) $validated['service_category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.services-module.index', ['tab' => 'subcategories'])
            ->with('success', 'Service Subcategory updated successfully!');
    }

    /**
     * Delete a service subcategory.
     */
    public function destroySubcategory(ServiceSubcategory $subcategory): RedirectResponse
    {
        $subcategory->delete();

        return redirect()->route('admin.services-module.index', ['tab' => 'subcategories'])
            ->with('success', 'Service Subcategory deleted successfully!');
    }

    /**
     * Show the create form for a service item.
     */
    public function createItem(): View
    {
        $categories = ServiceCategory::with(['subcategories' => fn ($q) => $q->orderBy('order')])
            ->orderBy('order')
            ->get();

        return view('admin.services-module.create', compact('categories'));
    }

    /**
     * Store a new service item with heading, description, and multiple images.
     */
    public function storeItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'service_subcategory_id' => 'nullable|exists:service_subcategories,id',
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
        ]);

        $uploadedImages = $this->handleImageUploads($request);

        ServiceItem::create([
            'service_category_id' => (int) $validated['service_category_id'],
            'service_subcategory_id' => $validated['service_subcategory_id'] ? (int) $validated['service_subcategory_id'] : null,
            'heading' => $validated['heading'],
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
        $categories = ServiceCategory::with(['subcategories' => fn ($q) => $q->orderBy('order')])
            ->orderBy('order')
            ->get();

        return view('admin.services-module.edit', compact('item', 'categories'));
    }

    /**
     * Update an existing service item, preserving or removing images and adding new ones.
     */
    public function updateItem(Request $request, ServiceItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'service_subcategory_id' => 'nullable|exists:service_subcategories,id',
            'heading' => 'required|string|max:255',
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

        $item->update([
            'service_category_id' => (int) $validated['service_category_id'],
            'service_subcategory_id' => $validated['service_subcategory_id'] ? (int) $validated['service_subcategory_id'] : null,
            'heading' => $validated['heading'],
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
