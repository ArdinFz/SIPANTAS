<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Menampilkan daftar mata pelajaran.
     */
    public function index(Request $request)
    {
        $query = Subject::orderBy('nama_mapel');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_mapel', 'like', "%{$search}%")
                  ->orWhere('kode_mapel', 'like', "%{$search}%");
            });
        }

        $subjects = $query->paginate(15)->withQueryString();

        return view('backend.subjects.index', compact('subjects'));
    }

    /**
     * Simpan mata pelajaran baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => 'nullable|string|max:20|unique:subjects,kode_mapel',
            'nama_mapel' => 'required|string|max:100|unique:subjects,nama_mapel',
            'kkm'        => 'required|integer|min:0|max:100',
        ], [
            'kode_mapel.unique'   => 'Kode mata pelajaran sudah terdaftar.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'nama_mapel.unique'   => 'Mata pelajaran ini sudah ada.',
            'kkm.required'        => 'Nilai KKM wajib diisi.',
            'kkm.integer'         => 'Nilai KKM harus berupa angka bulat.',
            'kkm.min'             => 'Nilai KKM minimal 0.',
            'kkm.max'             => 'Nilai KKM maksimal 100.',
        ]);

        Subject::create([
            'kode_mapel' => $validated['kode_mapel'] ? strtoupper(trim($validated['kode_mapel'])) : null,
            'nama_mapel' => trim($validated['nama_mapel']),
            'kkm'        => $validated['kkm'],
        ]);

        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran baru berhasil ditambahkan!');
    }

    /**
     * Update data mata pelajaran.
     */
    public function update(Request $request, $id)
    {
        $subject = Subject::findOrFail($id);

        $validated = $request->validate([
            'kode_mapel' => 'nullable|string|max:20|unique:subjects,kode_mapel,' . $id,
            'nama_mapel' => 'required|string|max:100|unique:subjects,nama_mapel,' . $id,
            'kkm'        => 'required|integer|min:0|max:100',
        ], [
            'kode_mapel.unique'   => 'Kode mata pelajaran sudah digunakan mapel lain.',
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'nama_mapel.unique'   => 'Nama mata pelajaran sudah digunakan.',
            'kkm.required'        => 'Nilai KKM wajib diisi.',
        ]);

        $subject->update([
            'kode_mapel' => $validated['kode_mapel'] ? strtoupper(trim($validated['kode_mapel'])) : null,
            'nama_mapel' => trim($validated['nama_mapel']),
            'kkm'        => $validated['kkm'],
        ]);

        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    /**
     * Hapus mata pelajaran.
     */
    public function destroy($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}
