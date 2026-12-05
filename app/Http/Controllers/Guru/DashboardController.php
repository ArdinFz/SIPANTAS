<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Score;
use App\Models\Student;
use App\Models\Subject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user()->load('classroom');
        $classrooms = Classroom::orderBy('nama_kelas')->get();

        $assignedClassroom = $user->classroom;
        $selectedClassroomId = $request->input(
            'classroom_id',
            $assignedClassroom?->id ?? $classrooms->first()?->id
        );

        $activeClassroom = $selectedClassroomId
            ? Classroom::with('waliKelas')->find($selectedClassroomId)
            : null;

        $totalSiswa = 0;
        $totalLaki = 0;
        $totalPerempuan = 0;
        $todayCounts = ['Hadir' => 0, 'Sakit' => 0, 'Izin' => 0, 'Alpa' => 0];
        $todayRecorded = 0;
        $todayPresencePercent = 0;
        $scoreCompletionPercent = 0;
        $filledScoreCount = 0;
        $expectedScoreCount = 0;
        $monthLabels = [];
        $monthRates = [];

        if ($activeClassroom) {
            $students = Student::where('classroom_id', $activeClassroom->id)->get();
            $studentIds = $students->pluck('id');

            $totalSiswa = $students->count();
            $totalLaki = $students->where('jenis_kelamin', 'L')->count();
            $totalPerempuan = $students->where('jenis_kelamin', 'P')->count();

            $today = Carbon::today()->toDateString();
            $todayRaw = Attendance::whereIn('student_id', $studentIds)
                ->whereDate('tanggal', $today)
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status')
                ->toArray();

            $todayCounts = [
                'Hadir' => (int) ($todayRaw['Hadir'] ?? 0),
                'Sakit' => (int) ($todayRaw['Sakit'] ?? 0),
                'Izin'  => (int) ($todayRaw['Izin'] ?? 0),
                'Alpa'  => (int) ($todayRaw['Alpa'] ?? 0),
            ];

            $todayRecorded = array_sum($todayCounts);
            $todayPresencePercent = $todayRecorded > 0
                ? round(($todayCounts['Hadir'] / $todayRecorded) * 100, 1)
                : 0;

            $subjectCount = max(Subject::count(), 1);
            $expectedScoreCount = $totalSiswa * $subjectCount;
            $filledScoreCount = $totalSiswa > 0
                ? Score::whereIn('student_id', $studentIds)->count()
                : 0;
            $scoreCompletionPercent = $expectedScoreCount > 0
                ? min(100, round(($filledScoreCount / $expectedScoreCount) * 100, 1))
                : 0;

            // Tren kehadiran 6 bulan terakhir (real database aggregation)
            for ($i = 5; $i >= 0; $i--) {
                $monthDate = Carbon::now()->startOfMonth()->subMonths($i);
                $monthLabels[] = $monthDate->isoFormat('MMM YYYY');

                $monthAgg = Attendance::whereIn('student_id', $studentIds)
                    ->whereYear('tanggal', $monthDate->year)
                    ->whereMonth('tanggal', $monthDate->month)
                    ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'Hadir' THEN 1 ELSE 0 END) as hadir")
                    ->first();

                $totalMonth = (int) ($monthAgg->total ?? 0);
                $hadirMonth = (int) ($monthAgg->hadir ?? 0);
                $monthRates[] = $totalMonth > 0 ? round(($hadirMonth / $totalMonth) * 100, 1) : 0;
            }
        } else {
            for ($i = 5; $i >= 0; $i--) {
                $monthLabels[] = Carbon::now()->startOfMonth()->subMonths($i)->isoFormat('MMM YYYY');
                $monthRates[] = 0;
            }
        }

        return view('frontend.dashboard.index', compact(
            'classrooms',
            'activeClassroom',
            'assignedClassroom',
            'totalSiswa',
            'totalLaki',
            'totalPerempuan',
            'todayCounts',
            'todayRecorded',
            'todayPresencePercent',
            'scoreCompletionPercent',
            'filledScoreCount',
            'expectedScoreCount',
            'monthLabels',
            'monthRates'
        ));
    }
}
