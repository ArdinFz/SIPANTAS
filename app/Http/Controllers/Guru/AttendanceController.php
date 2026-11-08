<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    // Menampilkan halaman presensi siswa
    public function index(Request $request)
    {
        $classrooms = Classroom::all();
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
        $classroomId = $request->input('classroom_id');

        $students = collect();
        $attendances = [];

        if ($classroomId) {
            // Ambil siswa berdasarkan kelas yang dipilih
            $students = Student::where('classroom_id', $classroomId)->get();

            // Ambil data absensi yang sudah tersimpan di tanggal & kelas tersebut
            $existingAttendances = Attendance::whereIn('student_id', $students->pluck('id'))
                ->where('tanggal', $tanggal)
                ->get();

            foreach ($existingAttendances as $att) {
                $attendances[$att->student_id] = $att->status;
            }
        }

        return view('frontend.attendances.index', compact('classrooms', 'students', 'tanggal', 'classroomId', 'attendances'));
    }

    // Menyimpan atau memperbarui data presensi
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'attendances' => 'required|array',
        ]);

        $tanggal = $request->tanggal;

        foreach ($request->attendances as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'tanggal'    => $tanggal,
                ],
                [
                    'status'     => $status,
                ]
            );
        }

        return redirect()->back()->with('success', 'Data presensi berhasil disimpan!');
    }
}