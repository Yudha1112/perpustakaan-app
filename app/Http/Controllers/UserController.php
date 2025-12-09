<?php

namespace App\Http\Controllers; // <--- BARIS INI YANG PENTING

use App\Http\Controllers\Controller; // Pastikan controller induk di-import
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua anggota (users dengan role 'member').
     */
    public function index()
    {
        // Ambil semua pengguna kecuali yang role-nya 'admin'
        $members = User::where('role', 'member')->orderBy('id', 'desc')->get();
        // Jika Admin ingin melihat semua user, ganti dengan: User::all();

        return view('admin.users.index', compact('members'));
    }

    /**
     * Menampilkan form untuk mengedit data anggota.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data anggota.
     */
    public function update(Request $request, User $user)
    {
        // 1. Validasi Input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'member'])],
            
            // Perbaikan: Gunakan member_code, bukan book_code
            // Validasi: Wajib, string, unik di tabel users kolom member_code, kecuali punya user ini sendiri
            'member_code' => ['nullable', 'string', 'max:20', Rule::unique('users', 'member_code')->ignore($user->id)],
        ]);

        // 2. Update data
        $user->update($validated);

        // 3. Redirect
        return redirect()->route('users.index')->with('success', 'Data anggota berhasil diperbarui.');
    }
    /**
     * Menghapus anggota.
     */

    /**
     * Menampilkan detail anggota.
     */
    public function show(User $user)
    {
        // Ambil data user beserta riwayat peminjamannya (diurutkan dari yg terbaru)
        $user->load(['loans' => function($query) {
            $query->with('book')->orderBy('loan_date', 'desc');
        }]);

        return view('admin.users.show', compact('user'));
    }
    
    public function destroy(User $user)
    {
        // Cegah admin menghapus dirinya sendiri jika diperlukan
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Anggota berhasil dihapus.');
    }
}