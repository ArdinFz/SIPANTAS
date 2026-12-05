<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\User;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::with('waliKelas')
            ->withCount('students')
            ->orderBy('nama_kelas')
            ->get();

        $gurus = User::where('role', 'guru')
            ->orderBy('name')
            ->get();

        return view('backend.classrooms.index', compact('classrooms', 'gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:classrooms,nama_kelas',
            'user_id'    => 'nullable|exists:users,id',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique'   => 'Nama kelas sudah terdaftar.',
            'user_id.exists'      => 'Wali kelas yang dipilih tidak valid.',
        ]);

        if (!empty($validated['user_id'])) {
            Classroom::where('user_id', $validated['user_id'])->update(['user_id' => null]);
        }

        Classroom::create([
            'nama_kelas' => $validated['nama_kelas'],
            'user_id'    => $validated['user_id'] ?? null,
        ]);

        return redirect()->route('classrooms.index')->with('success', 'Kelas baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $classroom = Classroom::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:classrooms,nama_kelas,' . $id,
            'user_id'    => 'nullable|exists:users,id',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'nama_kelas.unique'   => 'Nama kelas sudah digunakan kelas lain.',
            'user_id.exists'      => 'Wali kelas yang dipilih tidak valid.',
        ]);

        if (!empty($validated['user_id'])) {
            Classroom::where('user_id', $validated['user_id'])
                ->where('id', '!=', $classroom->id)
                ->update(['user_id' => null]);
        }

        $classroom->update([
            'nama_kelas' => $validated['nama_kelas'],
            'user_id'    => $validated['user_id'] ?? null,
        ]);

        return redirect()->route('classrooms.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $classroom = Classroom::findOrFail($id);
        $classroom->delete();

        return redirect()->route('classrooms.index')->with('success', 'Data kelas berhasil dihapus!');
    }
}
