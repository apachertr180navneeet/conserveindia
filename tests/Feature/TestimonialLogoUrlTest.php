<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use Tests\TestCase;

class TestimonialLogoUrlTest extends TestCase
{
    public function test_returns_dummy_logo_url_when_logo_is_empty_or_null(): void
    {
        $expected = asset(Testimonial::DUMMY_LOGO_PATH);

        $nullLogo = new Testimonial(['logo' => null]);
        $emptyLogo = new Testimonial(['logo' => '   ']);

        $this->assertFileExists(public_path(Testimonial::DUMMY_LOGO_PATH));
        $this->assertSame($expected, $nullLogo->logo_url);
        $this->assertSame($expected, $emptyLogo->logo_url);
    }

    public function test_returns_dummy_logo_url_when_local_logo_file_is_missing(): void
    {
        $expected = asset(Testimonial::DUMMY_LOGO_PATH);

        $missingWebsiteFile = new Testimonial(['logo' => 'assets/images/partners/non-existent-logo.png']);
        $missingRootFile = new Testimonial(['logo' => '/assets/images/partners/non-existent-logo.png']);

        $this->assertSame($expected, $missingWebsiteFile->logo_url);
        $this->assertSame($expected, $missingRootFile->logo_url);
    }

    public function test_returns_existing_website_logo_url_when_file_exists(): void
    {
        $relativePath = 'assets/images/partners/wfto.svg';
        $this->assertFileExists(public_path('website/'.$relativePath));

        $testimonial = new Testimonial(['logo' => $relativePath]);

        $this->assertSame(asset('website/'.$relativePath), $testimonial->logo_url);
    }

    public function test_returns_existing_root_relative_logo_url_when_file_exists(): void
    {
        $rootPath = '/assets/images/partners/wfto.svg';
        $this->assertFileExists(public_path(ltrim($rootPath, '/')));

        $testimonial = new Testimonial(['logo' => $rootPath]);

        $this->assertSame(asset(ltrim($rootPath, '/')), $testimonial->logo_url);
    }

    public function test_returns_external_url_unchanged(): void
    {
        $externalUrl = 'https://example.com/partner-logo.png';
        $testimonial = new Testimonial(['logo' => $externalUrl]);

        $this->assertSame($externalUrl, $testimonial->logo_url);
    }
}
