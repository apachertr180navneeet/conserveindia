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
}
