<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Score;
use App\Models\Student;
use App\Models\Subject;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScoreController extends Controller
{
    /**
     * Menampilkan halaman input & pengolahan nilai.
     */
    public function index(Request $request)
    {
        $classrooms = Classroom::orderBy('nama_kelas')->get();
        $subjects = Subject::orderBy('nama_mapel')->get();

        $defaultClassroomId = Auth::user()->classroom?->id;
        $classroomId = $request->has('classroom_id')
            ? $request->input('classroom_id')
            : $defaultClassroomId;

        $defaultMapel = $subjects->first()?->nama_mapel ?? 'Matematika';
        $mapel = $request->input('mapel', $defaultMapel);
        $selectedSubject = $subjects->firstWhere('nama_mapel', $mapel);
        $kkm = $selectedSubject?->kkm ?? 75;

        $students = collect();
        $scores = [];
        $selectedClassroom = null;

        if ($classroomId) {
            $selectedClassroom = Classroom::with('waliKelas')->find($classroomId);
            if ($selectedClassroom) {
                $students = Student::where('classroom_id', $classroomId)
                    ->orderBy('nama_lengkap')
                    ->get();

                $existingScores = Score::whereIn('student_id', $students->pluck('id'))
                    ->where('mapel', $mapel)
                    ->get();

                foreach ($existingScores as $sc) {
                    $scores[$sc->student_id] = $sc;
                }
            }
        }

        return view('frontend.scores.index', compact(
            'classrooms',
            'subjects',
            'selectedClassroom',
            'classroomId',
            'mapel',
            'kkm',
            'students',
            'scores'
        ));
    }

    /**
     * Menyimpan & mengalkulasi nilai akhir otomatis (30% Tugas + 30% UTS + 40% UAS).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'mapel'          => 'required|string|max:100',
            'classroom_id'   => 'nullable|exists:classrooms,id',
            'scores'         => 'required|array|min:1',
            'scores.*.tugas' => 'nullable|numeric|min:0|max:100',
            'scores.*.uts'   => 'nullable|numeric|min:0|max:100',
            'scores.*.uas'   => 'nullable|numeric|min:0|max:100',
        ], [
            'mapel.required'         => 'Mata pelajaran wajib dipilih.',
            'scores.*.tugas.numeric' => 'Nilai Tugas harus berupa angka.',
            'scores.*.tugas.min'     => 'Nilai Tugas minimal 0.',
            'scores.*.tugas.max'     => 'Nilai Tugas maksimal 100.',
            'scores.*.uts.numeric'   => 'Nilai UTS harus berupa angka.',
            'scores.*.uts.min'       => 'Nilai UTS minimal 0.',
            'scores.*.uts.max'       => 'Nilai UTS maksimal 100.',
            'scores.*.uas.numeric'   => 'Nilai UAS harus berupa angka.',
            'scores.*.uas.min'       => 'Nilai UAS minimal 0.',
            'scores.*.uas.max'       => 'Nilai UAS maksimal 100.',
        ]);

        $mapel = $validated['mapel'];

        foreach ($validated['scores'] as $studentId => $nilai) {
            $tugas = (float) ($nilai['tugas'] ?? 0);
            $uts   = (float) ($nilai['uts'] ?? 0);
            $uas   = (float) ($nilai['uas'] ?? 0);

            $nilaiAkhir = round(($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40), 2);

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

        return redirect()
            ->route('scores.index', [
                'classroom_id' => $request->input('classroom_id'),
                'mapel'        => $mapel,
            ])
            ->with('success', 'Pengolahan nilai mata pelajaran ' . $mapel . ' berhasil disimpan dan dihitung otomatis!');
    }

    /**
     * Ekspor Cetak PDF Rekap Nilai resmi.
     */
    public function exportPdf(Request $request)
    {
        $classroomId = $request->input('classroom_id');
        $mapel = $request->input('mapel', 'Matematika');

        $classroom = Classroom::with('waliKelas')->findOrFail($classroomId);
        $subject = Subject::where('nama_mapel', $mapel)->first();
        $kkm = $subject?->kkm ?? 75;

        $students = Student::where('classroom_id', $classroomId)
            ->orderBy('nama_lengkap')
            ->get();

        $scores = Score::whereIn('student_id', $students->pluck('id'))
            ->where('mapel', $mapel)
            ->get()
            ->keyBy('student_id');

        $scoredValues = $scores->pluck('nilai_akhir')->map(fn ($v) => (float) $v);
        $summary = [
            'average'      => $scoredValues->isNotEmpty() ? round($scoredValues->avg(), 1) : null,
            'highest'      => $scoredValues->isNotEmpty() ? round($scoredValues->max(), 1) : null,
            'lowest'       => $scoredValues->isNotEmpty() ? round($scoredValues->min(), 1) : null,
            'tuntas_count' => $scoredValues->filter(fn ($v) => $v >= $kkm)->count(),
            'scored_count' => $scoredValues->count(),
        ];

        $pdf = Pdf::loadView('frontend.scores.pdf', compact(
            'classroom',
            'mapel',
            'kkm',
            'students',
            'scores',
            'summary'
        ))->setPaper('a4', 'portrait');

        $safeClass = str_replace(' ', '_', $classroom->nama_kelas);
        $safeMapel = str_replace(' ', '_', $mapel);
        return $pdf->download("Rekap_Nilai_{$safeClass}_{$safeMapel}.pdf");
    }
}
