<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Score;
use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ScoreController extends Controller
{
    // Menampilkan halaman input nilai
    public function index(Request $request)
    {
        $classrooms = Classroom::all();
        $classroomId = $request->input('classroom_id');
        $mapel = $request->input('mapel', 'Matematika');

        $students = collect();
        $scores = [];

        if ($classroomId) {
            $students = Student::where('classroom_id', $classroomId)->get();
            $existingScores = Score::whereIn('student_id', $students->pluck('id'))
                ->where('mapel', $mapel)
                ->get();

            foreach ($existingScores as $sc) {
                $scores[$sc->student_id] = $sc;
            }
        }

        return view('frontend.scores.index', compact('classrooms', 'classroomId', 'mapel', 'students', 'scores'));
    }

    // Menyimpan & Mengalkulasi Nilai Akhir Otomatis
    public function store(Request $request)
    {
        $request->validate([
            'mapel' => 'required|string',
            'scores' => 'required|array',
        ]);

        $mapel = $request->mapel;

        foreach ($request->scores as $studentId => $nilai) {
            $tugas = $nilai['tugas'] ?? 0;
            $uts   = $nilai['uts'] ?? 0;
            $uas   = $nilai['uas'] ?? 0;

            // Rumus Pembobotan: 30% Tugas + 30% UTS + 40% UAS
            $nilaiAkhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);

            Score::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'mapel'      => $mapel,
                ],
                [
                    'nilai_tugas' => $tugas,
                    'nilai_uts'   => $uts,
                    'nilai_uas'   => $uas,
                    'nilai_akhir' => $nilaiAkhir,
                ]
            );
        }

        return redirect()->back()->with('success', 'Pengolahan nilai berhasil disimpan dan dihitung otomatis!');
    }

    // Ekspor Cetak PDF Rekap Nilai
    public function exportPdf(Request $request)
    {
        $classroomId = $request->input('classroom_id');
        $mapel = $request->input('mapel', 'Matematika');

        $classroom = Classroom::findOrFail($classroomId);
        $students = Student::where('classroom_id', $classroomId)->get();
        $scores = Score::whereIn('student_id', $students->pluck('id'))
            ->where('mapel', $mapel)
            ->get()
            ->keyBy('student_id');

        $pdf = Pdf::loadView('frontend.scores.pdf', compact('classroom', 'mapel', 'students', 'scores'));
        return $pdf->download('Rekap_Nilai_' . $classroom->nama_kelas . '_' . $mapel . '.pdf');
    }
}