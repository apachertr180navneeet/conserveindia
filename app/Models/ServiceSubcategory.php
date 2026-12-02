<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceSubcategory extends Model
{
    protected $fillable = [
        'service_category_id',
        'name',
        'slug',
        'description',
        'order',
        'is_active',
    ];

    protected $casts = [
        'service_category_id' => 'integer',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Parent service category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    /**
     * Service items under this subcategory.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ServiceItem::class)->orderBy('order');
    }
}
