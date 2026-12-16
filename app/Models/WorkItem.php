<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class WorkItem extends Model
{
    protected $fillable = [
        'work_category_id',
        'work_subcategory_id',
        'heading',
        'slug',
        'description',
        'images',
        'order',
        'is_active',
    ];

    protected $casts = [
        'work_category_id' => 'integer',
        'work_subcategory_id' => 'integer',
        'images' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Parent category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(WorkCategory::class, 'work_category_id');
    }

    /**
     * Assigned categories (many-to-many).
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(WorkCategory::class, 'work_category_work_item')->orderBy('order');
    }

    /**
     * Get all assigned categories, falling back to primary category if pivot is empty.
     *
     * @return Collection<int, WorkCategory>
     */
    public function getAllCategoriesAttribute(): Collection
    {
        $assigned = $this->relationLoaded('categories')
            ? $this->categories
            : $this->categories()->get();

        if ($assigned->isNotEmpty()) {
            return $assigned;
        }

        $primary = $this->relationLoaded('category')
            ? $this->category
            : $this->category()->first();

        return $primary ? collect([$primary]) : collect();
    }

    /**
     * Optional parent subcategory.
     */
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(WorkSubcategory::class, 'work_subcategory_id');
    }

    /**
     * Resolve all image URLs for this work item.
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

            $clean = ltrim($img, '/');
            if (str_starts_with($clean, 'website/') || str_starts_with($clean, 'storage/')) {
                return asset($clean);
            }

            return asset('website/' . $clean);
        }, array_filter($imgs)));
    }

    /**
     * Get resolved slug, falling back to heading slug + id if slug is null.
     */
    public function getResolvedSlugAttribute(): string
    {
        return $this->slug ?: (Str::slug($this->heading) . '-' . $this->id);
    }
}
