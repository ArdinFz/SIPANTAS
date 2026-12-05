<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Score;
use App\Models\Student;
use App\Models\StudentReport;
use App\Models\Subject;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RaporController extends Controller
{
    private const DEFAULT_PERIODE = 'Semester Ganjil 2026/2027';

    /**
     * Daftar direktori siswa untuk Rapor & Rekap Individu.
     */
    public function index(Request $request)
    {
        $classrooms = Classroom::orderBy('nama_kelas')->get();
        $defaultClassroomId = Auth::user()->classroom?->id ?? $classrooms->first()?->id;
        $classroomId = $request->has('classroom_id')
            ? $request->input('classroom_id')
            : $defaultClassroomId;

        $totalSubjects = Subject::count();

        $query = Student::with('classroom')
            ->withCount([
                'scores',
                'attendances as total_attendance_count',
                'attendances as hadir_count' => function ($q) {
                    $q->where('status', 'Hadir');
                },
            ])
            ->orderBy('nama_lengkap');

        if (!empty($classroomId)) {
            $query->where('classroom_id', $classroomId);
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        $students = $query->paginate(15)->withQueryString();
        $selectedClassroom = $classroomId ? Classroom::find($classroomId) : null;

        return view('frontend.rapor.index', compact(
            'classrooms',
            'classroomId',
            'selectedClassroom',
            'students',
            'totalSubjects'
        ));
    }

    /**
     * Halaman detail rapor, editor catatan, dan rekap kehadiran individu siswa.
     */
    public function show(Request $request, Student $student)
    {
        $student->load('classroom.waliKelas');

        $classmates = Student::where('classroom_id', $student->classroom_id)
            ->orderBy('nama_lengkap')
            ->get(['id', 'nis', 'nama_lengkap']);

        $bulan = $request->filled('bulan') ? (int) $request->input('bulan') : null;
        $tahun = (int) $request->input('tahun', Carbon::now()->year);
        $periode = $request->input('periode', self::DEFAULT_PERIODE);

        if ($bulan !== null && ($bulan < 1 || $bulan > 12)) {
            $bulan = null;
        }

        $data = $this->buildStudentRaporData($student, $bulan, $tahun, $periode);
        $bulanList = $this->getMonthOptions();
        $tahunList = range(Carbon::now()->year - 2, Carbon::now()->year + 1);

        return view('frontend.rapor.show', array_merge($data, [
            'student'    => $student,
            'classmates' => $classmates,
            'bulan'      => $bulan,
            'tahun'      => $tahun,
            'periode'    => $periode,
            'bulanList'  => $bulanList,
            'tahunList'  => $tahunList,
        ]));
    }

    /**
     * Simpan catatan per mata pelajaran dan catatan umum wali kelas sekaligus.
     */
    public function saveNotes(Request $request, Student $student)
    {
        $validated = $request->validate([
            'periode'            => 'nullable|string|max:100',
            'catatan_mapel'      => 'nullable|array',
            'catatan_mapel.*'    => 'nullable|string|max:1000',
            'catatan_wali_kelas' => 'nullable|string|max:2000',
        ], [
            'catatan_mapel.*.max'    => 'Catatan mata pelajaran maksimal 1000 karakter.',
            'catatan_wali_kelas.max' => 'Catatan wali kelas maksimal 2000 karakter.',
        ]);

        $periode = trim((string) ($validated['periode'] ?? self::DEFAULT_PERIODE)) ?: self::DEFAULT_PERIODE;
        $catatanMapel = $validated['catatan_mapel'] ?? [];
        $catatanWali = isset($validated['catatan_wali_kelas'])
            ? trim((string) $validated['catatan_wali_kelas'])
            : null;

        DB::transaction(function () use ($student, $periode, $catatanMapel, $catatanWali) {
            if (!empty($catatanMapel)) {
                $subjectMap = Subject::whereIn('id', array_keys($catatanMapel))
                    ->pluck('nama_mapel', 'id');

                foreach ($catatanMapel as $subjectKey => $noteText) {
                    $namaMapel = $subjectMap->get((int) $subjectKey) ?? (is_string($subjectKey) ? $subjectKey : null);
                    if (!$namaMapel) {
                        continue;
                    }

                    $cleanNote = $noteText !== null ? trim((string) $noteText) : null;
                    $cleanNote = $cleanNote === '' ? null : $cleanNote;

                    $score = Score::where('student_id', $student->id)
                        ->where('mapel', $namaMapel)
                        ->first();

                    if ($score) {
                        $score->update(['catatan' => $cleanNote]);
                    } elseif ($cleanNote !== null) {
                        Score::create([
                            'student_id'  => $student->id,
                            'mapel'       => $namaMapel,
                            'nilai_tugas' => 0,
                            'nilai_uts'   => 0,
                            'nilai_uas'   => 0,
                            'nilai_akhir' => 0,
                            'catatan'     => $cleanNote,
                        ]);
                    }
                }
            }

            StudentReport::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'periode'    => $periode,
                ],
                [
                    'catatan_wali_kelas' => $catatanWali === '' ? null : $catatanWali,
                    'updated_by'         => Auth::id(),
                ]
            );
        });

        return redirect()
            ->route('rapor.show', array_filter([
                'student' => $student->id,
                'bulan'   => $request->input('bulan'),
                'tahun'   => $request->input('tahun'),
                'periode' => $periode !== self::DEFAULT_PERIODE ? $periode : null,
            ]))
            ->with('success', 'Semua catatan mata pelajaran dan catatan wali kelas untuk ' . $student->nama_lengkap . ' berhasil disimpan!');
    }

    /**
     * Ekspor PDF Rapor Nilai & Rekap Kehadiran Individu Siswa.
     */
    public function exportPdf(Request $request, Student $student)
    {
        $student->load('classroom.waliKelas');

        $bulan = $request->filled('bulan') ? (int) $request->input('bulan') : null;
        $tahun = (int) $request->input('tahun', Carbon::now()->year);
        $periode = $request->input('periode', self::DEFAULT_PERIODE);

        if ($bulan !== null && ($bulan < 1 || $bulan > 12)) {
            $bulan = null;
        }

        $data = $this->buildStudentRaporData($student, $bulan, $tahun, $periode);
        $bulanList = $this->getMonthOptions();
        $attendancePeriodeLabel = $bulan !== null
            ? ($bulanList[$bulan] ?? '') . ' ' . $tahun
            : $periode . ' (Keseluruhan)';

        $pdf = Pdf::loadView('frontend.rapor.pdf', array_merge($data, [
            'student'                => $student,
            'periode'                => $periode,
            'attendancePeriodeLabel' => $attendancePeriodeLabel,
        ]))->setPaper('a4', 'portrait');

        $safeName = preg_replace('/[^A-Za-z0-9_-]+/', '_', $student->nama_lengkap);
        return $pdf->stream("Rapor_{$student->nis}_{$safeName}.pdf");
    }

    /**
     * Susun data nilai, catatan, dan absensi individu siswa.
     */
    private function buildStudentRaporData(Student $student, ?int $bulan, int $tahun, string $periode): array
    {
        $subjects = Subject::orderBy('nama_mapel')->get();
        $scoresByMapel = Score::where('student_id', $student->id)
            ->get()
            ->keyBy('mapel');

        $subjectRows = $subjects->map(function ($subject) use ($scoresByMapel) {
            $sc = $scoresByMapel->get($subject->nama_mapel);
            $kkm = (int) ($subject->kkm ?? 75);
            $final = $sc ? (float) $sc->nilai_akhir : null;

            return (object) [
                'subject'     => $subject,
                'score'       => $sc,
                'kkm'         => $kkm,
                'nilai_tugas' => $sc ? (float) $sc->nilai_tugas : null,
                'nilai_uts'   => $sc ? (float) $sc->nilai_uts : null,
                'nilai_uas'   => $sc ? (float) $sc->nilai_uas : null,
                'nilai_akhir' => $final,
                'is_tuntas'   => $final !== null ? $final >= $kkm : null,
                'catatan'     => $sc?->catatan,
            ];
        });

        $scoredFinals = $subjectRows
            ->filter(fn ($row) => $row->nilai_akhir !== null)
            ->pluck('nilai_akhir');

        $averageScore = $scoredFinals->isNotEmpty() ? round($scoredFinals->avg(), 1) : null;
        $tuntasCount = $subjectRows->filter(fn ($row) => $row->is_tuntas === true)->count();

        $studentReport = StudentReport::where('student_id', $student->id)
            ->where('periode', $periode)
            ->first();

        $attendanceQuery = Attendance::where('student_id', $student->id);
        if ($bulan !== null) {
            $attendanceQuery->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan);
        }

        $attendanceRaw = (clone $attendanceQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $attendanceSummary = [
            'Hadir' => (int) ($attendanceRaw['Hadir'] ?? 0),
            'Sakit' => (int) ($attendanceRaw['Sakit'] ?? 0),
            'Izin'  => (int) ($attendanceRaw['Izin'] ?? 0),
            'Alpa'  => (int) ($attendanceRaw['Alpa'] ?? 0),
        ];

        $totalEffective = array_sum($attendanceSummary);
        $attendancePercent = $totalEffective > 0
            ? round(($attendanceSummary['Hadir'] / $totalEffective) * 100, 1)
            : null;

        $absenceLogs = (clone $attendanceQuery)
            ->whereIn('status', ['Sakit', 'Izin', 'Alpa'])
            ->orderBy('tanggal', 'asc')
            ->get();

        return [
            'subjectRows'       => $subjectRows,
            'averageScore'      => $averageScore,
            'scoredCount'       => $scoredFinals->count(),
            'tuntasCount'       => $tuntasCount,
            'studentReport'     => $studentReport,
            'attendanceSummary' => $attendanceSummary,
            'totalEffective'    => $totalEffective,
            'attendancePercent' => $attendancePercent,
            'absenceLogs'       => $absenceLogs,
        ];
    }

    /**
     * Daftar nama bulan Bahasa Indonesia.
     */
    private function getMonthOptions(): array
    {
        return [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    }
}
