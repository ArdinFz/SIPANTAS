<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Classroom;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGuru  = User::where('role', 'guru')->count();
        $totalSiswa = Student::count();
        $totalKelas = Classroom::count();
        $gurus      = User::where('role', 'guru')->latest()->take(5)->get();

        return view('backend.dashboard.index', compact('totalGuru', 'totalSiswa', 'totalKelas', 'gurus'));
    }
}