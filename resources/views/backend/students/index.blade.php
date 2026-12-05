@extends('backend.layout.main')

@section('title', 'Master Data Siswa')
@section('page-title', 'Master Data Siswa')
@section('page-subtitle', 'Kelola daftar seluruh siswa aktif SDN 2 Kadipiro berdasarkan rombongan belajar.')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Siswa Terdaftar</h2>
            <p class="text-xs text-slate-400 mt-0.5">Menampilkan {{ $students->total() }} siswa aktif</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Live Search & Filter Form -->
            <form action="{{ route('students.index') }}" method="GET" id="studentFilterForm" class="flex flex-wrap items-center gap-2.5">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                        </svg>
                    </span>
                    <input type="text" name="search" id="studentSearchInput" value="{{ request('search') }}"
                           class="pl-9 pr-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 w-52 sm:w-64"
                           placeholder="Cari NIS atau nama siswa...">
                </div>

                <select name="classroom_id" onchange="this.form.submit()"
                        class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 bg-white focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($classrooms as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('classroom_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>

                @if (request('search') || request('classroom_id'))
                    <a href="{{ route('students.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700 px-2">
                        Reset
                    </a>
                @endif
            </form>

            <a href="{{ route('students.create') }}"
               class="inline-flex items-center gap-2 bg-primary text-white text-xs font-semibold px-4 py-2.5 rounded-xl hover:bg-primary-dark transition shadow-md shadow-primary/20">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Tambah Siswa</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                <tr>
                    <th class="px-4 py-3 rounded-l-xl">No</th>
                    <th class="px-4 py-3">NIS</th>
                    <th class="px-4 py-3">Nama Lengkap</th>
                    <th class="px-4 py-3">Jenis Kelamin</th>
                    <th class="px-4 py-3">Kelas</th>
                    <th class="px-4 py-3 text-center rounded-r-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($students as $index => $siswa)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-4 py-3.5 text-slate-400 font-medium">{{ $students->firstItem() + $index }}</td>
                        <td class="px-4 py-3.5 font-semibold text-slate-800">{{ $siswa->nis }}</td>
                        <td class="px-4 py-3.5 font-bold text-slate-900">{{ $siswa->nama_lengkap }}</td>
                        <td class="px-4 py-3.5">
                            @if($siswa->jenis_kelamin == 'L')
                                <span class="bg-blue-50 text-blue-700 border border-blue-100 text-xs font-bold px-2.5 py-1 rounded-lg">
                                    Laki-laki
                                </span>
                            @else
                                <span class="bg-pink-50 text-pink-700 border border-pink-100 text-xs font-bold px-2.5 py-1 rounded-lg">
                                    Perempuan
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="bg-slate-100 text-slate-700 text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $siswa->classroom ? $siswa->classroom->nama_kelas : 'Belum Ada Kelas' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('students.edit', $siswa->id) }}"
                                   class="inline-flex items-center gap-1 text-xs text-primary hover:text-primary-dark bg-blue-50 hover:bg-blue-100 font-semibold px-3 py-1.5 rounded-lg border border-blue-200 transition">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 4l4 4L8 20H4v-4L16 4z" />
                                    </svg>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('students.destroy', $siswa->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus siswa {{ $siswa->nama_lengkap }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 text-xs text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 font-semibold px-3 py-1.5 rounded-lg border border-rose-200 transition">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3" />
                                        </svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <svg class="mx-auto h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <circle cx="9" cy="8" r="3.5" />
                                <path stroke-linecap="round" d="M2.5 20a6.5 6.5 0 0113 0" />
                            </svg>
                            <p class="mt-2 text-sm font-semibold text-slate-600">Tidak ada data siswa ditemukan</p>
                            <p class="mt-1 text-xs text-slate-400">Tambahkan data siswa baru atau sesuaikan filter kelas dan pencarian.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($students->hasPages())
        <div class="mt-5 border-t border-slate-100 pt-4">
            {{ $students->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('studentSearchInput');
        const form = document.getElementById('studentFilterForm');
        if (!input || !form) return;

        let debounceTimer;
        input.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                form.submit();
            }, 450);
        });
    });
</script>
@endpush
