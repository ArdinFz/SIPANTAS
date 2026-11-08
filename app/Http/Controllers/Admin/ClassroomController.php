<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::withCount('students')->get();
        return view('backend.classrooms.index', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:classrooms,nama_kelas',
        ]);

        Classroom::create([
            'nama_kelas' => $request->nama_kelas,
        ]);

        return redirect()->route('classrooms.index')->with('success', 'Kelas baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $classroom = Classroom::findOrFail($id);
        $classroom->delete();

        return redirect()->route('classrooms.index')->with('success', 'Data kelas berhasil dihapus!');
    }
}