@extends('backend.layout.main')

@section('title', 'Kelola Akun Guru')
@section('page-title', 'Kelola Akun Guru')
@section('page-subtitle', 'Daftar pengajar SDN 2 Kadipiro yang memiliki akses ke portal akademik SIPANTAS.')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Akun Pengajar</h2>
            <p class="text-xs text-slate-400 mt-0.5">Total {{ $gurus->total() }} akun guru terdaftar</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('users.index') }}" method="GET" class="flex items-center gap-2">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="pl-9 pr-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 w-52 sm:w-64"
                           placeholder="Cari nama atau email guru...">
                </div>
                <button type="submit" class="rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 transition">
                    Cari
                </button>
                @if (request('search'))
                    <a href="{{ route('users.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700 px-2">Reset</a>
                @endif
            </form>

            <a href="{{ route('users.create') }}"
               class="inline-flex items-center gap-2 bg-primary text-white text-xs font-semibold px-4 py-2.5 rounded-xl hover:bg-primary-dark transition shadow-md shadow-primary/20">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Tambah Akun Guru</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                <tr>
                    <th class="px-4 py-3 rounded-l-xl">No</th>
                    <th class="px-4 py-3">Nama Pengajar</th>
                    <th class="px-4 py-3">Email Sekolah</th>
                    <th class="px-4 py-3">Wali Kelas</th>
                    <th class="px-4 py-3">Hak Akses</th>
                    <th class="px-4 py-3 text-center rounded-r-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($gurus as $index => $guru)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-4 py-3.5 text-slate-400 font-medium">{{ $gurus->firstItem() + $index }}</td>
                        <td class="px-4 py-3.5 font-bold text-slate-800">{{ $guru->name }}</td>
                        <td class="px-4 py-3.5 text-slate-600">{{ $guru->email }}</td>
                        <td class="px-4 py-3.5">
                            @if ($guru->classroom)
                                <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-3 py-1 text-xs font-bold text-emerald-700">
                                    {{ $guru->classroom->nama_kelas }}
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-500">
                                    Belum Ditugaskan
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="bg-blue-50 text-primary text-xs font-bold px-3 py-1 rounded-full border border-blue-100">
                                Guru Pengajar
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('users.edit', $guru->id) }}"
                                   class="inline-flex items-center gap-1 text-xs text-primary hover:text-primary-dark bg-blue-50 hover:bg-blue-100 font-semibold px-3 py-1.5 rounded-lg border border-blue-200 transition">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 4l4 4L8 20H4v-4L16 4z" />
                                    </svg>
                                    <span>Edit</span>
                                </a>

                                <form action="{{ route('users.reset-password', $guru->id) }}" method="POST"
                                      onsubmit="return confirm('Reset password akun {{ $guru->name }} ke default (password123)?')">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 text-xs text-amber-700 hover:text-amber-900 bg-amber-50 hover:bg-amber-100 font-semibold px-3 py-1.5 rounded-lg border border-amber-200 transition">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <circle cx="8" cy="15" r="4" />
                                            <path stroke-linecap="round" d="M11 12l8-8M16 7l3 3" />
                                        </svg>
                                        <span>Reset Pass</span>
                                    </button>
                                </form>

                                <form action="{{ route('users.destroy', $guru->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus akun {{ $guru->name }} secara permanen?')">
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
                        <td colspan="6" class="py-10 text-center">
                            <svg class="mx-auto h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <circle cx="12" cy="8" r="4" />
                                <path stroke-linecap="round" d="M4 20a8 8 0 0116 0" />
                            </svg>
                            <p class="mt-2 text-sm font-semibold text-slate-600">Tidak ada akun guru ditemukan</p>
                            <p class="mt-1 text-xs text-slate-400">Tambahkan akun guru baru atau ubah kata kunci pencarian.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($gurus->hasPages())
        <div class="mt-5 border-t border-slate-100 pt-4">
            {{ $gurus->links() }}
        </div>
    @endif
</div>
@endsection
