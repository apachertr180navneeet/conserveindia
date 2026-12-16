<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class WorkCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'gallery_heading',
        'thumbnail_image',
        'images',
        'order',
        'is_active',
    ];

    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Subcategories under this work category.
     */
    public function subcategories(): HasMany
    {
        return $this->hasMany(WorkSubcategory::class)->orderBy('order');
    }

    /**
     * Work items under this category (primary category column).
     */
    public function items(): HasMany
    {
        return $this->hasMany(WorkItem::class)->orderBy('order');
    }

    /**
     * Work items assigned to this category via pivot table.
     */
    public function workItems(): BelongsToMany
    {
        return $this->belongsToMany(WorkItem::class, 'work_category_work_item')->orderBy('order');
    }

    /**
     * Get all work items under this category (pivot + primary fallback), deduplicated.
     *
     * @return Collection<int, WorkItem>
     */
    public function getAllItemsAttribute(): Collection
    {
        $primaryItems = $this->relationLoaded('items')
            ? $this->items
            : $this->items()->orderBy('order')->latest('id')->get();

        $pivotItems = $this->relationLoaded('workItems')
            ? $this->workItems
            : $this->workItems()->orderBy('order')->latest('id')->get();

        return $pivotItems->merge($primaryItems)->unique('id')->sortBy('order')->values();
    }

    /**
     * Resolve the category thumbnail URL (used on the home page & portfolio cards).
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->thumbnail_image) {
            return null;
        }

        if (str_starts_with($this->thumbnail_image, 'http')) {
            return $this->thumbnail_image;
        }

        return asset('website/' . ltrim($this->thumbnail_image, '/'));
    }

    /**
     * Resolve all image URLs for this work category.
     *
     * @return array<int, string>
     */
    public function getImageUrlsAttribute(): array
    {
        $imgs = is_array($this->images) ? $this->images : [];

        return array_values(array_map(function (string $img): string {
            if (str_starts_with($img, 'http')) {
                return $img;
            }

            return asset('website/' . ltrim($img, '/'));
        }, array_filter($imgs)));
    }

    /**
     * Get the category's thumbnail image, falling back to its first gallery image or first active work item's image.
     */
    public function getCoverImageUrlAttribute(): ?string
    {
        if ($this->thumbnail_url) {
            return $this->thumbnail_url;
        }

        $categoryImages = $this->image_urls;
        if (!empty($categoryImages)) {
            return $categoryImages[0];
        }

        $items = $this->all_items->where('is_active', true)->sortBy('order');

        foreach ($items as $item) {
            $urls = $item->image_urls;
            if (!empty($urls)) {
                return $urls[0];
            }
        }

        return null;
    }
}
