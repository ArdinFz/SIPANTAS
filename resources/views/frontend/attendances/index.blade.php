@extends('frontend.layout.main')

@section('title', 'Presensi Harian')
@section('page-title', 'Presensi & Absensi Harian')
@section('page-subtitle', 'Pencatatan kehadiran siswa SDN 2 Kadipiro berdasarkan tanggal dan kelas.')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 mb-6">
    <!-- Header Filter -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6 pb-5 border-b border-slate-100">
        <div>
            <h2 class="text-base font-bold text-slate-900">
                Daftar Hadir Siswa
                @if ($selectedClassroom)
                    <span class="ml-2 rounded-full bg-blue-50 border border-blue-100 px-3 py-0.5 text-xs font-bold text-primary">
                        {{ $selectedClassroom->nama_kelas }}
                    </span>
                @endif
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Tanggal: {{ \Carbon\Carbon::parse($tanggal)->isoFormat('dddd, D MMMM Y') }}
            </p>
        </div>

        <form action="{{ route('attendances.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div>
                <input type="date" name="tanggal" value="{{ $tanggal }}" max="{{ \Carbon\Carbon::today()->toDateString() }}" onchange="this.form.submit()"
                       class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
            </div>
            <div>
                <select name="classroom_id" onchange="this.form.submit()"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classrooms as $kelas)
                        <option value="{{ $kelas->id }}" {{ (string) $classroomId === (string) $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if ($classroomId)
                <a href="{{ route('attendances.rekap', ['classroom_id' => $classroomId]) }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 px-3.5 py-2 text-xs font-semibold text-slate-700 transition">
                    <svg class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path stroke-linecap="round" d="M8 14h8M8 18h5" />
                    </svg>
                    <span>Lihat Rekap Bulanan</span>
                </a>
            @endif
        </form>
    </div>

    @if ($classroomId && $selectedClassroom)
        @if ($students->isNotEmpty())
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-slate-50 border border-slate-200/70 px-4 py-3">
                <p class="text-xs text-slate-600">
                    Total <strong class="text-slate-900">{{ $students->count() }} siswa</strong> pada kelas {{ $selectedClassroom->nama_kelas }}. Klik status kehadiran atau gunakan tombol bantu di samping.
                </p>
                <button type="button" id="markAllHadirBtn"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5l2 2 4-4" />
                    </svg>
                    <span>Tandai Semua Hadir</span>
                </button>
            </div>
        @endif

        <form action="{{ route('attendances.store') }}" method="POST" data-loading>
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggal }}" max="{{ \Carbon\Carbon::today()->toDateString() }}">
            <input type="hidden" name="classroom_id" value="{{ $classroomId }}">

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">No</th>
                            <th class="px-4 py-3">NIS</th>
                            <th class="px-4 py-3">Nama Siswa</th>
                            <th class="px-4 py-3 text-center rounded-r-xl">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($students as $index => $siswa)
                            @php
                                $statusSebelumnya = old("attendances.{$siswa->id}", $attendances[$siswa->id] ?? 'Hadir');
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3.5 text-slate-400 font-medium">{{ $index + 1 }}</td>
                                <td class="px-4 py-3.5 font-semibold text-slate-700">{{ $siswa->nis }}</td>
                                <td class="px-4 py-3.5 font-bold text-slate-900">{{ $siswa->nama_lengkap }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-wrap items-center justify-center gap-2">
                                        <!-- Pill Hadir -->
                                        <label class="cursor-pointer select-none">
                                            <input type="radio" name="attendances[{{ $siswa->id }}]" value="Hadir"
                                                   data-attendance-hadir
                                                   {{ $statusSebelumnya === 'Hadir' ? 'checked' : '' }}
                                                   class="sr-only peer">
                                            <span class="inline-flex items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50/60 px-3.5 py-1.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 peer-checked:shadow-sm">
                                                Hadir
                                            </span>
                                        </label>

                                        <!-- Pill Sakit -->
                                        <label class="cursor-pointer select-none">
                                            <input type="radio" name="attendances[{{ $siswa->id }}]" value="Sakit"
                                                   {{ $statusSebelumnya === 'Sakit' ? 'checked' : '' }}
                                                   class="sr-only peer">
                                            <span class="inline-flex items-center justify-center rounded-xl border border-amber-200 bg-amber-50/60 px-3.5 py-1.5 text-xs font-bold text-amber-700 transition hover:bg-amber-100 peer-checked:bg-amber-500 peer-checked:text-white peer-checked:border-amber-500 peer-checked:shadow-sm">
                                                Sakit
                                            </span>
                                        </label>

                                        <!-- Pill Izin -->
                                        <label class="cursor-pointer select-none">
                                            <input type="radio" name="attendances[{{ $siswa->id }}]" value="Izin"
                                                   {{ $statusSebelumnya === 'Izin' ? 'checked' : '' }}
                                                   class="sr-only peer">
                                            <span class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-blue-50/60 px-3.5 py-1.5 text-xs font-bold text-blue-700 transition hover:bg-blue-100 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 peer-checked:shadow-sm">
                                                Izin
                                            </span>
                                        </label>

                                        <!-- Pill Alpa -->
                                        <label class="cursor-pointer select-none">
                                            <input type="radio" name="attendances[{{ $siswa->id }}]" value="Alpa"
                                                   {{ $statusSebelumnya === 'Alpa' ? 'checked' : '' }}
                                                   class="sr-only peer">
                                            <span class="inline-flex items-center justify-center rounded-xl border border-rose-200 bg-rose-50/60 px-3.5 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100 peer-checked:bg-rose-600 peer-checked:text-white peer-checked:border-rose-600 peer-checked:shadow-sm">
                                                Alpa
                                            </span>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center">
                                    <svg class="mx-auto h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <circle cx="9" cy="8" r="3.5" />
                                        <path stroke-linecap="round" d="M2.5 20a6.5 6.5 0 0113 0" />
                                    </svg>
                                    <p class="mt-2 text-sm font-semibold text-slate-600">Belum ada data siswa di kelas ini</p>
                                    <p class="mt-1 text-xs text-slate-400">Hubungi Admin TU untuk menambahkan siswa ke kelas {{ $selectedClassroom->nama_kelas }}.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($students->count() > 0)
                <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                    <button type="submit" data-loading-text="Menyimpan Presensi..."
                            class="inline-flex items-center gap-2 bg-primary hover:bg-primary-dark text-white text-xs font-bold px-6 py-3 rounded-xl shadow-md shadow-primary/20 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Presensi Hari Ini</span>
                    </button>
                </div>
            @endif
        </form>
    @else
        <div class="text-center py-14 bg-slate-50 rounded-2xl border border-dashed border-slate-200 px-4">
            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.5l2 2 4-4" />
            </svg>
            <p class="text-sm font-bold text-slate-700 mt-3">Pilih Kelas Terlebih Dahulu</p>
            <p class="text-xs text-slate-500 mt-1">Gunakan filter kelas di pojok kanan atas untuk memulai pencatatan presensi harian.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const markAllBtn = document.getElementById('markAllHadirBtn');
        if (!markAllBtn) return;

        markAllBtn.addEventListener('click', function () {
            document.querySelectorAll('input[type="radio"][data-attendance-hadir]').forEach(function (radio) {
                radio.checked = true;
            });
        });
    });
</script>
@endpush
