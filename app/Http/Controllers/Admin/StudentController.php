<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Menampilkan daftar siswa
    public function index(Request $request)
    {
        $classrooms = Classroom::all();
        
        $query = Student::with('classroom')->latest();

        // Filter berdasarkan kelas jika dipilih
        if ($request->has('classroom_id') && $request->classroom_id != '') {
            $query->where('classroom_id', $request->classroom_id);
        }

        $students = $query->get();

        return view('backend.students.index', compact('students', 'classrooms'));
    }

    // Form Tambah Siswa
    public function create()
    {
        $classrooms = Classroom::all();
        return view('backend.students.create', compact('classrooms'));
    }

    // Simpan Siswa Baru
    public function store(Request $request)
    {
        $request->validate([
            'nis'           => 'required|string|unique:students,nis',
            'nama_lengkap'  => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'classroom_id'  => 'required|exists:classrooms,id',
        ]);

        Student::create([
            'nis'           => $request->nis,
            'nama_lengkap'  => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'classroom_id'  => $request->classroom_id,
        ]);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    // Form Edit Siswa
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classrooms = Classroom::all();
        return view('backend.students.edit', compact('student', 'classrooms'));
    }

    // Update Data Siswa
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'nis'           => 'required|string|unique:students,nis,' . $id,
            'nama_lengkap'  => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'classroom_id'  => 'required|exists:classrooms,id',
        ]);

        $student->update([
            'nis'           => $request->nis,
            'nama_lengkap'  => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'classroom_id'  => $request->classroom_id,
        ]);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    // Hapus Siswa
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}