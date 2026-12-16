<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penilaian Administrasi Kepala Unit - {{ $penilaian->nama_kepala }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 14mm;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            padding: 12px;
            background: #f1f5f9;
        }
        .sheet {
            max-width: 210mm;
            margin: 0 auto;
            background: #fff;
            padding: 16px 22px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        .print-bar {
            max-width: 210mm;
            margin: 0 auto 10px auto;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }
        .btn-print {
            background: #064e3b;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-close {
            background: #e2e8f0;
            color: #1e293b;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }
        .header-logo {
            text-align: center;
            margin-bottom: 6px;
        }
        .header-logo img {
            height: 52px;
            width: auto;
        }
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 12.5px;
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: 0.3px;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 8px;
            font-size: 11px;
        }
        .meta-table td {
            padding: 1.5px 4px;
            vertical-align: top;
        }
        .meta-label {
            width: 115px;
        }
        .meta-colon {
            width: 12px;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
        }
        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 2.5px 5px;
        }
        .main-table th {
            text-align: center;
            font-weight: bold;
            background: #f8fafc;
        }
        .text-center {
            text-align: center;
        }
        .check-mark {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            font-weight: bold;
        }
        .kriteria-box {
            margin-top: 10px;
            font-size: 10.5px;
            line-height: 1.45;
        }
        .kriteria-title {
            font-weight: bold;
            margin-bottom: 2px;
        }
        .rekap-box {
            margin-top: 8px;
            font-size: 10.5px;
            line-height: 1.5;
        }
        .rekap-title {
            font-weight: bold;
        }
        .sign-table {
            width: 100%;
            margin-top: 20px;
            font-size: 10.5px;
            text-align: center;
            page-break-inside: avoid;
        }
        .sign-table td {
            width: 25%;
            vertical-align: top;
            padding: 0 4px;
        }
        .sign-space {
            height: 48px;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .sheet {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
            .print-bar {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="print-bar">
        <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        @if(!empty($pengaturan->logo))
            <div class="header-logo">
                <img src="{{ asset('storage/' . ltrim(str_replace('storage/', '', $pengaturan->logo), '/')) }}" alt="Logo">
            </div>
        @endif

        <div class="title">
            FORMAT PENILAIAN ADMINISTRASI KEPALA SEKOLAH / MADRASAH :
        </div>

        <table class="meta-table">
            <tr>
                <td class="meta-label">Nama Kepala</td>
                <td class="meta-colon">:</td>
                <td><strong>{{ $penilaian->nama_kepala }}</strong></td>
            </tr>
            <tr>
                <td class="meta-label">NPP</td>
                <td class="meta-colon">:</td>
                <td>{{ $penilaian->npp ?: '-' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Unit</td>
                <td class="meta-colon">:</td>
                <td>{{ $penilaian->unit->nama_unit ?? $penilaian->kode_unit }}</td>
            </tr>
            <tr>
                <td class="meta-label">Semester</td>
                <td class="meta-colon">:</td>
                <td>{{ $penilaian->semester }}{{ $penilaian->tahunAjaran ? ' (' . $penilaian->tahunAjaran->tahun_ajaran . ')' : '' }}</td>
            </tr>
            <tr>
                <td class="meta-label">Hari dan tanggal</td>
                <td class="meta-colon">:</td>
                <td>{{ \Carbon\Carbon::parse($penilaian->tanggal_penilaian)->translatedFormat('l, d F Y') }}</td>
            </tr>
        </table>

        <table class="main-table">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 28px;">No</th>
                    <th rowspan="2">Administrasi yang dinilai</th>
                    <th colspan="5">Skor</th>
                </tr>
                <tr>
                    <th style="width: 30px;">1</th>
                    <th style="width: 30px;">2</th>
                    <th style="width: 30px;">3</th>
                    <th style="width: 30px;">4</th>
                    <th style="width: 30px;">5</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penilaian->details as $det)
                    <tr>
                        <td class="text-center">{{ $det->no_item }}.</td>
                        <td>{{ $det->nama_aspek }}</td>
                        @for($s = 1; $s <= 5; $s++)
                            <td class="text-center">
                                @if((int)$det->skor === $s)
                                    <span class="check-mark">&#10003;</span>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endforeach
                <tr>
                    <td></td>
                    <td class="text-center"><strong>Jumlah</strong></td>
                    @for($s = 1; $s <= 5; $s++)
                        <td class="text-center"><strong>{{ $rekapKolom[$s]['jumlah_skor'] }}</strong></td>
                    @endfor
                </tr>
                <tr>
                    <td></td>
                    <td class="text-center"><strong>Jumlah Keseluruhan</strong></td>
                    <td colspan="5" class="text-center"><strong>{{ $penilaian->total_skor }}</strong></td>
                </tr>
            </tbody>
        </table>

        <table style="width: 100%; margin-top: 10px; border-collapse: collapse;">
            <tr>
                <td style="width: 58%; vertical-align: top; padding-right: 12px;">
                    <div class="kriteria-box" style="margin-top: 0;">
                        <div class="kriteria-title">Kriteria penilaian</div>
                        @foreach($kriteria as $nilai => $k)
                            <div>{{ $nilai }} = {{ $k['label'] }} ( {{ $k['desc'] }} ) &mdash; {{ $k['persen'] }}</div>
                        @endforeach
                    </div>
                </td>
                <td style="width: 42%; vertical-align: top;">
                    <div class="kriteria-box" style="margin-top: 0;">
                        <div class="kriteria-title">Keterangan Predikat Nilai</div>
                        <div>90 - 100 : Sangat Baik</div>
                        <div>80 - 89 &nbsp;&nbsp;: Baik</div>
                        <div>70 - 79 &nbsp;&nbsp;: Cukup</div>
                        <div>60 - 69 &nbsp;&nbsp;: Kurang</div>
                        <div>0 - 59 &nbsp;&nbsp;&nbsp;: Sangat Kurang</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="rekap-box">
            <div class="rekap-title">Rekap Nilai</div>
            <div>Jumlah skor maksimal : 32 x 5 = {{ $penilaian->skor_maksimal }}</div>
            <div>
                Nilai akhir = Nilai perolehan / {{ $penilaian->skor_maksimal }} x 100%
                = <strong>{{ $penilaian->total_skor }} / {{ $penilaian->skor_maksimal }} x 100% = {{ number_format($penilaian->nilai_akhir, 2) }}% ({{ \App\Models\PenilaianKepalaUnit::tentukanKategori((float) $penilaian->nilai_akhir) }})</strong>
            </div>
        </div>

        <table class="sign-table">
            <tr>
                <td>
                    <div>&nbsp;</div>
                    <div>Sekretaris Pesantren</div>
                    <div class="sign-space"></div>
                    <div>( {{ $penilaian->sekretaris_pesantren }} )</div>
                </td>
                <td>
                    <div>Super Visor</div>
                    <div>Kabid Pendidikan</div>
                    <div class="sign-space"></div>
                    <div>( {{ $penilaian->kabid_pendidikan }} )</div>
                </td>
                <td>
                    <div>&nbsp;</div>
                    <div>Kabid MSDM</div>
                    <div class="sign-space"></div>
                    <div>( {{ $penilaian->kabid_msdm }} )</div>
                </td>
                <td>
                    <div>Mengetahui,</div>
                    <div>Pimpinan Pesantren</div>
                    <div class="sign-space"></div>
                    <div>( Parid Wajdi, M.Pd )</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
