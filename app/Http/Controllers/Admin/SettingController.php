<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'site_logo' => 'nullable|image|max:5120',
            'site_favicon' => 'nullable|mimes:ico,png,svg,jpg,jpeg,webp|max:2048',
            'site_logo_height' => 'nullable|integer|min:20|max:160',
            'footer_logo_height' => 'nullable|integer|min:20|max:180',
        ]);

        $keys = [
            'site_title',
            'contact_email',
            'contact_phone',
            'contact_address',
            'facebook_url',
            'instagram_url',
            'linkedin_url',
            'about_intro_lead',
            'impact_plastic_tons',
            'impact_ragpickers',
            'impact_women_trained',
            'impact_retail_partners',
        ];

        foreach ($keys as $key) {
            Setting::set($key, $request->input($key, ''));
        }

        Setting::set('site_logo_height', (string) ((int) ($request->input('site_logo_height') ?: 46)));
        Setting::set('footer_logo_height', (string) ((int) ($request->input('footer_logo_height') ?: 50)));

        if ($request->boolean('reset_logo')) {
            Setting::set('site_logo', 'assets/images/conserve-logo.png');
        }

        if ($request->hasFile('site_logo')) {
            $file = $request->file('site_logo');
            if ($file && $file->isValid()) {
                $filename = 'site_logo_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('website/assets/images'), $filename);
                Setting::set('site_logo', 'assets/images/' . $filename);
            }
        }

        if ($request->boolean('reset_favicon')) {
            Setting::set('site_favicon', '');
        }

        if ($request->hasFile('site_favicon')) {
            $favFile = $request->file('site_favicon');
            if ($favFile && $favFile->isValid()) {
                $favFilename = 'site_favicon_' . time() . '.' . $favFile->getClientOriginalExtension();
                $favFile->move(public_path('website/assets/images'), $favFilename);
                Setting::set('site_favicon', 'assets/images/' . $favFilename);
            }
        }

        return redirect()->back()->with('success', 'Site settings updated successfully!');
    }

    /**
     * Update the authenticated CMS administrator's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        if (!$user || !Hash::check($validated['current_password'], $user->password)) {
            return redirect(route('admin.settings.index') . '#change-password')
                ->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect(route('admin.settings.index') . '#change-password')
            ->with('success', 'CMS password updated successfully!');
    }
}

