<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Menampilkan daftar akun guru
    public function index()
    {
        $gurus = User::where('role', 'guru')->latest()->get();
        return view('backend.users.index', compact('gurus'));
    }

    // Menampilkan form tambah akun guru
    public function create()
    {
        return view('backend.users.create');
    }

    // Menyimpan akun guru baru
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'guru',
        ]);

        return redirect()->route('users.index')->with('success', 'Akun guru berhasil dibuat!');
    }

    // Form edit guru
    public function edit($id)
    {
        $guru = User::findOrFail($id);
        return view('backend.users.edit', compact('guru'));
    }

    // Update data guru
    public function update(Request $request, $id)
    {
        $guru = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
        ]);

        $guru->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('users.index')->with('success', 'Data akun guru berhasil diperbarui!');
    }

    // Hapus akun guru dari database (DELETE BENARAN)
    public function destroy($id)
    {
        $guru = User::findOrFail($id);
        $guru->delete();

        return redirect()->route('users.index')->with('success', 'Akun guru ' . $guru->name . ' berhasil dihapus permanen!');
    }

    // Reset password guru ke default (password123)
    public function resetPassword($id)
    {
        $guru = User::findOrFail($id);
        $guru->update([
            'password' => Hash::make('password123'),
        ]);

        return redirect()->route('users.index')->with('success', 'Password akun ' . $guru->name . ' berhasil direset ke "password123"!');
    }
}