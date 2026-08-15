<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    public function index()
    {
        $siteName = SiteSetting::get('site_name', 'YourWish');
        $siteEmail = SiteSetting::get('site_email', 'info@yourwish.com');
        $sitePhone = SiteSetting::get('site_phone', '+1 800 555-1234');
        $siteAddress = SiteSetting::get('site_address', '100 YourWish Way, Fashion District');
        $currencySymbol = SiteSetting::get('currency_symbol', '$');
        $maintenanceMode = SiteSetting::get('maintenance_mode', '0');
        $footerText = SiteSetting::get('footer_text', '© 2026 All rights reserved.');
        $siteFavicon = SiteSetting::get('site_favicon');

        $facebookUrl = SiteSetting::get('facebook_url', 'https://facebook.com');
        $twitterUrl = SiteSetting::get('twitter_url', 'https://twitter.com');
        $instagramUrl = SiteSetting::get('instagram_url', 'https://instagram.com');
        $linkedinUrl = SiteSetting::get('linkedin_url', 'https://linkedin.com');
        $youtubeUrl = SiteSetting::get('youtube_url', 'https://youtube.com');

        return view('admin.settings.general', compact(
            'siteName',
            'siteEmail',
            'sitePhone',
            'siteAddress',
            'currencySymbol',
            'maintenanceMode',
            'footerText',
            'siteFavicon',
            'facebookUrl',
            'twitterUrl',
            'instagramUrl',
            'linkedinUrl',
            'youtubeUrl'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:100',
            'site_email' => 'required|email|max:100',
            'site_phone' => 'nullable|string|max:30',
            'site_address' => 'nullable|string|max:255',
            'currency_symbol' => 'required|string|max:10',
            'maintenance_mode' => 'required|in:0,1',
            'footer_text' => 'nullable|string|max:255',
            'site_favicon' => 'nullable|image|mimes:ico,png,jpg,jpeg,svg|max:2048',
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
        ]);

        SiteSetting::set('site_name', $request->site_name);
        SiteSetting::set('site_email', $request->site_email);
        SiteSetting::set('site_phone', $request->site_phone);
        SiteSetting::set('site_address', $request->site_address);
        SiteSetting::set('currency_symbol', $request->currency_symbol);
        SiteSetting::set('maintenance_mode', $request->maintenance_mode);
        SiteSetting::set('footer_text', $request->footer_text);

        SiteSetting::set('facebook_url', $request->facebook_url);
        SiteSetting::set('twitter_url', $request->twitter_url);
        SiteSetting::set('instagram_url', $request->instagram_url);
        SiteSetting::set('linkedin_url', $request->linkedin_url);
        SiteSetting::set('youtube_url', $request->youtube_url);

        if ($request->hasFile('site_favicon')) {
            $path = $request->file('site_favicon')->store('settings', 'public');
            SiteSetting::set('site_favicon', $path);
        }

        return back()->with('success', 'General store settings updated successfully.');
    }
}
