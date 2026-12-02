<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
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
     * Subcategories under this service category.
     */
    public function subcategories(): HasMany
    {
        return $this->hasMany(ServiceSubcategory::class)->orderBy('order');
    }

    /**
     * Service items under this category.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ServiceItem::class)->orderBy('order');
    }
}
