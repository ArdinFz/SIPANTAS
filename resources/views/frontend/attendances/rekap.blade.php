@extends('frontend.layout.main')

@section('title', 'Rekap Absensi Bulanan')
@section('page-title', 'Rekap Absensi Bulanan')
@section('page-subtitle', 'Ringkasan kehadiran siswa per bulan lengkap dengan peringatan dini ketidakhadiran.')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 mb-6">
    <!-- Filter Bar -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6 pb-5 border-b border-slate-100">
        <div>
            <h2 class="text-base font-bold text-slate-900">
                Laporan Kehadiran Bulanan
                @if ($selectedClassroom)
                    <span class="ml-2 rounded-full bg-blue-50 border border-blue-100 px-3 py-0.5 text-xs font-bold text-primary">
                        {{ $selectedClassroom->nama_kelas }}
                    </span>
                @endif
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Periode: {{ $bulanList[$bulan] ?? '' }} {{ $tahun }}
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('attendances.rekap') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                <select name="classroom_id" onchange="this.form.submit()"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classrooms as $kelas)
                        <option value="{{ $kelas->id }}" {{ (string) $classroomId === (string) $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>

                <select name="bulan" onchange="this.form.submit()"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    @foreach($bulanList as $num => $namaBulan)
                        <option value="{{ $num }}" {{ (int) $bulan === (int) $num ? 'selected' : '' }}>
                            {{ $namaBulan }}
                        </option>
                    @endforeach
                </select>

                <select name="tahun" onchange="this.form.submit()"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    @foreach($tahunList as $yr)
                        <option value="{{ $yr }}" {{ (int) $tahun === (int) $yr ? 'selected' : '' }}>
                            {{ $yr }}
                        </option>
                    @endforeach
                </select>
            </form>

            @if ($selectedClassroom && $rekapRows->isNotEmpty())
                <a href="{{ route('attendances.rekap.pdf', ['classroom_id' => $selectedClassroom->id, 'bulan' => $bulan, 'tahun' => $tahun]) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-rose-600 hover:bg-rose-700 px-4 py-2 text-xs font-bold text-white shadow-sm transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <rect x="6" y="3" width="12" height="6" rx="1" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 17H4a2 2 0 01-2-2v-4a2 2 0 012-2h16a2 2 0 012 2v4a2 2 0 01-2 2h-2" />
                        <rect x="6" y="14" width="12" height="7" rx="1" />
                    </svg>
                    <span>Cetak Rekap Absensi PDF</span>
                </a>
            @endif
        </div>
    </div>

    @if ($selectedClassroom)
        <!-- Mini Summary Strip -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rata-rata Kehadiran</p>
                <p class="mt-1 text-xl font-extrabold text-primary">{{ $summaryStats['rata_kehadiran'] }}%</p>
            </div>
            <div class="rounded-xl border border-emerald-200/70 bg-emerald-50/50 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Total Hadir</p>
                <p class="mt-1 text-xl font-extrabold text-emerald-700">{{ $summaryStats['hadir'] }} Hari</p>
            </div>
            <div class="rounded-xl border border-amber-200/70 bg-amber-50/50 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Total Sakit / Izin</p>
                <p class="mt-1 text-xl font-extrabold text-amber-700">{{ $summaryStats['sakit'] + $summaryStats['izin'] }} Hari</p>
            </div>
            <div class="rounded-xl border border-rose-200/70 bg-rose-50/50 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wider text-rose-600">Peringatan (Alpa &ge; 3)</p>
                <p class="mt-1 text-xl font-extrabold text-rose-700">{{ $summaryStats['peringatan_count'] }} Siswa</p>
            </div>
        </div>

        <!-- Rekap Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-4 py-3 rounded-l-xl">No</th>
                        <th class="px-4 py-3">NIS</th>
                        <th class="px-4 py-3">Nama Siswa</th>
                        <th class="px-4 py-3 text-center">Hadir</th>
                        <th class="px-4 py-3 text-center">Sakit</th>
                        <th class="px-4 py-3 text-center">Izin</th>
                        <th class="px-4 py-3 text-center">Alpa</th>
                        <th class="px-4 py-3 text-center">Persentase</th>
                        <th class="px-4 py-3 text-center rounded-r-xl">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rekapRows as $index => $row)
                        <tr class="hover:bg-slate-50/70 transition {{ $row->is_warning ? 'bg-rose-50/30' : '' }}">
                            <td class="px-4 py-3.5 text-slate-400 font-medium">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5 font-semibold text-slate-700">{{ $row->student->nis }}</td>
                            <td class="px-4 py-3.5 font-bold text-slate-900">{{ $row->student->nama_lengkap }}</td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex min-w-[2rem] justify-center rounded-lg bg-emerald-50 px-2 py-1 text-xs font-bold text-emerald-700">
                                    {{ $row->hadir }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex min-w-[2rem] justify-center rounded-lg bg-amber-50 px-2 py-1 text-xs font-bold text-amber-700">
                                    {{ $row->sakit }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex min-w-[2rem] justify-center rounded-lg bg-blue-50 px-2 py-1 text-xs font-bold text-blue-700">
                                    {{ $row->izin }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex min-w-[2rem] justify-center rounded-lg {{ $row->alpa >= 3 ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700' }} px-2 py-1 text-xs font-bold">
                                    {{ $row->alpa }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center font-bold {{ $row->persentase !== null && $row->persentase < 75 ? 'text-rose-600' : 'text-primary' }}">
                                {{ $row->persentase !== null ? number_format($row->persentase, 1) . '%' : '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if ($row->is_warning)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-100 border border-rose-200 px-3 py-1 text-xs font-bold text-rose-700">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <circle cx="12" cy="12" r="9" />
                                            <path stroke-linecap="round" d="M12 8v5M12 16h.01" />
                                        </svg>
                                        <span>Peringatan (Alpa &ge; 3)</span>
                                    </span>
                                @elseif ($row->total > 0)
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-xs font-bold text-emerald-700">
                                        Baik
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
                                        Belum Ada Data
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center">
                                <p class="text-sm font-semibold text-slate-600">Belum ada data siswa pada kelas ini</p>
                                <p class="mt-1 text-xs text-slate-400">Pilih kelas lain atau hubungi Admin TU untuk menambahkan siswa.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-14 bg-slate-50 rounded-2xl border border-dashed border-slate-200 px-4">
            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <rect x="3" y="5" width="18" height="16" rx="2" />
                <path stroke-linecap="round" d="M8 14h8M8 18h5" />
            </svg>
            <p class="text-sm font-bold text-slate-700 mt-3">Pilih Kelas Terlebih Dahulu</p>
            <p class="text-xs text-slate-500 mt-1">Gunakan filter kelas, bulan, dan tahun untuk menampilkan rekapitulasi absensi bulanan.</p>
        </div>
    @endif
</div>
@endsection
