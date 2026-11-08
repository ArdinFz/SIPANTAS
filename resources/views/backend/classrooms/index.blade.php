@extends('backend.layout.main')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Form Tambah Kelas -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 h-fit">
        <h2 class="text-lg font-bold text-gray-900 mb-1">Tambah Kelas Baru</h2>
        <p class="text-xs text-gray-400 mb-4">Input rombongan belajar SDN 2 Kadipiro</p>

        <form action="{{ route('classrooms.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nama Kelas</label>
                <input type="text" name="nama_kelas" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm" placeholder="Contoh: Kelas 1A, Kelas 4B">
            </div>
            <button type="submit" class="w-full bg-primary hover:bg-blue-800 text-white text-xs font-semibold py-2.5 rounded-xl shadow-md shadow-primary/20 transition">
                + Simpan Kelas
            </button>
        </form>
    </div>

    <!-- Tabel Daftar Kelas -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
        <div class="mb-4">
            <h2 class="text-lg font-bold text-gray-900">Daftar Rombongan Belajar</h2>
            <p class="text-xs text-gray-400 mt-0.5">Master data kelas yang terdaftar di sistem</p>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-2.5 rounded-xl text-xs font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                    <tr>
                        <th class="px-4 py-3 rounded-l-xl">No</th>
                        <th class="px-4 py-3">Nama Kelas</th>
                        <th class="px-4 py-3">Jumlah Siswa</th>
                        <th class="px-4 py-3 text-center rounded-r-xl">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($classrooms as $index => $kelas)
                        <tr>
                            <td class="px-4 py-3 text-gray-400 font-medium">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 font-semibold text-gray-800">{{ $kelas->nama_kelas }}</td>
                            <td class="px-4 py-3">
                                <span class="bg-blue-50 text-primary text-xs font-bold px-3 py-1 rounded-full border border-blue-100">
                                    {{ $kelas->students_count }} Siswa
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <form action="{{ route('classrooms.destroy', $kelas->id) }}" method="POST" onsubmit="return confirm('Hapus kelas {{ $kelas->nama_kelas }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 font-semibold px-3 py-1.5 rounded-lg border border-red-200 transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-400 text-sm">Belum ada data kelas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection