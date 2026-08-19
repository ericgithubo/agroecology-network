<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::query()->pluck('value', 'key');

        return view('admin.settings', [
            'siteName' => $settings['site_name'] ?? 'Rural Agroecological Network',
            'supportEmail' => $settings['support_email'] ?? 'info@ruralagronet.org',
            'footerText' => $settings['footer_text'] ?? 'Building resilient rural futures through agroecology, biodiversity restoration, and community-led action.',
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'support_email' => ['required', 'email'],
            'footer_text' => ['nullable', 'string'],
        ]);

        foreach ($validated as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Settings updated successfully.');
    }
}
