<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai {{ $classroom->nama_kelas }} — {{ $mapel }}</title>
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
        .summary-row td { background-color: #e2e8f0; font-weight: bold; font-size: 10.5px; color: #0f172a; }
        .text-center { text-align: center; }
        .text-tuntas { color: #047857; font-weight: bold; }
        .text-bimbingan { color: #b91c1c; font-weight: bold; }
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
        <h3>Daftar Rekapitulasi Nilai Akademik Siswa</h3>
    </div>

    <!-- Metadata -->
    <table class="meta-table">
        <tr>
            <td width="18%"><strong>Mata Pelajaran</strong></td>
            <td width="34%">: {{ $mapel }}</td>
            <td width="18%"><strong>Kelas</strong></td>
            <td width="30%">: {{ $classroom->nama_kelas }}</td>
        </tr>
        <tr>
            <td><strong>Standar KKM</strong></td>
            <td>: {{ $kkm }} (Bobot: Tugas 30%, UTS 30%, UAS 40%)</td>
            <td><strong>Wali Kelas</strong></td>
            <td>: {{ $classroom->waliKelas?->name ?? Auth::user()->name }}</td>
        </tr>
    </table>

    <!-- Tabel Nilai -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="13%">NIS</th>
                <th width="27%" style="text-align: left;">Nama Siswa</th>
                <th width="9%">Tugas</th>
                <th width="9%">UTS</th>
                <th width="9%">UAS</th>
                <th width="11%">Nilai Akhir</th>
                <th width="17%">Status KKM</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $index => $siswa)
                @php
                    $sc = $scores[$siswa->id] ?? null;
                    $final = $sc ? (float) $sc->nilai_akhir : null;
                    $isTuntas = $final !== null && $final >= $kkm;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $siswa->nis }}</td>
                    <td>{{ $siswa->nama_lengkap }}</td>
                    <td class="text-center">{{ $sc ? number_format($sc->nilai_tugas, 1) : '-' }}</td>
                    <td class="text-center">{{ $sc ? number_format($sc->nilai_uts, 1) : '-' }}</td>
                    <td class="text-center">{{ $sc ? number_format($sc->nilai_uas, 1) : '-' }}</td>
                    <td class="text-center" style="font-weight: bold; color: {{ $final !== null && !$isTuntas ? '#b91c1c' : '#014BAA' }};">
                        {{ $final !== null ? number_format($final, 1) : '-' }}
                    </td>
                    <td class="text-center">
                        @if ($final === null)
                            -
                        @elseif ($isTuntas)
                            <span class="text-tuntas">Tuntas</span>
                        @else
                            <span class="text-bimbingan">Perlu Bimbingan</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data siswa pada kelas ini.</td>
                </tr>
            @endforelse

            <!-- Summary Row -->
            <tr class="summary-row">
                <td colspan="3" class="text-center">RINGKASAN KELAS</td>
                <td colspan="5" class="text-center">
                    Rata-rata: {{ $summary['average'] !== null ? number_format($summary['average'], 1) : '-' }}
                    &nbsp;|&nbsp;
                    Tertinggi: {{ $summary['highest'] !== null ? number_format($summary['highest'], 1) : '-' }}
                    &nbsp;|&nbsp;
                    Terendah: {{ $summary['lowest'] !== null ? number_format($summary['lowest'], 1) : '-' }}
                    &nbsp;|&nbsp;
                    Tuntas: {{ $summary['tuntas_count'] }}/{{ $summary['scored_count'] }} Siswa
                </td>
            </tr>
        </tbody>
    </table>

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
                <strong>Wali Kelas / Guru Pengajar</strong>
                <div class="sign-space"></div>
                <strong>{{ $classroom->waliKelas?->name ?? Auth::user()->name }}</strong><br>
                <span>SD Negeri 2 Kadipiro</span>
            </td>
        </tr>
    </table>

</body>
</html>
