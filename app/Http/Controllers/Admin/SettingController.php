<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::getSettings();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::getSettings();
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'receipt_footer' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'bank_name_1' => 'nullable|string|max:100',
            'bank_account_1' => 'nullable|string|max:100',
            'bank_holder_1' => 'nullable|string|max:100',
            'bank_name_2' => 'nullable|string|max:100',
            'bank_account_2' => 'nullable|string|max:100',
            'bank_holder_2' => 'nullable|string|max:100',
            'ewallet_name' => 'nullable|string|max:100',
            'ewallet_number' => 'nullable|string|max:50',
            'ewallet_holder' => 'nullable|string|max:100',
            'qr_code_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $validated['logo'] = $request->file('logo')->store('settings', 'public');
        }

        // Handle QR code upload
        if ($request->hasFile('qr_code_image')) {
            if ($setting->qr_code_image) {
                Storage::disk('public')->delete($setting->qr_code_image);
            }
            $validated['qr_code_image'] = $request->file('qr_code_image')->store('settings/qrcodes', 'public');
        }

        $setting->update($validated);
        return back()->with('success', 'Pengaturan berhasil disimpan');
    }
}
