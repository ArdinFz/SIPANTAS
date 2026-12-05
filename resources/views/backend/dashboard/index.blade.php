@extends('backend.layout.main')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Panel Administrator')
@section('page-subtitle', 'Ringkasan data akademik, rombongan belajar, dan kehadiran harian SDN 2 Kadipiro.')

@section('content')
<!-- 4 KPI Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <!-- Card 1: Total Siswa Aktif -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Siswa Aktif</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalSiswa }} Siswa</h3>
            <p class="text-[11px] font-semibold text-emerald-600 mt-1">
                {{ $totalLaki }} Laki-laki • {{ $totalPerempuan }} Perempuan
            </p>
        </div>
        <div class="w-11 h-11 bg-blue-50 text-primary rounded-xl flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <circle cx="9" cy="8" r="3.5" />
                <path stroke-linecap="round" d="M2.5 20a6.5 6.5 0 0113 0" />
                <circle cx="17" cy="9" r="2.5" />
                <path stroke-linecap="round" d="M16.5 14.5a5 5 0 015 5" />
            </svg>
        </div>
    </div>

    <!-- Card 2: Total Guru Pengajar -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Guru Pengajar</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalGuru }} Guru</h3>
            <p class="text-[11px] font-semibold text-slate-500 mt-1">
                {{ $totalWaliKelas }} Wali Kelas aktif
            </p>
        </div>
        <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <circle cx="12" cy="8" r="4" />
                <path stroke-linecap="round" d="M4 20a8 8 0 0116 0" />
            </svg>
        </div>
    </div>

    <!-- Card 3: Total Rombongan Belajar -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Rombongan Belajar</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalKelas }} Kelas</h3>
            <p class="text-[11px] font-semibold text-primary mt-1">
                {{ $totalMapel }} Mata Pelajaran terdaftar
            </p>
        </div>
        <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5" />
            </svg>
        </div>
    </div>

    <!-- Card 4: Kehadiran Hari Ini -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kehadiran Hari Ini</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $todayPresencePercent }}%</h3>
            <p class="text-[11px] font-medium text-slate-500 mt-1">
                @if ($todayTotalRecorded > 0)
                    {{ $todayStats['Hadir'] }} dari {{ $todayTotalRecorded }} presensi tercatat
                @else
                    Belum ada presensi hari ini
                @endif
            </p>
        </div>
        <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5l2 2 4-4" />
            </svg>
        </div>
    </div>
</div>

