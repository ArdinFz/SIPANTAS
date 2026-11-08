@extends('backend.layout.main')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="mb-6 flex items-center justify-between border-b border-gray-100 pb-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Buat Akun Guru Baru</h2>
            <p class="text-xs text-gray-400 mt-1">Lengkapi data akun untuk pengajar SDN 2 Kadipiro</p>
        </div>
        <a href="{{ route('users.index') }}" class="text-xs text-gray-500 hover:text-gray-700 font-semibold">← Kembali</a>
    </div>

    <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nama Lengkap & Gelar</label>
            <input type="text" name="name" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm" placeholder="Contoh: Aisyah Atha, S.Pd.">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Email Sekolah</label>
            <input type="email" name="email" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm" placeholder="contoh: aisyah@sdn2kadipiro.sch.id">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Password Awal</label>
            <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm" placeholder="Minimal 6 karakter">
        </div>

        <div class="pt-4 flex items-center justify-end space-x-3">
            <a href="{{ route('users.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="bg-primary hover:bg-blue-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-primary/20 transition">
                Simpan & Buat Akun
            </button>
        </div>
    </form>
</div>
@endsection