@extends('backend.layout.main')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="mb-6 flex items-center justify-between border-b border-gray-100 pb-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Edit Akun Guru</h2>
            <p class="text-xs text-gray-400 mt-1">Perbarui informasi data akun pengajar</p>
        </div>
        <a href="{{ route('users.index') }}" class="text-xs text-gray-500 hover:text-gray-700 font-semibold">← Kembali</a>
    </div>

    <form action="{{ route('users.update', $guru->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nama Lengkap & Gelar</label>
            <input type="text" name="name" value="{{ old('name', $guru->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Email Sekolah</label>
            <input type="email" name="email" value="{{ old('email', $guru->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
        </div>

        <div class="pt-4 flex items-center justify-end space-x-3">
            <a href="{{ route('users.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="bg-primary hover:bg-blue-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-primary/20 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection