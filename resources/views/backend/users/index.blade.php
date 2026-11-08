@extends('backend.layout.main')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <!-- Header Page -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Kelola Akun Guru</h2>
            <p class="text-xs text-gray-400 mt-1">Daftar pengajar SDN 2 Kadipiro yang memiliki akses ke sistem SIMPUL</p>
        </div>
        <a href="{{ route('users.create') }}" class="bg-primary text-white text-xs font-semibold px-4 py-2.5 rounded-xl hover:bg-blue-800 transition shadow-md shadow-primary/20">
            Tambah Akun Guru Baru +
        </a>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
            ✅ {{ session('success') }}
        </div>
    @endif

    <!-- Table List Guru -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50 text-xs uppercase font-semibold text-gray-500">
                <tr>
                    <th class="px-4 py-3 rounded-l-xl">No</th>
                    <th class="px-4 py-3">Nama Pengajar</th>
                    <th class="px-4 py-3">Email Access</th>
                    <th class="px-4 py-3">Hak Akses</th>
                    <th class="px-4 py-3 text-center rounded-r-xl">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($gurus as $index => $guru)
                    <tr>
                        <td class="px-4 py-3 text-gray-400 font-medium">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $guru->name }}</td>
                        <td class="px-4 py-3">{{ $guru->email }}</td>
                        <td class="px-4 py-3">
                            <span class="bg-blue-50 text-primary text-xs font-bold px-3 py-1 rounded-full border border-blue-100">Guru Pengajar</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <!-- Tombol Edit -->
                                <a href="{{ route('users.edit', $guru->id) }}" class="text-xs text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 font-semibold px-3 py-1.5 rounded-lg border border-blue-200 transition">
                                    ✏️ Edit
                                </a>

                                <!-- Tombol Reset Password -->
                                <form action="{{ route('users.reset-password', $guru->id) }}" method="POST" onsubmit="return confirm('Reset password akun ini ke default (password123)?')">
                                    @csrf
                                    <button type="submit" class="text-xs text-amber-600 hover:text-amber-800 bg-amber-50 hover:bg-amber-100 font-semibold px-3 py-1.5 rounded-lg border border-amber-200 transition">
                                        🔑 Reset Pass
                                    </button>
                                </form>

                                <!-- Tombol Hapus Akun -->
                                <form action="{{ route('users.destroy', $guru->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun {{ $guru->name }} secara permanen?')">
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
                        <td colspan="5" class="text-center py-8 text-gray-400 text-sm">Belum ada akun guru yang dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection