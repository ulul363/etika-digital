<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminUserController extends Controller
{
    // Menampilkan semua user
    public function index()
    {
        $users = User::all();  // Ambil semua user
        return view('admin.users.index', compact('users'));
    }

    // Menampilkan detail user
    public function show(User $user)
    {
        // Load relasi untuk aktivitas user
        $user->load(['forumThreads', 'consultations']);
        return view('admin.users.show', compact('user'));
    }

    // Menampilkan halaman edit user
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Update data user
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:user,moderator,admin',
            'is_active' => 'required|boolean',
        ]);

        $user->update($request->all());

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui');
    }

    // Hapus user
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus');
    }

    // Update role user
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,moderator,admin',
        ]);

        // Update role user
        $user->update([
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.show', $user->id)->with('success', 'Role user berhasil diperbarui');
    }

    // Update status aktif/nonaktif user
    public function updateStatus(User $user)
    {
        // Toggle status aktif/nonaktif
        $user->is_active = !$user->is_active;  // Jika sebelumnya aktif (1), jadi nonaktif (0), dan sebaliknya
        $user->save();

        // Redirect ke halaman daftar user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'Status user berhasil diubah!');
    }

    public function updateLoginTime(User $user)
    {
        $user->last_login_at = now(); // Menyimpan waktu login
        $user->save();
    }
}
