<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ServiceItem extends Model
{
    protected $fillable = [
        'service_category_id',
        'service_subcategory_id',
        'heading',
        'slug',
        'description',
        'images',
        'order',
        'is_active',
    ];

    protected $casts = [
        'service_category_id' => 'integer',
        'service_subcategory_id' => 'integer',
        'images' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Parent category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    /**
     * Optional parent subcategory.
     */
    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(ServiceSubcategory::class, 'service_subcategory_id');
    }

    /**
     * Resolve all image URLs for this service item.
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
     * Get resolved slug, falling back to heading slug + id if slug is null.
     */
    public function getResolvedSlugAttribute(): string
    {
        return $this->slug ?: (Str::slug($this->heading) . '-' . $this->id);
    }
}
