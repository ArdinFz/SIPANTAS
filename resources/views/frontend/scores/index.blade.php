@extends('frontend.layout.main')

@section('title', 'Pengolahan Nilai')
@section('page-title', 'Pengolahan Nilai Siswa')
@section('page-subtitle', 'Input dan kalkulasi nilai otomatis (30% Tugas + 30% UTS + 40% UAS) SDN 2 Kadipiro.')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 mb-6">
    <!-- Header Filter -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6 pb-5 border-b border-slate-100">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="text-base font-bold text-slate-900">Input Nilai Akademik</h2>
                <span class="rounded-full bg-blue-50 border border-blue-100 px-3 py-0.5 text-xs font-bold text-primary">
                    KKM: {{ $kkm }}
                </span>
            </div>
            <p class="text-xs text-slate-400 mt-1">
                Nilai akhir dihitung otomatis secara real-time saat angka dimasukkan
            </p>
        </div>

        <form action="{{ route('scores.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div>
                <select name="mapel" onchange="this.form.submit()"
                        class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    @forelse($subjects as $subject)
                        <option value="{{ $subject->nama_mapel }}" {{ $mapel === $subject->nama_mapel ? 'selected' : '' }}>
                            {{ $subject->nama_mapel }} (KKM {{ $subject->kkm }})
                        </option>
                    @empty
                        <option value="{{ $mapel }}" selected>{{ $mapel }}</option>
                    @endforelse
                </select>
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

            @if ($classroomId && $selectedClassroom && $students->isNotEmpty())
                <a href="{{ route('guru.reports.pdf', ['classroom_id' => $classroomId, 'mapel' => $mapel]) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-rose-600 hover:bg-rose-700 px-4 py-2 text-xs font-bold text-white shadow-sm transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <rect x="6" y="3" width="12" height="6" rx="1" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 17H4a2 2 0 01-2-2v-4a2 2 0 012-2h16a2 2 0 012 2v4a2 2 0 01-2 2h-2" />
                        <rect x="6" y="14" width="12" height="7" rx="1" />
                    </svg>
                    <span>Cetak Rekap PDF</span>
                </a>
            @endif
        </form>
    </div>

    @if ($classroomId && $selectedClassroom)
        <form action="{{ route('scores.store') }}" method="POST" data-loading>
            @csrf
            <input type="hidden" name="mapel" value="{{ $mapel }}">
            <input type="hidden" name="classroom_id" value="{{ $classroomId }}">

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600" id="scoresTable" data-kkm="{{ $kkm }}">
                    <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">No</th>
                            <th class="px-4 py-3">NIS</th>
                            <th class="px-4 py-3">Nama Siswa</th>
                            <th class="px-4 py-3 text-center">Tugas (30%)</th>
                            <th class="px-4 py-3 text-center">UTS (30%)</th>
                            <th class="px-4 py-3 text-center">UAS (40%)</th>
                            <th class="px-4 py-3 text-center">Nilai Akhir</th>
                            <th class="px-4 py-3 text-center rounded-r-xl">Status KKM</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($students as $index => $siswa)
                            @php
                                $sc = $scores[$siswa->id] ?? null;
                                $tugasVal = old("scores.{$siswa->id}.tugas", $sc ? $sc->nilai_tugas : '');
                                $utsVal   = old("scores.{$siswa->id}.uts", $sc ? $sc->nilai_uts : '');
                                $uasVal   = old("scores.{$siswa->id}.uas", $sc ? $sc->nilai_uas : '');
                                $hasScore = $sc !== null || ($tugasVal !== '' || $utsVal !== '' || $uasVal !== '');
                                $finalVal = $sc ? (float) $sc->nilai_akhir : null;
                                if ($finalVal === null && $hasScore) {
                                    $finalVal = ((float) $tugasVal * 0.30) + ((float) $utsVal * 0.30) + ((float) $uasVal * 0.40);
                                }
                                $belowKkm = $finalVal !== null && $finalVal < $kkm;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition score-row">
                                <td class="px-4 py-3.5 text-slate-400 font-medium">{{ $index + 1 }}</td>
                                <td class="px-4 py-3.5 font-semibold text-slate-700">{{ $siswa->nis }}</td>
                                <td class="px-4 py-3.5 font-bold text-slate-900">{{ $siswa->nama_lengkap }}</td>
                                <td class="px-4 py-3.5 text-center">
                                    <input type="number" step="0.1" min="0" max="100"
                                           name="scores[{{ $siswa->id }}][tugas]"
                                           value="{{ $tugasVal }}"
                                           data-role="tugas"
                                           class="score-input w-20 text-center px-2.5 py-1.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                           placeholder="0">
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <input type="number" step="0.1" min="0" max="100"
                                           name="scores[{{ $siswa->id }}][uts]"
                                           value="{{ $utsVal }}"
                                           data-role="uts"
                                           class="score-input w-20 text-center px-2.5 py-1.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                           placeholder="0">
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <input type="number" step="0.1" min="0" max="100"
                                           name="scores[{{ $siswa->id }}][uas]"
                                           value="{{ $uasVal }}"
                                           data-role="uas"
                                           class="score-input w-20 text-center px-2.5 py-1.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                                           placeholder="0">
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="final-score font-extrabold text-sm {{ $belowKkm ? 'text-rose-600' : 'text-primary' }}">
                                        {{ $finalVal !== null ? number_format($finalVal, 1) : '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="kkm-badge inline-flex items-center rounded-full px-3 py-1 text-xs font-bold border
                                        @if ($finalVal === null)
                                            bg-slate-100 text-slate-500 border-slate-200
                                        @elseif ($belowKkm)
                                            bg-rose-50 text-rose-700 border-rose-200
                                        @else
                                            bg-emerald-50 text-emerald-700 border-emerald-200
                                        @endif">
                                        @if ($finalVal === null)
                                            Belum Diisi
                                        @elseif ($belowKkm)
                                            Di Bawah KKM
                                        @else
                                            Tuntas
                                        @endif
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center">
                                    <svg class="mx-auto h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <circle cx="9" cy="8" r="3.5" />
                                        <path stroke-linecap="round" d="M2.5 20a6.5 6.5 0 0113 0" />
                                    </svg>
                                    <p class="mt-2 text-sm font-semibold text-slate-600">Belum ada siswa di kelas ini</p>
                                    <p class="mt-1 text-xs text-slate-400">Hubungi Admin TU untuk menambahkan siswa pada kelas {{ $selectedClassroom->nama_kelas }}.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($students->count() > 0)
                <div class="mt-6 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs text-slate-500">
                        Bobot penilaian: <strong class="text-slate-700">30% Tugas</strong> + <strong class="text-slate-700">30% UTS</strong> + <strong class="text-slate-700">40% UAS</strong> (KKM {{ $kkm }}).
                    </p>
                    <button type="submit" data-loading-text="Menyimpan Nilai..."
                            class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-white text-xs font-bold px-6 py-3 rounded-xl shadow-md shadow-primary/20 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan &amp; Hitung Nilai Akhir</span>
                    </button>
                </div>
            @endif
        </form>
    @else
        <div class="text-center py-14 bg-slate-50 rounded-2xl border border-dashed border-slate-200 px-4">
            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <rect x="4" y="3" width="16" height="18" rx="2" />
                <path stroke-linecap="round" d="M8 8h8M8 12h8M8 16h5" />
            </svg>
            <p class="text-sm font-bold text-slate-700 mt-3">Pilih Kelas Terlebih Dahulu</p>
            <p class="text-xs text-slate-500 mt-1">Gunakan filter mata pelajaran dan kelas di pojok kanan atas untuk menginput nilai siswa.</p>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = document.getElementById('scoresTable');
        if (!table) return;

        const kkm = parseFloat(table.dataset.kkm || '75');

        function recalculateRow(row) {
            const tugasInput = row.querySelector('[data-role="tugas"]');
            const utsInput = row.querySelector('[data-role="uts"]');
            const uasInput = row.querySelector('[data-role="uas"]');
            const finalEl = row.querySelector('.final-score');
            const badgeEl = row.querySelector('.kkm-badge');

            if (!tugasInput || !utsInput || !uasInput || !finalEl || !badgeEl) return;

            const hasAnyValue =
                tugasInput.value.trim() !== '' ||
                utsInput.value.trim() !== '' ||
                uasInput.value.trim() !== '';

            if (!hasAnyValue) {
                finalEl.textContent = '-';
                finalEl.className = 'final-score font-extrabold text-sm text-primary';
                badgeEl.textContent = 'Belum Diisi';
                badgeEl.className = 'kkm-badge inline-flex items-center rounded-full px-3 py-1 text-xs font-bold border bg-slate-100 text-slate-500 border-slate-200';
                return;
            }

            const tugas = Math.min(100, Math.max(0, parseFloat(tugasInput.value) || 0));
            const uts = Math.min(100, Math.max(0, parseFloat(utsInput.value) || 0));
            const uas = Math.min(100, Math.max(0, parseFloat(uasInput.value) || 0));

            const finalScore = (tugas * 0.30) + (uts * 0.30) + (uas * 0.40);
            finalEl.textContent = finalScore.toFixed(1);

            if (finalScore < kkm) {
                finalEl.className = 'final-score font-extrabold text-sm text-rose-600';
                badgeEl.textContent = 'Di Bawah KKM';
                badgeEl.className = 'kkm-badge inline-flex items-center rounded-full px-3 py-1 text-xs font-bold border bg-rose-50 text-rose-700 border-rose-200';
            } else {
                finalEl.className = 'final-score font-extrabold text-sm text-primary';
                badgeEl.textContent = 'Tuntas';
                badgeEl.className = 'kkm-badge inline-flex items-center rounded-full px-3 py-1 text-xs font-bold border bg-emerald-50 text-emerald-700 border-emerald-200';
            }
        }

        table.querySelectorAll('.score-input').forEach(function (input) {
            input.addEventListener('input', function () {
                const row = input.closest('.score-row');
                if (row) recalculateRow(row);
            });
        });
    });
</script>
@endpush
