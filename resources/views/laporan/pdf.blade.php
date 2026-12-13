<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Rekap Presensi - {{ $kelasNama }}</title>
    <style>
        @page {
            margin: 1.5cm 1.5cm 1.5cm 1.5cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #1e293b;
            line-height: 1.4;
        }

        /* NSS Baris Kanan Atas */
        .nss-outer {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        .nss-outer td.nss-outer-cell {
            border: none;
            padding: 0;
            text-align: right;
        }
        .nss-table {
            border-collapse: collapse;
            margin-left: auto;
            border: none;
        }
        .nss-label {
            font-size: 8.5px;
            font-weight: bold;
            padding-right: 5px;
            vertical-align: middle;
            color: #000000;
            border: none !important;
            font-family: Arial, Helvetica, sans-serif;
        }
        .nss-box {
            border: 1px solid #000000 !important;
            width: 14px;
            height: 14px;
            min-width: 14px;
            text-align: center;
            vertical-align: middle;
            font-size: 8.5px;
            font-weight: bold;
            color: #000000;
            padding: 1px 2px;
            font-family: Arial, Helvetica, sans-serif;
        }

        /* Kop Surat */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-bottom: 2px;
        }
        .kop-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }
        .kop-logo-td {
            width: 80px;
            text-align: left;
            vertical-align: middle;
        }
        .kop-spacer-td {
            width: 80px;
        }
        .kop-logo-img {
            width: 78px;
            height: auto;
        }
        .kop-text-td {
            text-align: center;
            color: #000000;
        }
        .kop-lembaga {
            font-size: 13.5px;
            font-weight: bold;
            letter-spacing: 0.5px;
            color: #000000;
            margin: 0;
            line-height: 1.15;
            text-transform: uppercase;
        }
        .kop-sekolah {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #000000;
            margin: 2px 0;
            line-height: 1.15;
            text-transform: uppercase;
        }
        .kop-kabupaten {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.5px;
            color: #000000;
            margin: 0 0 3px 0;
            line-height: 1.15;
            text-transform: uppercase;
        }
        .kop-detail {
            font-size: 7.2px;
            line-height: 1.3;
            color: #000000;
            margin: 1px 0;
        }
        .kop-alamat {
            font-size: 7.2px;
            line-height: 1.3;
            color: #000000;
            margin-top: 1px;
        }

        /* Garis Kop Ganda Resmi */
        .kop-divider {
            border-top: 2.5px solid #000000;
            border-bottom: 1px solid #000000;
            height: 2px;
            margin-top: 5px;
            margin-bottom: 14px;
        }

        /* Judul Dokumen */
        .doc-title {
            text-align: center;
            margin-bottom: 12px;
        }
        .doc-title h2 {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #0f172a;
            margin: 0;
        }
        .doc-title p {
            font-size: 9.5px;
            color: #475569;
            margin: 3px 0 0 0;
        }

        /* Meta Info */
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-bottom: 10px;
            font-size: 9.5px;
        }
        .meta-table td {
            border: none;
            padding: 2px 0;
        }

        /* Ringkasan Cards */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .summary-table td {
            border: 1px solid #000000;
            padding: 6px 8px;
            text-align: center;
            background-color: #ffffff;
        }
        .summary-label {
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            color: #000000;
            letter-spacing: 0.5px;
        }
        .summary-value {
            font-size: 13px;
            font-weight: 800;
            color: #000000;
            margin-top: 2px;
        }

        /* Tabel Data Presensi */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
            font-size: 9px;
            background-color: #ffffff;
        }
        .data-table th, .data-table td {
            border: 1px solid #000000;
            padding: 5px 6px;
            color: #000000;
        }
        .data-table th {
            background-color: #ffffff;
            color: #000000;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-size: 8.5px;
            text-align: center;
            border: 1px solid #000000;
        }
        .data-table tbody tr {
            background-color: #ffffff;
        }
        .data-table tbody tr:nth-child(even) {
            background-color: #ffffff;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .class-header-box {
            margin-top: 14px;
            margin-bottom: 5px;
            padding: 5px 8px;
            background-color: #ffffff;
            border: 1px solid #000000;
            border-left: 4px solid #000000;
            font-size: 9.5px;
            page-break-after: avoid;
            color: #000000;
        }

        /* Tanda Tangan */
        .signature-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-top: 25px;
            page-break-inside: avoid;
            font-size: 10px;
        }
        .signature-table td {
            border: none;
            padding: 0;
            vertical-align: top;
            text-align: center;
        }
        .sig-name {
            font-weight: bold;
            text-decoration: underline;
            color: #0f172a;
            font-size: 10.5px;
        }
        .sig-nip {
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('images/logo smk.png');
        $logoData = file_exists($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : '';
    @endphp

    {{-- BARIS NSS (POJOK KANAN ATAS) --}}
    <table class="nss-outer">
        <tr>
            <td class="nss-outer-cell">
                <table align="right" class="nss-table">
                    <tr>
                        <td class="nss-label">NSS :</td>
                        @foreach(['4','0','2','0','3','2','9','0','1','0','4','5'] as $digit)
                            <td class="nss-box">{{ $digit }}</td>
                        @endforeach
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- KOP SURAT SEKOLAH --}}
    <table class="kop-table">
        <tr>
            <td class="kop-logo-td">
                @if(!empty($logoData))
                    <img src="{{ $logoData }}" class="kop-logo-img" alt="Logo SMK">
                @endif
            </td>
            <td class="kop-text-td">
                <div class="kop-lembaga">LEMBAGA PENDIDIKAN AL AMANAH</div>
                <div class="kop-sekolah">SMK ISLAM AL AMANAH SALEM</div>
                <div class="kop-kabupaten">KABUPATEN BREBES JAWA TENGAH</div>
                <div class="kop-detail">
                    <strong>NPSN : 20350723</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kompetensi Keahlian : 1. Teknik dan Bisnis Sepeda Motor (Terakreditasi B),&nbsp; 2. Rekayasa Perangkat Lunak (Terakreditasi B)
                </div>
                <div class="kop-detail">
                    Konsentrasi Keahlian : 1. Teknik Sepeda Motor dan Teknik Ototronik,&nbsp; 2. Rekayasa Perangkat Lunak dan Pengembangan Gim
                </div>
                <div class="kop-detail">
                    YAYASAN ISLAM MINNA L MASYRIQ &ndash; Akte Notaris : No 1 Tanggal 4 September 1992
                </div>
                <div class="kop-detail">
                    Diperbaharui : Akte Notaris No. 72 Tanggal 20 Agustus 2015 &ndash; SK. Menkumham No. AHU-0011614.AH.01.04 Tahun 2015
                </div>
                <div class="kop-alamat">
                    Jl. Kauman Barat Desa Bentar Kec. Salem Kab. Brebes KP. 52275, &nbsp;E-mail : smkalamanah.salembrebes@gmail.com
                </div>
            </td>
            <td class="kop-spacer-td"></td>
        </tr>
    </table>

    {{-- Garis Pembatas Kop Surat Ganda --}}
    <div class="kop-divider"></div>

    {{-- Judul Laporan --}}
    <div class="doc-title">
        <h2>LAPORAN REKAPITULASI KEHADIRAN SISWA</h2>
        <p>
            Periode: <strong>{{ \Carbon\Carbon::parse($dariTanggal)->locale('id')->translatedFormat('d F Y') }}</strong>
            s/d
            <strong>{{ \Carbon\Carbon::parse($sampaiTanggal)->locale('id')->translatedFormat('d F Y') }}</strong>
        </p>
    </div>

    {{-- Metadata Laporan --}}
    <table class="meta-table">
        <tr>
            <td style="width: 60%;">
                <strong>Kelas:</strong> {{ $kelasNama }}
                @if(!empty($tahunAkademik) && $tahunAkademik !== 'semua')
                    &nbsp;&bull;&nbsp; <strong>Tahun Ajaran:</strong> {{ $tahunAkademik }}
                @endif
                @if(!empty($semesterLabel))
                    &nbsp;&bull;&nbsp; <strong>{{ $semesterLabel }}</strong>
                @endif
                @if(!empty($search))
                    &nbsp;&bull;&nbsp; <em>Filter Pencarian: "{{ $search }}"</em>
                @endif
            </td>
            <td style="width: 40%; text-align: right; color: #64748b;">
                Dicetak: {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB
            </td>
        </tr>
    </table>

    {{-- Ringkasan Statistik --}}
    <table class="summary-table">
        <tr>
            <td style="width: 20%;">
                <div class="summary-label">Total Siswa</div>
                <div class="summary-value">{{ $ringkasan['total_siswa'] }}</div>
            </td>
            <td style="width: 16%;">
                <div class="summary-label">Total Hadir</div>
                <div class="summary-value">{{ $ringkasan['total_hadir'] }}</div>
            </td>
            <td style="width: 16%;">
                <div class="summary-label">Total Izin</div>
                <div class="summary-value">{{ $ringkasan['total_izin'] }}</div>
            </td>
            <td style="width: 16%;">
                <div class="summary-label">Total Sakit</div>
                <div class="summary-value">{{ $ringkasan['total_sakit'] }}</div>
            </td>
            <td style="width: 16%;">
                <div class="summary-label">Total Alpa</div>
                <div class="summary-value">{{ $ringkasan['total_alpa'] }}</div>
            </td>
            <td style="width: 16%;">
                <div class="summary-label">Rata-rata</div>
                <div class="summary-value">
                    @php
                        $grandTotal = $ringkasan['total_hadir'] + $ringkasan['total_izin'] + $ringkasan['total_sakit'] + $ringkasan['total_alpa'];
                        $avg = $grandTotal > 0 ? round(($ringkasan['total_hadir'] / $grandTotal) * 100, 1) : 0;
                    @endphp
                    {{ $avg }}%
                </div>
            </td>
        </tr>
    </table>

    {{-- Tabel Rekap Detail --}}
    @if($isSemuaKelas)
        @php
            $rekapPerKelas = $rekap->groupBy('kelas');
        @endphp

        @forelse($rekapPerKelas as $namaK => $siswas)
            @php
                $clsHadir = $siswas->sum('hadir');
                $clsIzin  = $siswas->sum('izin');
                $clsSakit = $siswas->sum('sakit');
                $clsAlpa  = $siswas->sum('alpa');
                $clsTot   = $clsHadir + $clsIzin + $clsSakit + $clsAlpa;
                $clsAvg   = $clsTot > 0 ? round(($clsHadir / $clsTot) * 100, 1) : 0;
            @endphp
            <div class="class-header-box">
                <strong style="text-transform: uppercase;">KELAS: {{ $namaK }}</strong>
                &nbsp;&bull;&nbsp; <span>{{ $siswas->count() }} Siswa</span>
                &nbsp;&bull;&nbsp; <span>Rata-rata: <strong>{{ $clsAvg }}%</strong></span>
                &nbsp;&bull;&nbsp; <span>H: {{ $clsHadir }}</span>
                &nbsp;&bull;&nbsp; <span>I: {{ $clsIzin }}</span>
                &nbsp;&bull;&nbsp; <span>S: {{ $clsSakit }}</span>
                &nbsp;&bull;&nbsp; <span>A: {{ $clsAlpa }}</span>
            </div>

            <table class="data-table" style="margin-bottom: 10px;">
                <thead>
                    <tr>
                        <th style="width: 28px;">No</th>
                        <th style="width: 80px;">NIS</th>
                        <th style="text-align: left;">Nama Siswa</th>
                        <th style="width: 48px;">Hadir</th>
                        <th style="width: 44px;">Izin</th>
                        <th style="width: 44px;">Sakit</th>
                        <th style="width: 44px;">Alpa</th>
                        <th style="width: 50px;">Total</th>
                        <th style="width: 65px;" class="text-right">% Hadir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($siswas as $i => $r)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-center">{{ $r['id_siswa'] ?? '-' }}</td>
                            <td class="font-bold">{{ $r['nama'] }}</td>
                            <td class="text-center font-bold">{{ $r['hadir'] }}</td>
                            <td class="text-center">{{ $r['izin'] }}</td>
                            <td class="text-center">{{ $r['sakit'] }}</td>
                            <td class="text-center font-bold">{{ $r['alpa'] }}</td>
                            <td class="text-center font-bold">{{ $r['total'] }}</td>
                            <td class="text-right font-bold">{{ number_format($r['persentase'], 1) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @empty
            <table class="data-table">
                <tbody>
                    <tr>
                        <td class="text-center" style="padding: 20px; color: #64748b;">
                            Tidak ada data presensi yang ditemukan untuk kriteria filter ini.
                        </td>
                    </tr>
                </tbody>
            </table>
        @endforelse
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 28px;">No</th>
                    <th style="width: 80px;">NIS</th>
                    <th style="text-align: left;">Nama Siswa</th>
                    <th style="width: 48px;">Hadir</th>
                    <th style="width: 44px;">Izin</th>
                    <th style="width: 44px;">Sakit</th>
                    <th style="width: 44px;">Alpa</th>
                    <th style="width: 50px;">Total</th>
                    <th style="width: 65px;" class="text-right">% Hadir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekap as $i => $r)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td class="text-center">{{ $r['id_siswa'] ?? '-' }}</td>
                        <td class="font-bold">{{ $r['nama'] }}</td>
                        <td class="text-center font-bold">{{ $r['hadir'] }}</td>
                        <td class="text-center">{{ $r['izin'] }}</td>
                        <td class="text-center">{{ $r['sakit'] }}</td>
                        <td class="text-center font-bold">{{ $r['alpa'] }}</td>
                        <td class="text-center font-bold">{{ $r['total'] }}</td>
                        <td class="text-right font-bold">{{ number_format($r['persentase'], 1) }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center" style="padding: 20px; color: #64748b;">
                            Tidak ada data presensi yang ditemukan untuk kriteria filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    {{-- Tempat Tanda Tangan Resmi (Hanya Kepala Sekolah) --}}
    <table class="signature-table">
        <tr>
            <td style="width: 58%;"></td>
            <td style="width: 42%;">
                Salem, {{ now()->locale('id')->translatedFormat('d F Y') }}<br>
                Mengetahui,<br>
                <strong>Kepala Sekolah SMK Islam Al-Amanah</strong>
                <br><br><br><br>
                <div class="sig-name">{{ $namaKepsek }}</div>
                <div class="sig-nip">NIP/NUPTK: -</div>
            </td>
        </tr>
    </table>

</body>
</html>