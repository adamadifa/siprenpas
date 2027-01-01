@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $totalsetor = 0;
    $totaltarik = 0;
    foreach ($simpanan as $row) {
        if ($row->jenis_transaksi == 'S') {
            $totalsetor += $row->jumlah;
        } else {
            $totaltarik += $row->jumlah;
        }
    }
    $selisih = $totalsetor - $totaltarik;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi Simpanan</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 12mm 14mm 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 16px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10.5px;
            color: #111827;
            background: #e2e8f0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .no-print {
            max-width: 297mm;
            margin: 0 auto 12px auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 14px;
        }

        .no-print-info {
            font-size: 11.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .no-print-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-print {
            background: {{ $themeColor1 }};
            color: #ffffff;
            border: none;
            border-radius: 5px;
            padding: 6px 14px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-close {
            background: #f8fafc;
            color: #334155;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 6px 12px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .sheet {
            width: 297mm;
            min-height: 210mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 12mm 14mm;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.1);
        }

        /* Kop Surat Formal */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-logo {
            width: 75px;
            text-align: left;
            vertical-align: middle;
        }

        .kop-logo img {
            width: 64px;
            height: auto;
            object-fit: contain;
        }

        .kop-text {
            text-align: center;
            vertical-align: middle;
            line-height: 1.35;
        }

        .kop-org {
            font-size: 16px;
            font-weight: 800;
            color: {{ $themeColor1 }};
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .kop-unit {
            font-size: 13px;
            font-weight: 700;
            color: #111827;
            text-transform: uppercase;
            margin-top: 1px;
        }

        .kop-addr {
            font-size: 10px;
            color: #374151;
            font-style: italic;
            margin-top: 2px;
        }

        .kop-divider {
            border: none;
            border-top: 2.5px solid #111827;
            border-bottom: 1px solid #111827;
            height: 4px;
            margin: 8px 0 14px 0;
        }

        /* Judul & Meta Formal */
        .title-block {
            text-align: center;
            margin-bottom: 12px;
        }

        .report-title {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #111827;
            margin: 0;
        }

        .report-sub {
            font-size: 11px;
            color: #374151;
            margin-top: 3px;
            font-variant-numeric: tabular-nums;
        }

        .meta-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 10px;
            color: #374151;
            margin-bottom: 6px;
            font-variant-numeric: tabular-nums;
        }

        /* Tabel Formal */
        .datatable {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            font-variant-numeric: tabular-nums;
        }

        .datatable thead th {
            background-color: {{ $themeColor1 }};
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-size: 9.5px;
            padding: 6px 7px;
            border: 1px solid #1f2937;
            text-align: center;
            white-space: nowrap;
        }

        .datatable tbody td {
            padding: 4.5px 7px;
            border: 1px solid #4b5563;
            color: #111827;
            vertical-align: middle;
        }

        .datatable tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .datatable tfoot th {
            background-color: #f3f4f6;
            color: #111827;
            font-weight: 700;
            padding: 6px 7px;
            border: 1px solid #1f2937;
            font-size: 10px;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .nowrap { white-space: nowrap; }

        /* Ringkasan Formal Bawah Tabel */
        .rekap-wrap {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }

        .rekap-table {
            border-collapse: collapse;
            font-size: 10px;
            font-variant-numeric: tabular-nums;
            min-width: 260px;
        }

        .rekap-table td {
            padding: 3.5px 8px;
            border: 1px solid #9ca3af;
        }

        .rekap-table tr:last-child td {
            font-weight: 700;
            background: #f3f4f6;
        }

        /* Tanda Tangan Formal */
        .signature-grid {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            padding: 0 24px;
            font-size: 10.5px;
            color: #111827;
        }

        .signature-box {
            width: 220px;
            text-align: center;
        }

        .signature-space {
            height: 52px;
        }

        .signature-line {
            border-top: 1px solid #111827;
            padding-top: 3px;
            font-weight: 700;
        }

        @media print {
            body {
                padding: 0;
                background: #ffffff;
            }
            .no-print {
                display: none !important;
            }
            .sheet {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <div class="no-print-info">
            Preview Cetak &mdash; Laporan Transaksi Simpanan Koperasi
        </div>
        <div class="no-print-actions">
            <button type="button" class="btn-close" onclick="window.close()">Tutup</button>
            <button type="button" class="btn-print" onclick="window.print()">Cetak / Save PDF</button>
        </div>
    </div>

    <section class="sheet">
        {{-- Kop Surat --}}
        <table class="kop-table">
            <tr>
                <td class="kop-logo">
                    <img src="{{ URL::to('/') }}/assets/img/logo/logo.png" alt="Logo">
                </td>
                <td class="kop-text">
                    <div class="kop-org">KOPONTREN TSARWAH</div>
                    <div class="kop-unit">PESANTREN PERSATUAN ISLAM AL AMIN SINDANGKASIH - CIAMIS</div>
                    <div class="kop-addr">Jln. Raya Ancol No. 27 Ancol I Sindangkasih Telp.-Fax. (0265) 325285 Ciamis 46268</div>
                </td>
                <td class="kop-logo"></td>
            </tr>
        </table>
        <hr class="kop-divider">

        {{-- Judul Laporan --}}
        <div class="title-block">
            <h1 class="report-title">
                LAPORAN TRANSAKSI SIMPANAN &mdash;
                {{ $jenis_simpanan != null ? strtoupper($jenis_simpanan->jenis_simpanan) : 'SEMUA JENIS SIMPANAN' }}
            </h1>
            <div class="report-sub">
                Periode: {{ date('d-m-Y', strtotime($dari)) }} s/d {{ date('d-m-Y', strtotime($sampai)) }}
            </div>
        </div>

        <div class="meta-bar">
            <span>Jumlah Data: <strong>{{ number_format($simpanan->count(), 0, ',', '.') }}</strong> transaksi</span>
            <span>Dicetak: {{ date('d-m-Y H:i') }} WIB</span>
        </div>

        {{-- Data Table --}}
        <table class="datatable">
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th style="width: 90px;">No. Bukti</th>
                    <th style="width: 78px;">Tgl Transaksi</th>
                    <th style="width: 82px;">No. Anggota</th>
                    <th>Nama Anggota</th>
                    <th style="width: 110px;">Jenis Simpanan</th>
                    <th style="width: 95px;">Setor (Rp)</th>
                    <th style="width: 95px;">Tarik (Rp)</th>
                    <th>Berita / Keterangan</th>
                    <th style="width: 95px;">Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($simpanan as $d)
                    @php
                        $setor = $d->jenis_transaksi == 'S' ? $d->jumlah : 0;
                        $tarik = $d->jenis_transaksi == 'S' ? 0 : $d->jumlah;
                    @endphp
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center nowrap">{{ $d->no_transaksi }}</td>
                        <td class="text-center nowrap">{{ date('d-m-Y', strtotime($d->tanggal)) }}</td>
                        <td class="text-center nowrap">{{ $d->no_anggota }}</td>
                        <td>{{ $d->nama_lengkap }}</td>
                        <td class="text-center">{{ $d->jenis_simpanan }}</td>
                        <td class="text-right">{{ $setor > 0 ? number_format($setor, 0, ',', '.') : '-' }}</td>
                        <td class="text-right">{{ $tarik > 0 ? number_format($tarik, 0, ',', '.') : '-' }}</td>
                        <td>{{ $d->berita ?: '-' }}</td>
                        <td class="text-center">{{ $d->name ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center" style="padding: 16px; color: #6b7280;">
                            Tidak ada data transaksi simpanan pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-right">TOTAL</th>
                    <th class="text-right">{{ number_format($totalsetor, 0, ',', '.') }}</th>
                    <th class="text-right">{{ number_format($totaltarik, 0, ',', '.') }}</th>
                    <th colspan="2"></th>
                </tr>
            </tfoot>
        </table>

        {{-- Ringkasan Saldo --}}
        <div class="rekap-wrap">
            <table class="rekap-table">
                <tr>
                    <td>Total Setoran</td>
                    <td class="text-right">Rp {{ number_format($totalsetor, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Penarikan</td>
                    <td class="text-right">Rp {{ number_format($totaltarik, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Selisih Bersih (Setor &minus; Tarik)</td>
                    <td class="text-right">Rp {{ number_format($selisih, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>

        {{-- Tanda Tangan --}}
        <div class="signature-grid">
            <div class="signature-box">
                <div>Mengetahui,</div>
                <div style="margin-top: 2px;">Kepala Kopontren</div>
                <div class="signature-space"></div>
                <div class="signature-line">( ........................................ )</div>
            </div>
            <div class="signature-box">
                <div>Sindangkasih, {{ date('d-m-Y') }}</div>
                <div style="margin-top: 2px;">Petugas Koperasi</div>
                <div class="signature-space"></div>
                <div class="signature-line">( ........................................ )</div>
            </div>
        </div>
    </section>
</body>
</html>
