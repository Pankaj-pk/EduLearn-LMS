<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller 
{
    public function index() 
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $r) 
    {
        // 🔥 FIX: Handle checkbox values properly
        $checkboxFields = ['user_registration', 'instructor_signup', 'maintenance_mode'];
        
        // First, set all checkboxes to '0' (disabled) by default
        foreach($checkboxFields as $field) {
            Setting::set($field, '0');
        }
        
        // Then, if checkbox is checked, set to '1' (enabled)
        foreach($checkboxFields as $field) {
            if ($r->has($field)) {
                Setting::set($field, '1');
            }
        }
        
        // Save all other text/input fields
        foreach($r->except(['_token', 'logo', 'favicon', ...$checkboxFields]) as $key => $value) {
            Setting::set($key, $value);
        }

        // Handle Logo Upload
        if ($r->hasFile('logo')) {
            $oldLogo = Setting::get('logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            $logoPath = $r->file('logo')->store('settings', 'public');
            Setting::set('logo', $logoPath);
        }

        // Handle Favicon Upload
        if ($r->hasFile('favicon')) {
            $oldFavicon = Setting::get('favicon');
            if ($oldFavicon && Storage::disk('public')->exists($oldFavicon)) {
                Storage::disk('public')->delete($oldFavicon);
            }
            $faviconPath = $r->file('favicon')->store('settings', 'public');
            Setting::set('favicon', $faviconPath);
        }

        // 🔥 Clear cache for settings
        \Illuminate\Support\Facades\Cache::flush();

        return back()->with('success', 'Settings saved successfully.');
    }
}