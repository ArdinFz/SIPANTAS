<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGuru = User::where('role', 'guru')->count();
        $totalWaliKelas = Classroom::whereNotNull('user_id')->distinct('user_id')->count('user_id');

        $totalSiswa = Student::count();
        $totalLaki = Student::where('jenis_kelamin', 'L')->count();
        $totalPerempuan = Student::where('jenis_kelamin', 'P')->count();

        $totalKelas = Classroom::count();
        $totalMapel = Subject::count();

        $today = Carbon::today()->toDateString();
        $todayAttendanceRaw = Attendance::whereDate('tanggal', $today)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $todayStats = [
            'Hadir' => (int) ($todayAttendanceRaw['Hadir'] ?? 0),
            'Sakit' => (int) ($todayAttendanceRaw['Sakit'] ?? 0),
            'Izin'  => (int) ($todayAttendanceRaw['Izin'] ?? 0),
            'Alpa'  => (int) ($todayAttendanceRaw['Alpa'] ?? 0),
        ];

        $todayTotalRecorded = array_sum($todayStats);
        $todayPresencePercent = $todayTotalRecorded > 0
            ? round(($todayStats['Hadir'] / $todayTotalRecorded) * 100, 1)
            : 0;

        $classDistribution = Classroom::withCount('students')
            ->orderBy('nama_kelas')
            ->get();

        $gurus = User::with('classroom')
            ->where('role', 'guru')
            ->latest()
            ->take(5)
            ->get();

        return view('backend.dashboard.index', compact(
            'totalGuru',
            'totalWaliKelas',
            'totalSiswa',
            'totalLaki',
            'totalPerempuan',
            'totalKelas',
            'totalMapel',
            'todayStats',
            'todayTotalRecorded',
            'todayPresencePercent',
            'classDistribution',
            'gurus'
        ));
    }
}
