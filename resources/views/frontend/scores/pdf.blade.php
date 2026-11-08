<!DOCTYPE html>
<html>
<head>
    <title>Rekap Nilai {{ $classroom->nama_kelas }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #014BAA; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #014BAA; }
        .header p { margin: 2px 0; font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #014BAA; color: white; font-size: 11px; text-transform: uppercase; }
        .text-center { text-align: center; }
        .footer { margin-top: 30px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>SD NEGERI 2 KADIPIRO</h2>
        <p>Sistem Informasi Manajemen Pusat Unit Layanan Sekolah (SIMPUL)</p>
        <p>REKAPITULASI NILAI AKADEMIK SISWA</p>
    </div>

    <table style="border: none; margin-bottom: 10px;">
        <tr style="border: none;">
            <td style="border: none; padding: 2px;"><strong>Mata Pelajaran:</strong> {{ $mapel }}</td>
            <td style="border: none; padding: 2px; text-align: right;"><strong>Kelas:</strong> {{ $classroom->nama_kelas }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="15%">NIS</th>
                <th width="35%">Nama Siswa</th>
                <th class="text-center">Tugas</th>
                <th class="text-center">UTS</th>
                <th class="text-center">UAS</th>
                <th class="text-center">Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $index => $siswa)
                @php $sc = $scores[$siswa->id] ?? null; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $siswa->nis }}</td>
                    <td>{{ $siswa->nama_lengkap }}</td>
                    <td class="text-center">{{ $sc ? $sc->nilai_tugas : '-' }}</td>
                    <td class="text-center">{{ $sc ? $sc->nilai_uts : '-' }}</td>
                    <td class="text-center">{{ $sc ? $sc->nilai_uas : '-' }}</td>
                    <td class="text-center" style="font-weight: bold; color: #014BAA;">
                        {{ $sc ? number_format($sc->nilai_akhir, 1) : '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Yogyakarta, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
        <br><br><br>
        <p><strong>Wali Kelas / Guru Pengajar</strong></p>
    </div>

</body>
</html>