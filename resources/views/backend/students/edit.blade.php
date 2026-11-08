@extends('backend.layout.main')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
    <div class="mb-6 flex items-center justify-between border-b border-gray-100 pb-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Edit Data Siswa</h2>
            <p class="text-xs text-gray-400 mt-1">Perbarui informasi identitas siswa</p>
        </div>
        <a href="{{ route('students.index') }}" class="text-xs text-gray-500 hover:text-gray-700 font-semibold">← Kembali</a>
    </div>

    <form action="{{ route('students.update', $student->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">NIS</label>
            <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Nama Lengkap Siswa</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $student->nama_lengkap) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Jenis Kelamin</label>
            <select name="jenis_kelamin" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
                <option value="L" {{ $student->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ $student->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">Pilih Kelas</label>
            <select name="classroom_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary text-sm">
                @foreach($classrooms as $kelas)
                    <option value="{{ $kelas->id }}" {{ $student->classroom_id == $kelas->id ? 'selected' : '' }}>
                        {{ $kelas->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="pt-4 flex items-center justify-end space-x-3">
            <a href="{{ route('students.index') }}" class="px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">Batal</a>
            <button type="submit" class="bg-primary hover:bg-blue-800 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow-md shadow-primary/20 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection