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
        $siteEmail = SiteSetting::get('site_email', 'tukadiyabhakti233@gmail.com');
        $sitePhone = SiteSetting::get('site_phone', '9512371708');
        $siteAddress = SiteSetting::get('site_address', '100 YourWish Way, Fashion District');
        $currencySymbol = SiteSetting::get('currency_symbol', '₹');
        $maintenanceMode = SiteSetting::get('maintenance_mode', '0');
        $footerText = SiteSetting::get('footer_text', '© 2026 All rights reserved.');
        $siteFavicon = SiteSetting::get('site_favicon');

        // GST & Invoice Settings
        $companyLegalName = SiteSetting::get('company_legal_name', 'YourWish Lifestyle Retail Pvt. Ltd.');
        $companyGstin = SiteSetting::get('company_gstin', '24AAACT1234F1Z5');
        $companyPan = SiteSetting::get('company_pan', 'AAACT1234F');
        $companyState = SiteSetting::get('company_state', 'Gujarat');
        $companyStateCode = SiteSetting::get('company_state_code', '24');
        $defaultGstRate = SiteSetting::get('default_gst_rate', '18');

        $facebookUrl = SiteSetting::get('facebook_url', 'https://facebook.com');
        $twitterUrl = SiteSetting::get('twitter_url', 'https://twitter.com');
        $instagramUrl = SiteSetting::get('instagram_url', 'https://instagram.com');
        $linkedinUrl = SiteSetting::get('linkedin_url', 'https://linkedin.com');
        $youtubeUrl = SiteSetting::get('youtube_url', 'https://youtube.com');

        return view()->first([
            'admin.settings.general',
            'admin.settings.index',
            'admin.settings.general-settings',
        ], compact(
            'siteName',
            'siteEmail',
            'sitePhone',
            'siteAddress',
            'currencySymbol',
            'maintenanceMode',
            'footerText',
            'siteFavicon',
            'companyLegalName',
            'companyGstin',
            'companyPan',
            'companyState',
            'companyStateCode',
            'defaultGstRate',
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
            'site_name'          => 'required|string|max:100',
            'site_email'         => 'required|email|max:100',
            'site_phone'         => 'nullable|string|max:30',
            'site_address'       => 'nullable|string|max:255',
            'currency_symbol'    => 'required|string|max:10',
            'maintenance_mode'   => 'required|in:0,1',
            'footer_text'        => 'nullable|string|max:255',
            'site_favicon'       => 'nullable|image|mimes:ico,png,jpg,jpeg,svg|max:2048',

            // GST Settings
            'company_legal_name' => 'nullable|string|max:255',
            'company_gstin'      => 'nullable|string|max:20',
            'company_pan'        => 'nullable|string|max:20',
            'company_state'      => 'nullable|string|max:100',
            'company_state_code' => 'nullable|string|max:10',
            'default_gst_rate'   => 'nullable|numeric|min:0|max:100',

            'facebook_url'       => 'nullable|url|max:255',
            'twitter_url'        => 'nullable|url|max:255',
            'instagram_url'      => 'nullable|url|max:255',
            'linkedin_url'       => 'nullable|url|max:255',
            'youtube_url'        => 'nullable|url|max:255',
        ]);

        SiteSetting::set('site_name', $request->site_name);
        SiteSetting::set('site_email', $request->site_email);
        SiteSetting::set('site_phone', $request->site_phone);
        SiteSetting::set('site_address', $request->site_address);
        SiteSetting::set('currency_symbol', $request->currency_symbol);
        SiteSetting::set('maintenance_mode', $request->maintenance_mode);
        SiteSetting::set('footer_text', $request->footer_text);

        // Save GST Settings
        SiteSetting::set('company_legal_name', $request->company_legal_name);
        SiteSetting::set('company_gstin', strtoupper(trim($request->company_gstin ?? '')));
        SiteSetting::set('company_pan', strtoupper(trim($request->company_pan ?? '')));
        SiteSetting::set('company_state', trim($request->company_state ?? 'Gujarat'));
        SiteSetting::set('company_state_code', trim($request->company_state_code ?? '24'));
        SiteSetting::set('default_gst_rate', $request->default_gst_rate ?? 18);

        SiteSetting::set('facebook_url', $request->facebook_url);
        SiteSetting::set('twitter_url', $request->twitter_url);
        SiteSetting::set('instagram_url', $request->instagram_url);
        SiteSetting::set('linkedin_url', $request->linkedin_url);
        SiteSetting::set('youtube_url', $request->youtube_url);

        if ($request->hasFile('site_favicon')) {
            $path = $request->file('site_favicon')->store('settings', 'public');
            SiteSetting::set('site_favicon', $path);
        }

        return back()->with('success', 'General store settings & GST configuration updated successfully.');
    }
}
