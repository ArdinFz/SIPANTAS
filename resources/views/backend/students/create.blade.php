@extends('backend.layout.main')

@section('title', 'Tambah Siswa Baru')
@section('page-title', 'Tambah Siswa Baru')
@section('page-subtitle', 'Input data identitas dan penempatan rombongan belajar siswa SDN 2 Kadipiro.')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
    <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Formulir Data Siswa</h2>
            <p class="text-xs text-slate-400 mt-0.5">Pastikan NIS bersifat unik untuk setiap siswa</p>
        </div>
        <a href="{{ route('students.index') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-primary font-semibold transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('students.store') }}" method="POST" data-loading class="space-y-4">
        @csrf
        <div>
            <label for="nis" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                NIS (Nomor Induk Siswa)
            </label>
            <input type="text" name="nis" id="nis" value="{{ old('nis') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border @error('nis') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm"
                   placeholder="Contoh: 2026003">
            @error('nis')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nama_lengkap" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Nama Lengkap Siswa
            </label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border @error('nama_lengkap') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm"
                   placeholder="Masukkan nama lengkap siswa">
            @error('nama_lengkap')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="jenis_kelamin" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Jenis Kelamin
            </label>
            <select name="jenis_kelamin" id="jenis_kelamin" required
                    class="w-full px-4 py-2.5 rounded-xl border @error('jenis_kelamin') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm bg-white">
                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="classroom_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Pilih Kelas
            </label>
            <select name="classroom_id" id="classroom_id" required
                    class="w-full px-4 py-2.5 rounded-xl border @error('classroom_id') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm bg-white">
                <option value="">-- Pilih Rombongan Belajar --</option>
                @foreach($classrooms as $kelas)
                    <option value="{{ $kelas->id }}" {{ old('classroom_id') == $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama_kelas }}
                    </option>
                @endforeach
            </select>
            @error('classroom_id')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
            <a href="{{ route('students.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit" data-loading-text="Menyimpan..."
                    class="bg-primary hover:bg-primary-dark text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-primary/20 transition">
                Simpan Data Siswa
            </button>
        </div>
    </form>
</div>
@endsection
