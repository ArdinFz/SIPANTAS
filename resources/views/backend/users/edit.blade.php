@extends('backend.layout.main')

@section('title', 'Edit Akun Guru')
@section('page-title', 'Edit Akun Guru')
@section('page-subtitle', 'Perbarui informasi akun dan penugasan wali kelas untuk pengajar.')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
    <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Edit Data Pengajar</h2>
            <p class="text-xs text-slate-400 mt-0.5">{{ $guru->name }}</p>
        </div>
        <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-primary font-semibold transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('users.update', $guru->id) }}" method="POST" data-loading class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Nama Lengkap &amp; Gelar
            </label>
            <input type="text" name="name" id="name" value="{{ old('name', $guru->name) }}" required
                   class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
            @error('name')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Email Sekolah
            </label>
            <input type="email" name="email" id="email" value="{{ old('email', $guru->email) }}" required
                   class="w-full px-4 py-2.5 rounded-xl border @error('email') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
            @error('email')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="classroom_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Wali Kelas
            </label>
            @php
                $selectedClassId = old('classroom_id', $guru->classroom?->id);
            @endphp
            <select name="classroom_id" id="classroom_id"
                    class="w-full px-4 py-2.5 rounded-xl border @error('classroom_id') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm bg-white">
                <option value="">-- Tidak Ditugaskan sebagai Wali Kelas --</option>
                @foreach($classrooms as $kelas)
                    <option value="{{ $kelas->id }}" {{ $selectedClassId == $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama_kelas }}
                        @if ($kelas->waliKelas && $kelas->waliKelas->id !== $guru->id)
                            (Saat ini: {{ $kelas->waliKelas->name }})
                        @endif
                    </option>
                @endforeach
            </select>
            @error('classroom_id')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
            <a href="{{ route('users.index') }}"
               class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                Batal
            </a>
            <button type="submit" data-loading-text="Menyimpan..."
                    class="bg-primary hover:bg-primary-dark text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-primary/20 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
