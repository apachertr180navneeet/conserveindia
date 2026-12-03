<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'gallery_heading',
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
     * Work items under this category.
     */
    public function items(): HasMany
    {
        return $this->hasMany(WorkItem::class)->orderBy('order');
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
     * Get the category's first uploaded image, falling back to the first active work item's first image.
     */
    public function getCoverImageUrlAttribute(): ?string
    {
        $categoryImages = $this->image_urls;
        if (!empty($categoryImages)) {
            return $categoryImages[0];
        }

        $items = $this->relationLoaded('items')
            ? $this->items->where('is_active', true)->sortBy('order')
            : $this->items()->where('is_active', true)->orderBy('order')->latest('id')->get();

        foreach ($items as $item) {
            $urls = $item->image_urls;
            if (!empty($urls)) {
                return $urls[0];
            }
        }

        return null;
    }
}
