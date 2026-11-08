@extends('backend.layout.main')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Master Data Siswa</h2>
            <p class="text-xs text-gray-400 mt-1">Daftar seluruh siswa terdaftar SDN 2 Kadipiro</p>
        </div>
        <div class="flex items-center space-x-3">
            <!-- Filter Per Kelas -->
            <form action="{{ route('students.index') }}" method="GET" class="flex items-center">
                <select name="classroom_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 focus:outline-none focus:border-primary">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($classrooms as $kelas)
                        <option value="{{ $kelas->id }}" {{ request('classroom_id') == $kelas->id ? 'selected' : '' }}>
                            {{ $kelas->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('students.create') }}" class="bg-primary text-white text-xs font-semibold px-4 py-2.5 rounded-xl hover:bg-blue-800 transition shadow-md shadow-primary/20">
                Tambah Siswa Baru +
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                <tr>
                    <th class="px-4 py-3 rounded-l-xl">No</th>
                    <th class="px-4 py-3">NIS</th>
                    <th class="px-4 py-3">Nama Lengkap</th>
                    <th class="px-4 py-3">Jenis Kelamin</th>
                    <th class="px-4 py-3">Kelas</th>
                    <th class="px-4 py-3 text-center rounded-r-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($students as $index => $siswa)
                    <tr>
                        <td class="px-4 py-3 text-gray-400 font-medium">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $siswa->nis }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $siswa->nama_lengkap }}</td>
                        <td class="px-4 py-3">
                            @if($siswa->jenis_kelamin == 'L')
                                <span class="bg-blue-50 text-blue-600 text-xs font-bold px-2.5 py-1 rounded-lg">Laki-laki</span>
                            @else
                                <span class="bg-pink-50 text-pink-600 text-xs font-bold px-2.5 py-1 rounded-lg">Perempuan</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="bg-gray-100 text-gray-700 text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $siswa->classroom ? $siswa->classroom->nama_kelas : 'Belum Ada Kelas' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('students.edit', $siswa->id) }}" class="text-xs text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 font-semibold px-3 py-1.5 rounded-lg border border-blue-200 transition">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('students.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Hapus siswa {{ $siswa->nama_lengkap }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 font-semibold px-3 py-1.5 rounded-lg border border-red-200 transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-400 text-sm">Belum ada data siswa terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection