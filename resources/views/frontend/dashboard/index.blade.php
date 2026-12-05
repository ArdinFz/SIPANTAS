@extends('frontend.layout.main')

@section('title', 'Dashboard Guru')
@section('page-title', 'Dashboard Guru & Wali Kelas')
@section('page-subtitle', 'Pantau kehadiran harian, progres penilaian, dan statistik kelas secara real-time.')

@section('content')
<!-- Active Classroom Bar / Switcher -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-4 sm:p-5 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-primary shrink-0">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-5h6v5" />
            </svg>
        </div>
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rombongan Belajar Aktif</p>
            <div class="flex flex-wrap items-center gap-2 mt-0.5">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900">
                    {{ $activeClassroom ? $activeClassroom->nama_kelas : 'Belum Ada Kelas Terdaftar' }}
                </h2>
                @if ($activeClassroom && $assignedClassroom && $activeClassroom->id === $assignedClassroom->id)
                    <span class="rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                        Kelas Binaan Anda
                    </span>
                @endif
            </div>
        </div>
    </div>

    @if ($classrooms->isNotEmpty())
        <form action="{{ route('guru.dashboard') }}" method="GET" class="flex items-center gap-2">
            <label for="dashboardClassroomSelect" class="text-xs font-semibold text-slate-500">Pilih Kelas:</label>
            <select name="classroom_id" id="dashboardClassroomSelect" onchange="this.form.submit()"
                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                @foreach ($classrooms as $kelas)
                    <option value="{{ $kelas->id }}" {{ $activeClassroom && $activeClassroom->id === $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </form>
    @endif
</div>

<!-- 4 Card Statistik Dinamis -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
    <!-- Card 1: Total Siswa -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Siswa Kelas</p>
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

    <!-- Card 2: Kehadiran Hari Ini -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kehadiran Hari Ini</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $todayPresencePercent }}%</h3>
            <p class="text-[11px] font-medium text-slate-500 mt-1">
                @if ($todayRecorded > 0)
                    {{ $todayCounts['Hadir'] }} dari {{ $todayRecorded }} siswa hadir
                @else
                    Belum diabsen hari ini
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

    <!-- Card 3: Izin / Sakit / Alpa -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tidak Hadir Hari Ini</p>
            @php
                $tidakHadir = $todayCounts['Sakit'] + $todayCounts['Izin'] + $todayCounts['Alpa'];
            @endphp
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $tidakHadir }} Siswa</h3>
            <p class="text-[11px] font-semibold text-amber-600 mt-1">
                {{ $todayCounts['Sakit'] }} Sakit • {{ $todayCounts['Izin'] }} Izin • {{ $todayCounts['Alpa'] }} Alpa
            </p>
        </div>
        <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" d="M12 8v5M12 16h.01" />
            </svg>
        </div>
    </div>

    <!-- Card 4: Progres Input Nilai -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kelengkapan Nilai</p>
            <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $scoreCompletionPercent }}%</h3>
            <p class="text-[11px] font-semibold text-primary mt-1">
                {{ $filledScoreCount }} / {{ $expectedScoreCount }} entri nilai terisi
            </p>
        </div>
        <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center shrink-0">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <rect x="4" y="3" width="16" height="18" rx="2" />
                <path stroke-linecap="round" d="M8 8h8M8 12h8M8 16h5" />
            </svg>
        </div>
    </div>
</div>

<!-- Row Visualisasi Grafik -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Line Chart Tren Kehadiran -->
    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900">Tren Kehadiran Bulanan</h3>
                <p class="text-xs text-slate-400">Persentase kehadiran siswa dalam 6 bulan terakhir</p>
            </div>
            <span class="bg-blue-50 text-primary border border-blue-100 px-3 py-1 rounded-lg text-xs font-bold">
                {{ $activeClassroom ? $activeClassroom->nama_kelas : '-' }}
            </span>
        </div>
        <div class="h-64">
            <canvas id="attendanceLineChart"></canvas>
        </div>
    </div>

    <!-- Doughnut Chart Status Absensi Hari Ini -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 flex flex-col justify-between">
        <div>
            <h3 class="text-base font-bold text-slate-900">Status Absensi Hari Ini</h3>
            <p class="text-xs text-slate-400 mb-4">Rekapitulasi kehadiran tanggal {{ \Carbon\Carbon::now()->isoFormat('D MMM Y') }}</p>
            @if ($todayRecorded > 0)
                <div class="h-48 flex justify-center">
                    <canvas id="attendanceDonutChart"></canvas>
                </div>
            @else
                <div class="h-48 flex flex-col items-center justify-center text-center bg-slate-50 rounded-xl border border-dashed border-slate-200 px-4">
                    <svg class="h-8 w-8 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" d="M12 8v4l3 2" />
                    </svg>
                    <p class="text-xs font-semibold text-slate-600">Presensi hari ini belum diisi</p>
                    @if ($activeClassroom)
                        <a href="{{ route('attendances.index', ['classroom_id' => $activeClassroom->id]) }}"
                           class="mt-2 text-xs font-bold text-primary hover:underline">
                            Isi Presensi Sekarang
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-2.5 text-xs font-medium pt-4 border-t border-slate-100 mt-4">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <span class="text-slate-600">Hadir: <b class="text-slate-900">{{ $todayCounts['Hadir'] }}</b></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                <span class="text-slate-600">Sakit: <b class="text-slate-900">{{ $todayCounts['Sakit'] }}</b></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-400"></span>
                <span class="text-slate-600">Izin: <b class="text-slate-900">{{ $todayCounts['Izin'] }}</b></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                <span class="text-slate-600">Alpa: <b class="text-slate-900">{{ $todayCounts['Alpa'] }}</b></span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lineCanvas = document.getElementById('attendanceLineChart');
        if (lineCanvas) {
            new Chart(lineCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($monthLabels),
                    datasets: [{
                        label: 'Kehadiran (%)',
                        data: @json($monthRates),
                        borderColor: '#014BAA',
                        backgroundColor: 'rgba(1, 75, 170, 0.08)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#014BAA'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            min: 0,
                            max: 100,
                            ticks: {
                                callback: (val) => val + '%'
                            },
                            grid: { color: 'rgba(148, 163, 184, 0.15)' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        const donutCanvas = document.getElementById('attendanceDonutChart');
        if (donutCanvas) {
            new Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
                    datasets: [{
                        data: [
                            {{ $todayCounts['Hadir'] }},
                            {{ $todayCounts['Sakit'] }},
                            {{ $todayCounts['Izin'] }},
                            {{ $todayCounts['Alpa'] }}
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
