<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Menampilkan daftar siswa dengan pencarian, filter kelas, dan paginasi.
     */
    public function index(Request $request)
    {
        $classrooms = Classroom::orderBy('nama_kelas')->get();

        $query = Student::with('classroom')->latest();

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        if ($request->filled('classroom_id')) {
            $query->where('classroom_id', $request->input('classroom_id'));
        }

        $students = $query->paginate(15)->withQueryString();

        return view('backend.students.index', compact('students', 'classrooms'));
    }

    /**
     * Form tambah siswa.
     */
    public function create()
    {
        $classrooms = Classroom::orderBy('nama_kelas')->get();
        return view('backend.students.create', compact('classrooms'));
    }

    /**
     * Simpan siswa baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'           => 'required|string|max:30|unique:students,nis',
            'nama_lengkap'  => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'classroom_id'  => 'required|exists:classrooms,id',
        ], [
            'nis.required'           => 'NIS wajib diisi.',
            'nis.unique'             => 'NIS sudah terdaftar pada siswa lain.',
            'nama_lengkap.required'  => 'Nama lengkap siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'classroom_id.required'  => 'Kelas wajib dipilih.',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    /**
     * Form edit siswa.
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classrooms = Classroom::orderBy('nama_kelas')->get();

        return view('backend.students.edit', compact('student', 'classrooms'));
    }

    /**
     * Update data siswa.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'nis'           => 'required|string|max:30|unique:students,nis,' . $id,
            'nama_lengkap'  => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'classroom_id'  => 'required|exists:classrooms,id',
        ], [
            'nis.required'           => 'NIS wajib diisi.',
            'nis.unique'             => 'NIS sudah digunakan siswa lain.',
            'nama_lengkap.required'  => 'Nama lengkap siswa wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'classroom_id.required'  => 'Kelas wajib dipilih.',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    /**
     * Hapus siswa.
     */
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}
