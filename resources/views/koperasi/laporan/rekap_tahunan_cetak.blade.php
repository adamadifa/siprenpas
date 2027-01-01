@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
    $bulanShort = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];

    $grandSaldoAwal = 0;
    $grandMonthly = [];
    for ($m = 1; $m <= 12; $m++) {
        $grandMonthly[$m] = ['debet' => 0, 'kredit' => 0];
    }
    $grandTx = 0;
    $grandDebet = 0;
    $grandKredit = 0;
    $grandSaldoAkhir = 0;

    foreach ($rows as $r) {
        $grandSaldoAwal += $r['saldo_awal'];
        $grandTx += $r['jumlah_transaksi'];
        $grandDebet += $r['total_debet'];
        $grandKredit += $r['total_kredit'];
        $grandSaldoAkhir += $r['saldo_akhir'];
        for ($m = 1; $m <= 12; $m++) {
            $grandMonthly[$m]['debet'] += $r['bulan'][$m]['debet'] ?? 0;
            $grandMonthly[$m]['kredit'] += $r['bulan'][$m]['kredit'] ?? 0;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul }} Tahun {{ $tahun }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm 8mm 10mm 8mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 12px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #111827;
            background: #e2e8f0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .no-print {
            max-width: 100%;
            margin: 0 auto 10px auto;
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
            width: 100%;
            min-width: 280mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 10mm;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.1);
            overflow-x: auto;
        }

        /* Kop Surat Formal */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-logo {
            width: 68px;
            text-align: left;
            vertical-align: middle;
        }

        .kop-logo img {
            width: 56px;
            height: auto;
            object-fit: contain;
        }

        .kop-text {
            text-align: center;
            vertical-align: middle;
            line-height: 1.3;
        }

        .kop-org {
            font-size: 15px;
            font-weight: 800;
            color: {{ $themeColor1 }};
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .kop-unit {
            font-size: 12px;
            font-weight: 700;
            color: #111827;
            text-transform: uppercase;
            margin-top: 1px;
        }

        .kop-addr {
            font-size: 9.5px;
            color: #374151;
            font-style: italic;
            margin-top: 2px;
        }

        .kop-divider {
            border: none;
            border-top: 2.5px solid #111827;
            border-bottom: 1px solid #111827;
            height: 4px;
            margin: 6px 0 10px 0;
        }

        /* Judul & Meta Formal */
        .title-block {
            text-align: center;
            margin-bottom: 8px;
        }

        .report-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #111827;
            margin: 0;
        }

        .report-sub {
            font-size: 10px;
            color: #374151;
            margin-top: 2px;
            font-variant-numeric: tabular-nums;
        }

        .meta-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 9.5px;
            color: #374151;
            margin-bottom: 5px;
            font-variant-numeric: tabular-nums;
        }

        /* Tabel Matriks Formal */
        .datatable {
            width: 100%;
            border-collapse: collapse;
            font-size: 8px;
            font-variant-numeric: tabular-nums;
        }

        .datatable thead th {
            background-color: {{ $themeColor1 }};
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 7.5px;
            padding: 3.5px 4px;
            border: 1px solid #1f2937;
            text-align: center;
            white-space: nowrap;
        }

        .datatable tbody td {
            padding: 3px 4px;
            border: 1px solid #4b5563;
            color: #111827;
            vertical-align: middle;
            white-space: nowrap;
        }

        .datatable tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .datatable tfoot th {
            background-color: #f3f4f6;
            color: #111827;
            font-weight: 700;
            padding: 4px 4px;
            border: 1px solid #1f2937;
            font-size: 8px;
            white-space: nowrap;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: 700; }

        /* Tanda Tangan Formal */
        .signature-grid {
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            padding: 0 24px;
            font-size: 10px;
            color: #111827;
        }

        .signature-box {
            width: 200px;
            text-align: center;
        }

        .signature-space {
            height: 46px;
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
                min-width: 0;
                margin: 0;
                padding: 0;
                box-shadow: none;
                overflow: visible;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <div class="no-print-info">
            Preview Cetak &mdash; {{ $judul }} Per Anggota Tahun {{ $tahun }}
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
            <h1 class="report-title">{{ $judul }} PER ANGGOTA TAHUN {{ $tahun }}</h1>
            <div class="report-sub">{{ $subJudul }} | D = {{ $debetLabel }}, K = {{ $kreditLabel }}</div>
        </div>

        <div class="meta-bar">
            <span>Jumlah Anggota: <strong>{{ count($rows) }}</strong> orang</span>
            <span>Dicetak: {{ date('d-m-Y H:i') }} WIB</span>
        </div>

        {{-- Data Table --}}
        <table class="datatable">
            <thead>
                <tr>
                    <th rowspan="2">No</th>
                    <th rowspan="2">No. Anggota</th>
                    <th rowspan="2">Nama Anggota</th>
                    <th rowspan="2">Saldo Awal</th>
                    @for ($m = 1; $m <= 12; $m++)
                        <th colspan="2">{{ $bulanShort[$m] }}</th>
                    @endfor
                    <th rowspan="2">Tx</th>
                    <th rowspan="2">Tot. {{ $debetShort ?? 'D' }}</th>
                    <th rowspan="2">Tot. {{ $kreditShort ?? 'K' }}</th>
                    <th rowspan="2">Saldo Akhir</th>
                </tr>
                <tr>
                    @for ($m = 1; $m <= 12; $m++)
                        <th>D</th>
                        <th>K</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $idx => $r)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-center">{{ $r['no_anggota'] }}</td>
                        <td class="font-bold">{{ $r['nama_lengkap'] }}</td>
                        <td class="text-right">{{ $r['saldo_awal'] != 0 ? number_format($r['saldo_awal'], 0, ',', '.') : '-' }}</td>
                        @for ($m = 1; $m <= 12; $m++)
                            @php
                                $dVal = $r['bulan'][$m]['debet'] ?? 0;
                                $kVal = $r['bulan'][$m]['kredit'] ?? 0;
                            @endphp
                            <td class="text-right">{{ $dVal > 0 ? number_format($dVal, 0, ',', '.') : '-' }}</td>
                            <td class="text-right">{{ $kVal > 0 ? number_format($kVal, 0, ',', '.') : '-' }}</td>
                        @endfor
                        <td class="text-center">{{ $r['jumlah_transaksi'] }}</td>
                        <td class="text-right">{{ $r['total_debet'] > 0 ? number_format($r['total_debet'], 0, ',', '.') : '-' }}</td>
                        <td class="text-right">{{ $r['total_kredit'] > 0 ? number_format($r['total_kredit'], 0, ',', '.') : '-' }}</td>
                        <td class="text-right font-bold">{{ number_format($r['saldo_akhir'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="32" class="text-center" style="padding: 14px; color: #6b7280;">
                            Tidak ada data mutasi anggota pada tahun {{ $tahun }}.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-right">TOTAL KESELURUHAN</th>
                    <th class="text-right">{{ number_format($grandSaldoAwal, 0, ',', '.') }}</th>
                    @for ($m = 1; $m <= 12; $m++)
                        <th class="text-right">{{ number_format($grandMonthly[$m]['debet'], 0, ',', '.') }}</th>
                        <th class="text-right">{{ number_format($grandMonthly[$m]['kredit'], 0, ',', '.') }}</th>
                    @endfor
                    <th class="text-center">{{ number_format($grandTx, 0, ',', '.') }}</th>
                    <th class="text-right">{{ number_format($grandDebet, 0, ',', '.') }}</th>
                    <th class="text-right">{{ number_format($grandKredit, 0, ',', '.') }}</th>
                    <th class="text-right">{{ number_format($grandSaldoAkhir, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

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
