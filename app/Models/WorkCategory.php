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
}
