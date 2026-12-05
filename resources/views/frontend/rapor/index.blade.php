@extends('frontend.layout.main')

@section('title', 'Rapor & Rekap Siswa')
@section('page-title', 'Rapor & Rekap Individu Siswa')
@section('page-subtitle', 'Kelola catatan pembelajaran dan lihat rekap kehadiran setiap siswa.')

@section('content')
<div class="space-y-5">
    <form method="GET" class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
        <div class="grid gap-3 md:grid-cols-[1fr_1fr_auto] md:items-end">
            <label class="block">
                <span class="mb-1.5 block text-xs font-bold text-slate-600">Kelas</span>
                <select name="classroom_id" class="w-full rounded-xl border-slate-200 text-sm focus:border-primary focus:ring-primary">
                    <option value="">Semua kelas</option>
                    @foreach($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" @selected((string) $classroomId === (string) $classroom->id)>{{ $classroom->nama_kelas }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="mb-1.5 block text-xs font-bold text-slate-600">Cari NIS atau nama lengkap</span>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Contoh: 2026001 atau Ahmad Rizky" class="w-full rounded-xl border-slate-200 text-sm focus:border-primary focus:ring-primary">
            </label>
            <button class="rounded-xl bg-primary px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-primary-dark">Terapkan Filter</button>
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4">
            <div><h2 class="font-extrabold text-slate-900">Daftar Siswa</h2><p class="mt-1 text-xs text-slate-500">{{ $selectedClassroom?->nama_kelas ?? 'Semua kelas' }}</p></div>
            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold text-primary">{{ $students->total() }} siswa</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">No</th><th class="px-5 py-3">NIS</th><th class="px-5 py-3">Nama Siswa</th><th class="px-5 py-3">Jenis Kelamin</th><th class="px-5 py-3">Kehadiran (%)</th><th class="px-5 py-3">Mapel Dinilai</th><th class="px-5 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($students as $student)
                    @php $total = $student->total_attendance_count; $presence = $total ? round(($student->hadir_count / $total) * 100, 1) : null; @endphp
                    <tr class="hover:bg-slate-50/70"><td class="px-5 py-4 text-slate-500">{{ $students->firstItem() + $loop->index }}</td><td class="px-5 py-4 font-semibold text-slate-700">{{ $student->nis }}</td><td class="px-5 py-4 font-bold text-slate-900">{{ $student->nama_lengkap }}<div class="text-xs font-normal text-slate-400">{{ $student->classroom?->nama_kelas }}</div></td><td class="px-5 py-4 text-slate-600">{{ $student->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td><td class="px-5 py-4 font-bold {{ $presence !== null && $presence < 75 ? 'text-rose-600' : 'text-emerald-600' }}">{{ $presence !== null ? $presence . '%' : '—' }}</td><td class="px-5 py-4 text-slate-600">{{ $student->scores_count }} / {{ $totalSubjects }}</td><td class="px-5 py-4"><div class="flex flex-wrap gap-2"><a href="{{ route('rapor.show', $student->id) }}" class="rounded-lg bg-primary px-3 py-2 text-xs font-bold text-white hover:bg-primary-dark">Kelola &amp; Pratinjau</a><a href="{{ route('rapor.pdf', $student->id) }}" target="_blank" class="rounded-lg border border-primary px-3 py-2 text-xs font-bold text-primary hover:bg-blue-50">Cetak PDF</a></div></td></tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-sm text-slate-500">Belum ada siswa yang sesuai filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages()) <div class="border-t border-slate-100 px-5 py-4">{{ $students->links() }}</div> @endif
    </div>
</div>
@endsection
