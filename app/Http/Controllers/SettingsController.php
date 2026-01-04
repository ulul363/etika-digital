<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        // Ambil pengaturan yang sudah disimpan di database
        $settings = Setting::first(); // Misalnya, hanya ada satu pengaturan
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        // Validasi input
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ]);

        // Ambil settings pertama, atau buat baru kalau belum ada
        $settings = Setting::first() ?? new Setting();

        $settings->site_name = $request->site_name;
        $settings->site_description = $request->site_description;

        // Proses upload logo jika ada
        if ($request->hasFile('logo')) {
            $settings->logo = $request->file('logo')->store('public/logos');

        }

        $settings->save();

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan berhasil diperbarui!');
    }

}
