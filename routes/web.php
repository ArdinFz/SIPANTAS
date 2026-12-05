<?php

use App\Http\Controllers\Admin\ClassroomController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Guru\AttendanceController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\RaporController;
use App\Http\Controllers\Guru\ScoreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Portal Publik & Autentikasi (SIPANTAS - SDN 2 Kadipiro)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Panel Administrator / Tata Usaha (Backend)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');

    // Kelola Akun Guru
    Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::resource('users', UserController::class)->except(['show']);

    // Master Data Siswa, Kelas & Mata Pelajaran
    Route::resource('students', StudentController::class)->except(['show']);
    Route::resource('classrooms', ClassroomController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::resource('subjects', SubjectController::class)->only(['index', 'store', 'update', 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Panel Guru / Wali Kelas (Frontend)
|--------------------------------------------------------------------------
*/
Route::prefix('guru')->middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/dashboard', [GuruDashboard::class, 'index'])->name('guru.dashboard');

    // Modul Presensi Harian & Rekap Bulanan
    Route::get('/attendances/rekap', [AttendanceController::class, 'rekap'])->name('attendances.rekap');
    Route::get('/attendances/rekap-pdf', [AttendanceController::class, 'exportRekapPdf'])->name('attendances.rekap.pdf');
    Route::resource('attendances', AttendanceController::class)->only(['index', 'store']);

    // Modul Pengolahan Nilai & Ekspor PDF
    Route::get('/scores/export-pdf', [ScoreController::class, 'exportPdf'])->name('guru.reports.pdf');
    Route::resource('scores', ScoreController::class)->only(['index', 'store']);

    // Modul Rapor & Rekap Individu Siswa
    Route::get('/rapor', [RaporController::class, 'index'])->name('rapor.index');
    Route::get('/rapor/{student}', [RaporController::class, 'show'])->name('rapor.show');
    Route::post('/rapor/{student}/notes', [RaporController::class, 'saveNotes'])->name('rapor.save-notes');
    Route::get('/rapor/{student}/pdf', [RaporController::class, 'exportPdf'])->name('rapor.pdf');
});
