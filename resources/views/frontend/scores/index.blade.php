@extends('frontend.layout.main')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Pengolahan Nilai Siswa</h2>
            <p class="text-xs text-gray-400 mt-1">Input & Kalkulasi Nilai Otomatis SDN 2 Kadipiro</p>
        </div>
        
        <!-- Filter Kelas & Mapel -->
        <form action="{{ route('scores.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div>
                <select name="mapel" onchange="this.form.submit()" 
                    class="px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 focus:outline-none focus:border-primary">
                    <option value="Matematika" {{ $mapel == 'Matematika' ? 'selected' : '' }}>Matematika</option>
                    <option value="Bahasa Indonesia" {{ $mapel == 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                    <option value="IPA" {{ $mapel == 'IPA' ? 'selected' : '' }}>IPA</option>
                    <option value="IPS" {{ $mapel == 'IPS' ? 'selected' : '' }}>IPS</option>
                    <option value="PPKn" {{ $mapel == 'PPKn' ? 'selected' : '' }}>PPKn</option>
                </select>
            </div>
            <div>
                <select name="classroom_id" onchange="this.form.submit()" 
                    class="px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 focus:outline-none focus:border-primary">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classrooms as $kelas)
                        <option value="{{ $kelas->id }}" {{ $classroomId == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if($classroomId)
        <div class="mb-4 flex justify-end">
            <a href="{{ route('guru.reports.pdf', ['classroom_id' => $classroomId, 'mapel' => $mapel]) }}" 
                class="bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold px-4 py-2 rounded-xl transition flex items-center space-x-2">
                <span>📄</span>
                <span>Cetak Rekap PDF</span>
            </a>
        </div>

        <form action="{{ route('scores.store') }}" method="POST">
            @csrf
            <input type="hidden" name="mapel" value="{{ $mapel }}">

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">No</th>
                            <th class="px-4 py-3">NIS</th>
                            <th class="px-4 py-3">Nama Siswa</th>
                            <th class="px-4 py-3 text-center">Nilai Tugas (30%)</th>
                            <th class="px-4 py-3 text-center">Nilai UTS (30%)</th>
                            <th class="px-4 py-3 text-center">Nilai UAS (40%)</th>
                            <th class="px-4 py-3 text-center rounded-r-xl">Nilai Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($students as $index => $siswa)
                            @php
                                $sc = $scores[$siswa->id] ?? null;
                            @endphp
                            <tr>
                                <td class="px-4 py-3 text-gray-400 font-medium">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-800">{{ $siswa->nis }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $siswa->nama_lengkap }}</td>
                                <td class="px-4 py-3 text-center">
                                    <input type="number" step="0.1" min="0" max="100" name="scores[{{ $siswa->id }}][tugas]" 
                                        value="{{ $sc ? $sc->nilai_tugas : '' }}"
                                        class="w-20 text-center px-2 py-1.5 rounded-lg border border-gray-200 text-sm focus:border-primary focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <input type="number" step="0.1" min="0" max="100" name="scores[{{ $siswa->id }}][uts]" 
                                        value="{{ $sc ? $sc->nilai_uts : '' }}"
                                        class="w-20 text-center px-2 py-1.5 rounded-lg border border-gray-200 text-sm focus:border-primary focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <input type="number" step="0.1" min="0" max="100" name="scores[{{ $siswa->id }}][uas]" 
                                        value="{{ $sc ? $sc->nilai_uas : '' }}"
                                        class="w-20 text-center px-2 py-1.5 rounded-lg border border-gray-200 text-sm focus:border-primary focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-center font-bold text-primary">
                                    {{ $sc ? number_format($sc->nilai_akhir, 1) : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-8 text-gray-400 text-sm">Belum ada siswa di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->count() > 0)
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-primary hover:bg-blue-800 text-white text-xs font-semibold px-6 py-3 rounded-xl shadow-md shadow-primary/20 transition">
                        💾 Simpan & Hitung Nilai Akhir
                    </button>
                </div>
            @endif
        </form>
    @else
        <div class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
            <span class="text-3xl">💯</span>
            <p class="text-sm font-semibold text-gray-600 mt-2">Pilih Kelas Terlebih Dahulu</p>
            <p class="text-xs text-gray-400 mt-1">Gunakan opsi filter di pojok kanan atas untuk memilih kelas dan mata pelajaran.</p>
        </div>
    @endif
</div>
@endsection