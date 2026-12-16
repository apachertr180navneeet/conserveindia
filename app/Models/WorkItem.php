<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
            foreach (['website/' . $clean, $clean, 'storage/' . $clean, 'website/assets/images/' . basename($clean)] as $candidate) {
                if (file_exists(public_path($candidate))) {
                    return asset($candidate);
                }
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
