<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkCategory;
use App\Models\WorkItem;
use App\Models\WorkSubcategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OurWorkController extends Controller
{
    /**
     * Display the Our Work management dashboard (Items, Categories, Subcategories).
     */
    public function index(Request $request): View
    {
        $categories = WorkCategory::with(['subcategories' => fn ($q) => $q->orderBy('order')])
            ->orderBy('order')
            ->get();

        $subcategories = WorkSubcategory::with('category')
            ->orderBy('order')
            ->get();

        $itemsQuery = WorkItem::with(['category', 'categories', 'subcategory'])->orderBy('order')->latest('id');

        if ($request->filled('category_id')) {
            $categoryId = (int) $request->input('category_id');
            $itemsQuery->where(function ($q) use ($categoryId) {
                $q->where('work_category_id', $categoryId)
                    ->orWhereHas('categories', fn ($cq) => $cq->where('work_categories.id', $categoryId));
            });
        }
        if ($request->filled('subcategory_id')) {
            $itemsQuery->where('work_subcategory_id', (int) $request->input('subcategory_id'));
        }

        $items = $itemsQuery->get();

        return view('admin.our-work.index', compact('categories', 'subcategories', 'items'));
    }

    /**
     * Store a new work category.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'gallery_heading' => 'nullable|string|max:255',
            'thumbnail_image' => 'nullable|image|max:5120',
            'order' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
        ]);

        $slug = Str::slug($validated['name']);
        if (WorkCategory::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $thumbnailPath = $this->handleSingleImageUpload($request, 'thumbnail_image', 'work_cat_thumb_');
        $uploadedImages = $this->handleImageUploads($request);

        WorkCategory::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'gallery_heading' => $validated['gallery_heading'] ?? null,
            'thumbnail_image' => $thumbnailPath,
            'images' => $uploadedImages,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.our-work.index', ['tab' => 'categories'])
            ->with('success', 'Work Category created successfully!');
    }

    /**
     * Update an existing work category.
     */
    public function updateCategory(Request $request, WorkCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'gallery_heading' => 'nullable|string|max:255',
            'thumbnail_image' => 'nullable|image|max:5120',
            'order' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
        ]);

        $thumbnailPath = $category->thumbnail_image;
        if ($request->has('remove_thumbnail')) {
            $thumbnailPath = null;
        }
        $uploadedThumbnail = $this->handleSingleImageUpload($request, 'thumbnail_image', 'work_cat_thumb_');
        if ($uploadedThumbnail) {
            $thumbnailPath = $uploadedThumbnail;
        }

        $existingImages = is_array($category->images) ? $category->images : [];
        $removeImages = $request->input('remove_images', []);
        if (is_array($removeImages) && count($removeImages) > 0) {
            $existingImages = array_values(array_diff($existingImages, $removeImages));
        }

        $newImages = $this->handleImageUploads($request);
        $mergedImages = array_values(array_merge($existingImages, $newImages));

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'gallery_heading' => $validated['gallery_heading'] ?? null,
            'thumbnail_image' => $thumbnailPath,
            'images' => $mergedImages,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.our-work.index', ['tab' => 'categories'])
            ->with('success', 'Work Category updated successfully!');
    }

    /**
     * Delete a work category.
     */
    public function destroyCategory(WorkCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.our-work.index', ['tab' => 'categories'])
            ->with('success', 'Work Category deleted successfully!');
    }

    /**
     * Store a new work subcategory.
     */
    public function storeSubcategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'work_category_id' => 'required|exists:work_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        WorkSubcategory::create([
            'work_category_id' => (int) $validated['work_category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'description' => $validated['description'] ?? null,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.our-work.index', ['tab' => 'subcategories'])
            ->with('success', 'Work Subcategory created successfully!');
    }

    /**
     * Update an existing work subcategory.
     */
    public function updateSubcategory(Request $request, WorkSubcategory $subcategory): RedirectResponse
    {
        $validated = $request->validate([
            'work_category_id' => 'required|exists:work_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $subcategory->update([
            'work_category_id' => (int) $validated['work_category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.our-work.index', ['tab' => 'subcategories'])
            ->with('success', 'Work Subcategory updated successfully!');
    }

    /**
     * Delete a work subcategory.
     */
    public function destroySubcategory(WorkSubcategory $subcategory): RedirectResponse
    {
        $subcategory->delete();

        return redirect()->route('admin.our-work.index', ['tab' => 'subcategories'])
            ->with('success', 'Work Subcategory deleted successfully!');
    }

    /**
     * Show the create form for a work item.
     */
    public function createItem(): View
    {
        $categories = WorkCategory::with(['subcategories' => fn ($q) => $q->orderBy('order')])
            ->orderBy('order')
            ->get();

        return view('admin.our-work.create', compact('categories'));
    }

    /**
     * Store a new work item with heading, description, and multiple images.
     */
    public function storeItem(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'work_category_ids' => 'required_without:work_category_id|array|min:1',
            'work_category_ids.*' => 'exists:work_categories,id',
            'work_category_id' => 'nullable|exists:work_categories,id',
            'work_subcategory_id' => 'nullable|exists:work_subcategories,id',
            'heading' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
        ]);

        $categoryIds = $this->extractCategoryIds($validated);
        $uploadedImages = $this->handleImageUploads($request);
        $slug = Str::slug(($validated['slug'] ?? '') ?: $validated['heading']);
        if (WorkItem::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $item = WorkItem::create([
            'work_category_id' => $categoryIds[0],
            'work_subcategory_id' => !empty($validated['work_subcategory_id']) ? (int) $validated['work_subcategory_id'] : null,
            'heading' => $validated['heading'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'images' => $uploadedImages,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);
        $item->categories()->sync($categoryIds);

        return redirect()->route('admin.our-work.index')
            ->with('success', 'Work item created successfully!');
    }

    /**
     * Show the edit form for a work item.
     */
    public function editItem(WorkItem $item): View
    {
        $item->load('categories');
        $categories = WorkCategory::with(['subcategories' => fn ($q) => $q->orderBy('order')])
            ->orderBy('order')
            ->get();

        return view('admin.our-work.edit', compact('item', 'categories'));
    }

    /**
     * Update an existing work item, preserving or removing images and adding new ones.
     */
    public function updateItem(Request $request, WorkItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'work_category_ids' => 'required_without:work_category_id|array|min:1',
            'work_category_ids.*' => 'exists:work_categories,id',
            'work_category_id' => 'nullable|exists:work_categories,id',
            'work_subcategory_id' => 'nullable|exists:work_subcategories,id',
            'heading' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'images' => 'nullable|array',
            'images.*' => 'image|max:5120',
        ]);

        $categoryIds = $this->extractCategoryIds($validated);
        $existingImages = is_array($item->images) ? $item->images : [];
        $removeImages = $request->input('remove_images', []);
        if (is_array($removeImages) && count($removeImages) > 0) {
            $existingImages = array_values(array_diff($existingImages, $removeImages));
        }

        $newImages = $this->handleImageUploads($request);
        $mergedImages = array_values(array_merge($existingImages, $newImages));

        $slug = Str::slug(($validated['slug'] ?? '') ?: $validated['heading']);
        if (WorkItem::where('slug', $slug)->where('id', '!=', $item->id)->exists()) {
            $slug .= '-' . $item->id;
        }

        $item->update([
            'work_category_id' => $categoryIds[0],
            'work_subcategory_id' => !empty($validated['work_subcategory_id']) ? (int) $validated['work_subcategory_id'] : null,
            'heading' => $validated['heading'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'images' => $mergedImages,
            'order' => (int) ($validated['order'] ?? 0),
            'is_active' => $request->has('is_active'),
        ]);
        $item->categories()->sync($categoryIds);

        return redirect()->route('admin.our-work.index')
            ->with('success', 'Work item updated successfully!');
    }

    /**
     * Delete a work item.
     */
    public function destroyItem(WorkItem $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('admin.our-work.index')
            ->with('success', 'Work item deleted successfully!');
    }

    /**
     * Extract normalized unique category IDs from validated input.
     *
     * @param  array<string, mixed>  $validated
     * @return array<int, int>
     */
    private function extractCategoryIds(array $validated): array
    {
        $raw = $validated['work_category_ids'] ?? [];
        if (empty($raw) && !empty($validated['work_category_id'])) {
            $raw = [$validated['work_category_id']];
        }

        return array_values(array_unique(array_map('intval', $raw)));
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
                $filename = 'work_' . time() . '_' . $index . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('website/assets/images'), $filename);
                $paths[] = 'assets/images/' . $filename;
            }
        }

        return $paths;
    }

    /**
     * Upload a single image field to public/website/assets/images and return its relative path.
     */
    private function handleSingleImageUpload(Request $request, string $field, string $prefix = 'work_'): ?string
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        if ($file && $file->isValid()) {
            $filename = $prefix . time() . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('website/assets/images'), $filename);

            return 'assets/images/' . $filename;
        }

        return null;
    }
}
