<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkSubcategory extends Model
{
    protected $fillable = [
        'work_category_id',
        'name',
        'slug',
        'description',
        'order',
        'is_active',
    ];

    protected $casts = [
        'work_category_id' => 'integer',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Parent work category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(WorkCategory::class, 'work_category_id');
    }

    /**
     * Work items under this subcategory.
     */
    public function items(): HasMany
    {
        return $this->hasMany(WorkItem::class)->orderBy('order');
    }

    /**
     * Get the first active work item's first image as the subcategory cover image.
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
