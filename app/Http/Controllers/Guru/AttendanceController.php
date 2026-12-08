<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    /**
     * Menampilkan halaman presensi harian siswa.
     */
    public function index(Request $request)
    {
        $classrooms = Classroom::orderBy('nama_kelas')->get();
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
        if ($request->filled('tanggal') && $tanggal > Carbon::today()->toDateString()) {
            return redirect()
                ->route('attendances.index', array_filter([
                    'classroom_id' => $request->input('classroom_id'),
                    'tanggal' => Carbon::today()->toDateString(),
                ]))
                ->with('warning', 'Tanggal presensi tidak dapat melebihi hari ini.');
        }
        $defaultClassroomId = Auth::user()->classroom?->id;
        $classroomId = $request->has('classroom_id')
            ? $request->input('classroom_id')
            : $defaultClassroomId;

        $students = collect();
        $attendances = [];
        $selectedClassroom = null;

        if ($classroomId) {
            $selectedClassroom = Classroom::with('waliKelas')->find($classroomId);
            if ($selectedClassroom) {
                $students = Student::where('classroom_id', $classroomId)
                    ->orderBy('nama_lengkap')
                    ->get();

                $existingAttendances = Attendance::whereIn('student_id', $students->pluck('id'))
                    ->whereDate('tanggal', $tanggal)
                    ->get();

                foreach ($existingAttendances as $att) {
                    $attendances[$att->student_id] = $att->status;
                }
            }
        }

        return view('frontend.attendances.index', compact(
            'classrooms',
            'selectedClassroom',
            'students',
            'tanggal',
            'classroomId',
            'attendances'
        ));
    }

    /**
     * Menyimpan atau memperbarui data presensi harian.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'       => ['required', 'date', 'before_or_equal:today'],
            'classroom_id'  => 'nullable|exists:classrooms,id',
            'attendances'   => 'required|array|min:1',
            'attendances.*' => 'required|in:Hadir,Sakit,Izin,Alpa',
        ], [
            'tanggal.required'       => 'Tanggal presensi wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal presensi maksimal hari ini dan tidak boleh untuk hari esok.',
            'attendances.required'   => 'Data presensi siswa tidak boleh kosong.',
            'attendances.*.in'       => 'Status kehadiran tidak valid.',
        ]);

        $tanggal = $validated['tanggal'];

        foreach ($validated['attendances'] as $studentId => $status) {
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

        return redirect()
            ->route('attendances.index', [
                'classroom_id' => $request->input('classroom_id'),
                'tanggal'      => $tanggal,
            ])
            ->with('success', 'Data presensi tanggal ' . Carbon::parse($tanggal)->isoFormat('D MMMM Y') . ' berhasil disimpan!');
    }

    /**
     * Menampilkan rekap absensi bulanan siswa.
     */
    public function rekap(Request $request)
    {
        $classrooms = Classroom::orderBy('nama_kelas')->get();
        $defaultClassroomId = Auth::user()->classroom?->id ?? $classrooms->first()?->id;

        $classroomId = $request->has('classroom_id')
            ? $request->input('classroom_id')
            : $defaultClassroomId;

        $bulan = (int) $request->input('bulan', Carbon::now()->month);
        $tahun = (int) $request->input('tahun', Carbon::now()->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = Carbon::now()->month;
        }

        [$selectedClassroom, $rekapRows, $summaryStats] = $this->buildRekapData($classroomId, $bulan, $tahun);

        $bulanList = $this->getMonthOptions();
        $tahunList = range(Carbon::now()->year - 2, Carbon::now()->year + 1);

        return view('frontend.attendances.rekap', compact(
            'classrooms',
            'classroomId',
            'selectedClassroom',
            'bulan',
            'tahun',
            'bulanList',
            'tahunList',
            'rekapRows',
            'summaryStats'
        ));
    }

    /**
     * Ekspor rekap absensi bulanan ke PDF resmi.
     */
    public function exportRekapPdf(Request $request)
    {
        $classroomId = $request->input('classroom_id', Auth::user()->classroom?->id);
        $bulan = (int) $request->input('bulan', Carbon::now()->month);
        $tahun = (int) $request->input('tahun', Carbon::now()->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = Carbon::now()->month;
        }

        Classroom::findOrFail($classroomId);

        [$selectedClassroom, $rekapRows, $summaryStats] = $this->buildRekapData($classroomId, $bulan, $tahun);
        $namaBulan = $this->getMonthOptions()[$bulan] ?? Carbon::create()->month($bulan)->isoFormat('MMMM');

        $pdf = Pdf::loadView('frontend.attendances.rekap-pdf', compact(
            'selectedClassroom',
            'rekapRows',
            'summaryStats',
            'bulan',
            'tahun',
            'namaBulan'
        ))->setPaper('a4', 'portrait');

        $safeClass = str_replace(' ', '_', $selectedClassroom->nama_kelas);
        return $pdf->download("Rekap_Absensi_{$safeClass}_{$namaBulan}_{$tahun}.pdf");
    }

    /**
     * Susun data rekap absensi bulanan tanpa N+1 query.
     */
    private function buildRekapData($classroomId, int $bulan, int $tahun): array
    {
        $selectedClassroom = $classroomId ? Classroom::with('waliKelas')->find($classroomId) : null;
        $rekapRows = collect();
        $summaryStats = [
            'total_siswa' => 0,
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpa' => 0,
            'peringatan_count' => 0,
            'rata_kehadiran' => 0,
        ];

        if (!$selectedClassroom) {
            return [$selectedClassroom, $rekapRows, $summaryStats];
        }

        $students = Student::where('classroom_id', $selectedClassroom->id)
            ->orderBy('nama_lengkap')
            ->get();

        if ($students->isEmpty()) {
            return [$selectedClassroom, $rekapRows, $summaryStats];
        }

        $aggregates = Attendance::whereIn('student_id', $students->pluck('id'))
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->selectRaw("
                student_id,
                SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN status = 'Sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN status = 'Izin' THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN status = 'Alpa' THEN 1 ELSE 0 END) as alpa
            ")
            ->groupBy('student_id')
            ->get()
            ->keyBy('student_id');

        $totalPersentaseSum = 0;
        $studentsWithRecords = 0;

        $rekapRows = $students->map(function ($student) use ($aggregates, &$summaryStats, &$totalPersentaseSum, &$studentsWithRecords) {
            $agg = $aggregates->get($student->id);
            $hadir = (int) ($agg->hadir ?? 0);
            $sakit = (int) ($agg->sakit ?? 0);
            $izin  = (int) ($agg->izin ?? 0);
            $alpa  = (int) ($agg->alpa ?? 0);
            $total = $hadir + $sakit + $izin + $alpa;

            $persentase = $total > 0 ? round(($hadir / $total) * 100, 1) : null;
            $isWarning = $alpa >= 3;

            $summaryStats['hadir'] += $hadir;
            $summaryStats['sakit'] += $sakit;
            $summaryStats['izin'] += $izin;
            $summaryStats['alpa'] += $alpa;
            if ($isWarning) {
                $summaryStats['peringatan_count']++;
            }
            if ($persentase !== null) {
                $totalPersentaseSum += $persentase;
                $studentsWithRecords++;
            }

            return (object) [
                'student'    => $student,
                'hadir'      => $hadir,
                'sakit'      => $sakit,
                'izin'       => $izin,
                'alpa'       => $alpa,
                'total'      => $total,
                'persentase' => $persentase,
                'is_warning' => $isWarning,
            ];
        });

        $summaryStats['total_siswa'] = $students->count();
        $summaryStats['rata_kehadiran'] = $studentsWithRecords > 0
            ? round($totalPersentaseSum / $studentsWithRecords, 1)
            : 0;

        return [$selectedClassroom, $rekapRows, $summaryStats];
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
