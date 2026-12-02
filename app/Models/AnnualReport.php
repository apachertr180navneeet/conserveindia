<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnualReport extends Model
{
    protected $fillable = [
        'title',
        'financial_year',
        'reporting_year',
        'description',
        'file_path',
        'download_filename',
        'file_size',
        'order',
        'is_active',
    ];

    protected $casts = [
        'reporting_year' => 'integer',
        'order' => 'integer',
        'is_active' => 'boolean',
    ];
}
