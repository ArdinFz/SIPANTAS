<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi {{ $selectedClassroom->nama_kelas }} — {{ $namaBulan }} {{ $tahun }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 10px 18px; }
        .kop-surat { text-align: center; border-bottom: 3px double #014BAA; padding-bottom: 10px; margin-bottom: 16px; }
        .kop-surat .instansi { font-size: 12px; font-weight: bold; color: #334155; letter-spacing: 0.5px; text-transform: uppercase; }
        .kop-surat .sekolah { font-size: 17px; font-weight: bold; color: #014BAA; margin: 3px 0; text-transform: uppercase; }
        .kop-surat .sistem { font-size: 10px; color: #475569; margin: 2px 0; }
        .doc-title { text-align: center; margin-bottom: 14px; }
        .doc-title h3 { margin: 0; font-size: 13px; text-transform: uppercase; color: #0f172a; text-decoration: underline; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 11px; }
        .meta-table td { padding: 3px 4px; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        .data-table th, .data-table td { border: 1px solid #cbd5e1; padding: 6px 7px; }
        .data-table th { background-color: #014BAA; color: #ffffff; font-size: 10px; text-transform: uppercase; text-align: center; }
        .data-table tr:nth-child(even) { background-color: #f8fafc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge-warn { color: #b91c1c; font-weight: bold; }
        .badge-ok { color: #047857; font-weight: bold; }
        .summary-box { margin-top: 12px; padding: 8px 10px; background-color: #f1f5f9; border: 1px solid #cbd5e1; font-size: 10.5px; }
        .signatures { width: 100%; border-collapse: collapse; margin-top: 32px; }
        .signatures td { border: none; width: 50%; text-align: center; vertical-align: top; font-size: 11px; }
        .sign-space { height: 58px; }
    </style>
</head>
<body>

    <!-- Kop Surat Resmi -->
    <div class="kop-surat">
        <img src="{{ public_path('images/logo-sipantas.png') }}" style="height: 48px; width: auto;">
        <div class="instansi">Pemerintah Daerah • Dinas Pendidikan Dasar</div>
        <div class="sekolah">SD Negeri 2 Kadipiro</div>
        <div class="sistem">SIPANTAS — Sistem Informasi Pengelolaan Akademik dan Tata Usaha Sekolah</div>
    </div>

    <div class="doc-title">
        <h3>Laporan Rekapitulasi Absensi Bulanan Siswa</h3>
    </div>

    <!-- Info Periode & Kelas -->
    <table class="meta-table">
        <tr>
            <td width="18%"><strong>Kelas</strong></td>
            <td width="32%">: {{ $selectedClassroom->nama_kelas }}</td>
            <td width="18%"><strong>Periode</strong></td>
            <td width="32%">: {{ $namaBulan }} {{ $tahun }}</td>
        </tr>
        <tr>
            <td><strong>Wali Kelas</strong></td>
            <td>: {{ $selectedClassroom->waliKelas?->name ?? Auth::user()->name }}</td>
            <td><strong>Tanggal Cetak</strong></td>
            <td>: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</td>
        </tr>
    </table>

    <!-- Tabel Rekap -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="14%">NIS</th>
                <th width="29%" style="text-align: left;">Nama Siswa</th>
                <th width="8%">Hadir</th>
                <th width="8%">Sakit</th>
                <th width="8%">Izin</th>
                <th width="8%">Alpa</th>
                <th width="10%">Kehadiran</th>
                <th width="10%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekapRows as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $row->student->nis }}</td>
                    <td>{{ $row->student->nama_lengkap }}</td>
                    <td class="text-center">{{ $row->hadir }}</td>
                    <td class="text-center">{{ $row->sakit }}</td>
                    <td class="text-center">{{ $row->izin }}</td>
                    <td class="text-center {{ $row->alpa >= 3 ? 'badge-warn' : '' }}">{{ $row->alpa }}</td>
                    <td class="text-center">
                        {{ $row->persentase !== null ? number_format($row->persentase, 1) . '%' : '-' }}
                    </td>
                    <td class="text-center">
                        @if ($row->is_warning)
                            <span class="badge-warn">Perhatian</span>
                        @elseif ($row->total > 0)
                            <span class="badge-ok">Baik</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Belum ada data siswa pada kelas ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-box">
        <strong>Ringkasan Kelas:</strong>
        Total Siswa: {{ $summaryStats['total_siswa'] }} |
        Rata-rata Kehadiran: {{ $summaryStats['rata_kehadiran'] }}% |
        Hadir: {{ $summaryStats['hadir'] }} |
        Sakit: {{ $summaryStats['sakit'] }} |
        Izin: {{ $summaryStats['izin'] }} |
        Alpa: {{ $summaryStats['alpa'] }} |
        Siswa Perlu Perhatian (Alpa &ge; 3): {{ $summaryStats['peringatan_count'] }}
    </div>

    <!-- Blok Tanda Tangan -->
    <table class="signatures">
        <tr>
            <td>
                Mengetahui,<br>
                <strong>Kepala Sekolah SDN 2 Kadipiro</strong>
                <div class="sign-space"></div>
                <strong>( ........................................ )</strong><br>
                <span>NIP. ........................................</span>
            </td>
            <td>
                Yogyakarta, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}<br>
                <strong>Wali Kelas {{ $selectedClassroom->nama_kelas }}</strong>
                <div class="sign-space"></div>
                <strong>{{ $selectedClassroom->waliKelas?->name ?? Auth::user()->name }}</strong><br>
                <span>Guru Pengajar</span>
            </td>
        </tr>
    </table>

</body>
</html>
