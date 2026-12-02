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
        'order',
        'is_active',
    ];

    protected $casts = [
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
     * Get the first active work item's first image as the category cover image.
     */
    public function getCoverImageUrlAttribute(): ?string
    {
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
