@extends('backend.layout.main')

@section('title', 'Master Data Mata Pelajaran')
@section('page-title', 'Master Data Mata Pelajaran')
@section('page-subtitle', 'Kelola daftar mata pelajaran beserta nilai KKM standar SDN 2 Kadipiro.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6"
     x-data="{
         editOpen: false,
         editId: null,
         editKode: '',
         editNama: '',
         editKkm: 75,
         openEdit(id, kode, nama, kkm) {
             this.editId = id;
             this.editKode = kode || '';
             this.editNama = nama;
             this.editKkm = kkm;
             this.editOpen = true;
         }
     }">

    <!-- Form Tambah Mata Pelajaran -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6 h-fit">
        <h2 class="text-base font-bold text-slate-900">Tambah Mata Pelajaran</h2>
        <p class="text-xs text-slate-400 mt-0.5 mb-5">Mata pelajaran akan muncul pada modul pengolahan nilai guru</p>

        <form action="{{ route('subjects.store') }}" method="POST" data-loading class="space-y-4">
            @csrf
            <div>
                <label for="kode_mapel" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                    Kode Mapel (Opsional)
                </label>
                <input type="text" name="kode_mapel" id="kode_mapel" value="{{ old('kode_mapel') }}" maxlength="20"
                       class="w-full px-4 py-2.5 rounded-xl border @error('kode_mapel') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm uppercase"
                       placeholder="Contoh: MTK, BIN, IPAS">
                @error('kode_mapel')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama_mapel" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                    Nama Mata Pelajaran
                </label>
                <input type="text" name="nama_mapel" id="nama_mapel" value="{{ old('nama_mapel') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border @error('nama_mapel') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm"
                       placeholder="Contoh: Matematika">
                @error('nama_mapel')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="kkm" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                    Nilai KKM
                </label>
                <input type="number" name="kkm" id="kkm" value="{{ old('kkm', 75) }}" min="0" max="100" required
                       class="w-full px-4 py-2.5 rounded-xl border @error('kkm') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
                @error('kkm')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" data-loading-text="Menyimpan..."
                    class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark text-white text-xs font-semibold py-2.5 px-4 rounded-xl shadow-md shadow-primary/20 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Simpan Mapel</span>
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Mapel -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Mata Pelajaran</h2>
                <p class="text-xs text-slate-400 mt-0.5">Menampilkan {{ $subjects->total() }} mata pelajaran terdaftar</p>
            </div>
            <form action="{{ route('subjects.index') }}" method="GET" class="flex items-center gap-2">
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                        </svg>
                    </span>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="pl-9 pr-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 w-48 sm:w-56"
                           placeholder="Cari kode atau mapel...">
                </div>
                @if (request('search'))
                    <a href="{{ route('subjects.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-700 px-2">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase font-semibold text-slate-500">
                    <tr>
                        <th class="px-4 py-3 rounded-l-xl">No</th>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Mata Pelajaran</th>
                        <th class="px-4 py-3 text-center">KKM</th>
                        <th class="px-4 py-3 text-center rounded-r-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($subjects as $index => $subject)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-4 py-3.5 text-slate-400 font-medium">{{ $subjects->firstItem() + $index }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">
                                    {{ $subject->kode_mapel ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-bold text-slate-800">{{ $subject->nama_mapel }}</td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full bg-blue-50 border border-blue-100 px-3 py-1 text-xs font-bold text-primary">
                                    {{ $subject->kkm }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button"
                                            @click="openEdit({{ $subject->id }}, @js($subject->kode_mapel), @js($subject->nama_mapel), {{ $subject->kkm }})"
                                            class="inline-flex items-center gap-1 text-xs text-primary hover:text-primary-dark bg-blue-50 hover:bg-blue-100 font-semibold px-3 py-1.5 rounded-lg border border-blue-200 transition">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 4l4 4L8 20H4v-4L16 4z" />
                                        </svg>
                                        <span>Edit</span>
                                    </button>

                                    <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus mata pelajaran {{ $subject->nama_mapel }}?')">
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
                            <td colspan="5" class="py-10 text-center">
                                <svg class="mx-auto h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 016.5 3H20v16H6.5A2.5 2.5 0 004 21V5.5z" />
                                </svg>
                                <p class="mt-2 text-sm font-semibold text-slate-600">Belum ada mata pelajaran</p>
                                <p class="mt-1 text-xs text-slate-400">Tambahkan mata pelajaran melalui formulir di samping.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($subjects->hasPages())
            <div class="mt-5 border-t border-slate-100 pt-4">
                {{ $subjects->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Edit Mapel -->
    <div x-show="editOpen" x-cloak x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-xs">
        <div @click.away="editOpen = false"
             class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Edit Mata Pelajaran</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Perbarui kode, nama mapel, atau KKM</p>
                </div>
                <button type="button" @click="editOpen = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form :action="'{{ url('/admin/subjects') }}/' + editId" method="POST" data-loading class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Kode Mapel</label>
                    <input type="text" name="kode_mapel" x-model="editKode" maxlength="20"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm uppercase">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama Mata Pelajaran</label>
                    <input type="text" name="nama_mapel" x-model="editNama" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nilai KKM</label>
                    <input type="number" name="kkm" x-model="editKkm" min="0" max="100" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
                </div>

                <div class="pt-3 flex items-center justify-end gap-2.5">
                    <button type="button" @click="editOpen = false"
                            class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit" data-loading-text="Menyimpan..."
                            class="bg-primary hover:bg-primary-dark text-white text-xs font-semibold px-5 py-2 rounded-xl shadow-sm transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
