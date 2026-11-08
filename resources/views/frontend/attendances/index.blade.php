@extends('frontend.layout.main')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">
    <!-- Header Page -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Presensi & Absensi Siswa</h2>
            <p class="text-xs text-gray-400 mt-1">Pencatatan kehadiran harian siswa SDN 2 Kadipiro</p>
        </div>
        
        <!-- Filter Kelas & Tanggal -->
        <form action="{{ route('attendances.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div>
                <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-700 focus:outline-none focus:border-primary">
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
        <form action="{{ route('attendances.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                        <tr>
                            <th class="px-4 py-3 rounded-l-xl">No</th>
                            <th class="px-4 py-3">NIS</th>
                            <th class="px-4 py-3">Nama Siswa</th>
                            <th class="px-4 py-3 text-center rounded-r-xl">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($students as $index => $siswa)
                            @php
                                $statusSebelumnya = $attendances[$siswa->id] ?? 'Hadir';
                            @endphp
                            <tr>
                                <td class="px-4 py-3 text-gray-400 font-medium">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-semibold text-gray-800">{{ $siswa->nis }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $siswa->nama_lengkap }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-center space-x-4">
                                        <!-- Radio Hadir -->
                                        <label class="inline-flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $siswa->id }}]" value="Hadir" 
                                                {{ $statusSebelumnya == 'Hadir' ? 'checked' : '' }} 
                                                class="text-emerald-600 focus:ring-emerald-500">
                                            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200">Hadir</span>
                                        </label>

                                        <!-- Radio Sakit -->
                                        <label class="inline-flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $siswa->id }}]" value="Sakit" 
                                                {{ $statusSebelumnya == 'Sakit' ? 'checked' : '' }} 
                                                class="text-amber-500 focus:ring-amber-400">
                                            <span class="text-xs font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-lg border border-amber-200">Sakit</span>
                                        </label>

                                        <!-- Radio Izin -->
                                        <label class="inline-flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $siswa->id }}]" value="Izin" 
                                                {{ $statusSebelumnya == 'Izin' ? 'checked' : '' }} 
                                                class="text-blue-500 focus:ring-blue-400">
                                            <span class="text-xs font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-lg border border-blue-200">Izin</span>
                                        </label>

                                        <!-- Radio Alpa -->
                                        <label class="inline-flex items-center space-x-1 cursor-pointer">
                                            <input type="radio" name="attendances[{{ $siswa->id }}]" value="Alpa" 
                                                {{ $statusSebelumnya == 'Alpa' ? 'checked' : '' }} 
                                                class="text-rose-600 focus:ring-rose-500">
                                            <span class="text-xs font-semibold text-rose-700 bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-200">Alpa</span>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-8 text-gray-400 text-sm">Belum ada data siswa di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->count() > 0)
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-primary hover:bg-blue-800 text-white text-xs font-semibold px-6 py-3 rounded-xl shadow-md shadow-primary/20 transition">
                        💾 Simpan Presensi Hari Ini
                    </button>
                </div>
            @endif
        </form>
    @else
        <div class="text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
            <span class="text-3xl">📝</span>
            <p class="text-sm font-semibold text-gray-600 mt-2">Pilih Kelas Terlebih Dahulu</p>
            <p class="text-xs text-gray-400 mt-1">Gunakan opsi filter di pojok kanan atas untuk memilih kelas yang ingin di-absen.</p>
        </div>
    @endif
</div>
@endsection