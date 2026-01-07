<?php

// app/Http/Controllers/ProfileController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Auth;

class ProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $request->validate([
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',  // Validasi untuk gambar
        ]);

        $user = Auth::user();

        // Cek apakah user meng-upload avatar baru
        if ($request->hasFile('avatar')) {
            // Hapus gambar lama jika ada
            if ($user->avatar && Storage::exists('public/' . $user->avatar)) {
                Storage::delete('public/' . $user->avatar);
            }

            // Simpan gambar baru
            $avatarPath = $request->file('avatar')->store('avatars', 'public');

            // Update field avatar dengan nama file baru
            $user->avatar = $avatarPath;
            $user->save();
        }

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

}
