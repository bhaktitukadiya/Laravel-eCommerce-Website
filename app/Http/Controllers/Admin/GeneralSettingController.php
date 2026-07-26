<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    public function index()
    {
        $siteName = SiteSetting::get('site_name', config('app.name', 'My E-Commerce Store'));
        $siteEmail = SiteSetting::get('site_email', 'support@example.com');
        $sitePhone = SiteSetting::get('site_phone', '+1 800 123 4567');
        $siteAddress = SiteSetting::get('site_address', '123 E-Commerce Blvd, Tech City');
        $currencySymbol = SiteSetting::get('currency_symbol', '$');
        $maintenanceMode = SiteSetting::get('maintenance_mode', '0');

        return view('admin.settings.general', compact(
            'siteName',
            'siteEmail',
            'sitePhone',
            'siteAddress',
            'currencySymbol',
            'maintenanceMode'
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
        ]);

        SiteSetting::set('site_name', $request->site_name);
        SiteSetting::set('site_email', $request->site_email);
        SiteSetting::set('site_phone', $request->site_phone);
        SiteSetting::set('site_address', $request->site_address);
        SiteSetting::set('currency_symbol', $request->currency_symbol);
        SiteSetting::set('maintenance_mode', $request->maintenance_mode);

        return back()->with('success', 'General store settings updated successfully.');
    }
}
