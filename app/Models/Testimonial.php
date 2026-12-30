<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    public const DUMMY_LOGO_PATH = 'website/assets/images/partners/dummy-logo.svg';

    protected $fillable = [
        'author',
        'designation',
        'quote',
        'logo',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get the resolved logo URL, falling back to a dummy image when missing.
     */
    public function getLogoUrlAttribute(): string
    {
        $dummyUrl = asset(self::DUMMY_LOGO_PATH);
        $logo = trim((string) $this->logo);

        if ($logo === '') {
            return $dummyUrl;
        }

        if (str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://')) {
            return $logo;
        }

        $cleanPath = ltrim($logo, '/');

        if (str_starts_with($logo, '/')) {
            return is_file(public_path($cleanPath)) ? asset($cleanPath) : $dummyUrl;
        }

        $websiteRelativePath = 'website/'.$cleanPath;

        if (is_file(public_path($websiteRelativePath))) {
            return asset($websiteRelativePath);
        }

        if (is_file(public_path($cleanPath))) {
            return asset($cleanPath);
        }

        return $dummyUrl;
    }
}