<!-- Quick Actions Bar -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-5 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Aksi Cepat Tata Usaha</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pintasan pengelolaan master data utama sekolah</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('students.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-primary hover:bg-primary-dark px-4 py-2 text-xs font-semibold text-white shadow-sm shadow-primary/20 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Tambah Siswa</span>
            </a>
            <a href="{{ route('users.create') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 transition">
                <svg class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Tambah Guru</span>
            </a>
            <a href="{{ route('classrooms.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 transition">
                <svg class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14" />
                </svg>
                <span>Kelola Kelas</span>
            </a>
            <a href="{{ route('subjects.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2 text-xs font-semibold text-slate-700 transition">
                <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 016.5 3H20v16H6.5A2.5 2.5 0 004 21V5.5z" />
                </svg>
                <span>Kelola Mapel</span>
            </a>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Bar Chart Distribusi Siswa per Kelas -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Distribusi Siswa per Kelas</h3>
                <p class="text-xs text-slate-400">Jumlah siswa aktif pada setiap rombongan belajar</p>
            </div>
            <span class="rounded-lg bg-blue-50 px-3 py-1 text-xs font-semibold text-primary border border-blue-100">
                {{ $totalKelas }} Rombel
            </span>
        </div>
        @if ($classDistribution->isEmpty())
            <div class="h-64 flex flex-col items-center justify-center text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                <p class="text-sm font-semibold text-slate-600">Belum ada data kelas</p>
                <p class="text-xs text-slate-400 mt-1">Tambahkan kelas terlebih dahulu untuk melihat grafik distribusi.</p>
            </div>
        @else
            <div class="h-64">
                <canvas id="adminClassBarChart"></canvas>
            </div>
        @endif
    </div>

    <!-- Doughnut Chart Kehadiran Sekolah Hari Ini -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 flex flex-col justify-between">
        <div>
            <h3 class="text-base font-bold text-slate-900">Kehadiran Sekolah Hari Ini</h3>
            <p class="text-xs text-slate-400 mb-4">Rekapitulasi seluruh kelas tanggal {{ \Carbon\Carbon::now()->isoFormat('D MMM Y') }}</p>
            @if ($todayTotalRecorded > 0)
                <div class="h-48 flex justify-center">
                    <canvas id="adminAttendanceDonutChart"></canvas>
                </div>
            @else
                <div class="h-48 flex flex-col items-center justify-center text-center bg-slate-50 rounded-xl border border-dashed border-slate-200 px-4">
                    <svg class="h-8 w-8 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="M12 8v4l3 2" />
                    </svg>
                    <p class="text-xs font-semibold text-slate-500">Belum ada data presensi hari ini</p>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-2.5 text-xs font-medium pt-4 border-t border-slate-100 mt-4">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <span class="text-slate-600">Hadir: <b class="text-slate-900">{{ $todayStats['Hadir'] }}</b></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                <span class="text-slate-600">Sakit: <b class="text-slate-900">{{ $todayStats['Sakit'] }}</b></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-400"></span>
                <span class="text-slate-600">Izin: <b class="text-slate-900">{{ $todayStats['Izin'] }}</b></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                <span class="text-slate-600">Alpa: <b class="text-slate-900">{{ $todayStats['Alpa'] }}</b></span>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Akun Pengajar Terbaru -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
        <div>
            <h3 class="text-base font-bold text-slate-900">Daftar Akun Pengajar (Guru)</h3>
            <p class="text-xs text-slate-400 mt-0.5">Guru yang memiliki hak akses login ke portal akademik SIPANTAS</p>
        </div>
        <a href="{{ route('users.index') }}"
           class="self-start sm:self-auto text-xs font-semibold text-primary hover:text-primary-dark inline-flex items-center gap-1 transition">
            <span>Lihat Semua Guru</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                <tr>
                    <th class="px-4 py-3 rounded-l-xl">No</th>
                    <th class="px-4 py-3">Nama Pengajar</th>
                    <th class="px-4 py-3">Email Sekolah</th>
                    <th class="px-4 py-3">Wali Kelas</th>
                    <th class="px-4 py-3 text-center rounded-r-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($gurus as $index => $guru)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-4 py-3.5 text-slate-400 font-medium">{{ $index + 1 }}</td>
                        <td class="px-4 py-3.5 font-semibold text-slate-800">{{ $guru->name }}</td>
                        <td class="px-4 py-3.5 text-slate-600">{{ $guru->email }}</td>
                        <td class="px-4 py-3.5">
                            @if ($guru->classroom)
                                <span class="inline-flex items-center rounded-full bg-blue-50 border border-blue-100 px-3 py-1 text-xs font-bold text-primary">
                                    {{ $guru->classroom->nama_kelas }}
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
                                    Belum Ditugaskan
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <a href="{{ route('users.edit', $guru->id) }}"
                               class="inline-flex items-center gap-1 rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-primary hover:bg-blue-100 transition">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 4l4 4L8 20H4v-4L16 4z" />
                                </svg>
                                <span>Edit</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-400 text-sm">Belum ada akun guru terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const classCanvas = document.getElementById('adminClassBarChart');
        if (classCanvas) {
            new Chart(classCanvas.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: @json($classDistribution->pluck('nama_kelas')),
                    datasets: [{
                        label: 'Jumlah Siswa',
                        data: @json($classDistribution->pluck('students_count')),
                        backgroundColor: '#014BAA',
                        hoverBackgroundColor: '#003275',
                        borderRadius: 8,
                        barThickness: 32
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: 'rgba(148, 163, 184, 0.15)' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        const donutCanvas = document.getElementById('adminAttendanceDonutChart');
        if (donutCanvas) {
            new Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
                    datasets: [{
                        data: [
                            {{ $todayStats['Hadir'] }},
                            {{ $todayStats['Sakit'] }},
                            {{ $todayStats['Izin'] }},
                            {{ $todayStats['Alpa'] }}
                        ],
                        backgroundColor: ['#10B981', '#FBBF24', '#60A5FA', '#F43F5E'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    cutout: '72%'
                }
            });
        }
    });
</script>
@endpush
