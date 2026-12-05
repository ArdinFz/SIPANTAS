@extends('backend.layout.main')

@section('title', 'Tambah Akun Guru')
@section('page-title', 'Tambah Akun Guru')
@section('page-subtitle', 'Buat akun pengajar baru dan tugaskan sebagai wali kelas bila diperlukan.')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-slate-200/80 p-6">
    <div class="mb-6 flex items-center justify-between border-b border-slate-100 pb-4">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Formulir Akun Guru Baru</h2>
            <p class="text-xs text-slate-400 mt-0.5">Lengkapi data akun pengajar SDN 2 Kadipiro</p>
        </div>
        <a href="{{ route('users.index') }}" class="inline-flex items-center gap-1.5 text-xs text-slate-500 hover:text-primary font-semibold transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('users.store') }}" method="POST" data-loading class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Nama Lengkap &amp; Gelar
            </label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border @error('name') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm"
                   placeholder="Contoh: Aisyah Atha, S.Pd.">
            @error('name')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Email Sekolah
            </label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border @error('email') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm"
                   placeholder="contoh: aisyah@sdn2kadipiro.sch.id">
            @error('email')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="classroom_id" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Penugasan Wali Kelas (Opsional)
            </label>
            <select name="classroom_id" id="classroom_id"
                    class="w-full px-4 py-2.5 rounded-xl border @error('classroom_id') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm bg-white">
                <option value="">-- Belum Ditugaskan sebagai Wali Kelas --</option>
                @foreach($classrooms as $kelas)
                    <option value="{{ $kelas->id }}" {{ old('classroom_id') == $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama_kelas }}
                        @if ($kelas->waliKelas)
                            (Saat ini: {{ $kelas->waliKelas->name }})
                        @endif
                    </option>
                @endforeach
            </select>
            @error('classroom_id')
                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                Password Awal
            </label>
            <input type="password" name="password" id="password" required
                   class="w-full px-4 py-2.5 rounded-xl border @error('password') border-rose-300 @else border-slate-200 @enderror focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm"
                   placeholder="Minimal 6 karakter">
            @error('password')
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
                Simpan &amp; Buat Akun
            </button>
        </div>
    </form>
</div>
@endsection
