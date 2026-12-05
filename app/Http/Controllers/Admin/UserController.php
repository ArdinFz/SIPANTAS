<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan daftar akun guru dengan pencarian.
     */
    public function index(Request $request)
    {
        $query = User::with('classroom')->where('role', 'guru');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $gurus = $query->latest()->paginate(15)->withQueryString();

        return view('backend.users.index', compact('gurus'));
    }

    /**
     * Menampilkan form tambah akun guru.
     */
    public function create()
    {
        $classrooms = Classroom::with('waliKelas')->orderBy('nama_kelas')->get();
        return view('backend.users.create', compact('classrooms'));
    }

    /**
     * Menyimpan akun guru baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|string|email|max:255|unique:users,email',
            'password'     => 'required|string|min:6',
            'classroom_id' => 'nullable|exists:classrooms,id',
        ], [
            'name.required'       => 'Nama lengkap guru wajib diisi.',
            'email.required'      => 'Email sekolah wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email ini sudah terdaftar.',
            'password.required'   => 'Password awal wajib diisi.',
            'password.min'        => 'Password minimal 6 karakter.',
            'classroom_id.exists' => 'Kelas yang dipilih tidak valid.',
        ]);

        $guru = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'guru',
        ]);

        if (!empty($validated['classroom_id'])) {
            Classroom::where('id', $validated['classroom_id'])->update(['user_id' => $guru->id]);
        }

        return redirect()->route('users.index')->with('success', 'Akun guru berhasil dibuat!');
    }

    /**
     * Form edit guru.
     */
    public function edit($id)
    {
        $guru = User::with('classroom')->where('role', 'guru')->findOrFail($id);
        $classrooms = Classroom::with('waliKelas')->orderBy('nama_kelas')->get();

        return view('backend.users.edit', compact('guru', 'classrooms'));
    }

    /**
     * Update data guru.
     */
    public function update(Request $request, $id)
    {
        $guru = User::where('role', 'guru')->findOrFail($id);

        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|string|email|max:255|unique:users,email,' . $id,
            'classroom_id' => 'nullable|exists:classrooms,id',
        ], [
            'name.required'       => 'Nama lengkap guru wajib diisi.',
            'email.required'      => 'Email sekolah wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah digunakan oleh akun lain.',
            'classroom_id.exists' => 'Kelas yang dipilih tidak valid.',
        ]);

        $guru->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        Classroom::where('user_id', $guru->id)->update(['user_id' => null]);

        if (!empty($validated['classroom_id'])) {
            Classroom::where('id', $validated['classroom_id'])->update(['user_id' => $guru->id]);
        }

        return redirect()->route('users.index')->with('success', 'Data akun guru berhasil diperbarui!');
    }

    /**
     * Hapus akun guru dari database.
     */
    public function destroy($id)
    {
        $guru = User::where('role', 'guru')->findOrFail($id);
        $guru->delete();

        return redirect()->route('users.index')->with('success', 'Akun guru ' . $guru->name . ' berhasil dihapus permanen!');
    }

    /**
     * Reset password guru ke default (password123).
     */
    public function resetPassword($id)
    {
        $guru = User::where('role', 'guru')->findOrFail($id);
        $guru->update([
            'password' => Hash::make('password123'),
        ]);

        return redirect()->route('users.index')->with('success', 'Password akun ' . $guru->name . ' berhasil direset ke "password123"!');
    }
}
