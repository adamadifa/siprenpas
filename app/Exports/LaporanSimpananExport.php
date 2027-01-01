<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LaporanSimpananExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithColumnFormatting,
    ShouldAutoSize,
    WithCustomStartCell,
    WithEvents,
    WithTitle
{
    protected $simpanan;
    protected $dari;
    protected $sampai;
    protected $jenisSimpanan;
    protected $rowCount = 0;

    public function __construct($simpanan, $dari, $sampai, $jenisSimpanan = null)
    {
        $this->simpanan = $simpanan;
        $this->dari = $dari;
        $this->sampai = $sampai;
        $this->jenisSimpanan = $jenisSimpanan;
    }

    public function title(): string
    {
        return 'Laporan Simpanan';
    }

    public function startCell(): string
    {
        return 'A5';
    }

    public function collection()
    {
        return $this->simpanan;
    }

    public function headings(): array
    {
        return [
            'No',
            'No. Bukti',
            'Tgl Transaksi',
            'No. Anggota',
            'Nama Anggota',
            'Jenis Simpanan',
            'Setor (Rp)',
            'Tarik (Rp)',
            'Berita / Keterangan',
            'Petugas',
        ];
    }

    public function map($row): array
    {
        $this->rowCount++;
        $setor = $row->jenis_transaksi == 'S' ? (float) $row->jumlah : 0;
        $tarik = $row->jenis_transaksi == 'S' ? 0 : (float) $row->jumlah;

        return [
            $this->rowCount,
            $row->no_transaksi,
            date('d-m-Y', strtotime($row->tanggal)),
            $row->no_anggota,
            $row->nama_lengkap,
            $row->jenis_simpanan,
            $setor,
            $tarik,
            $row->berita ?: '-',
            $row->name ?: '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => '#,##0',
            'H' => '#,##0',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = 5 + $this->rowCount;
                $totalRow = $lastRow + 1;

                // Title Header
                $jenisLabel = $this->jenisSimpanan ? strtoupper($this->jenisSimpanan->jenis_simpanan) : 'SEMUA JENIS SIMPANAN';
                $sheet->mergeCells('A1:J1');
                $sheet->setCellValue('A1', 'KOPONTREN TSARWAH - PESANTREN PERSATUAN ISLAM AL AMIN SINDANGKASIH');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A2:J2');
                $sheet->setCellValue('A2', 'LAPORAN TRANSAKSI SIMPANAN (' . $jenisLabel . ')');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A3:J3');
                $sheet->setCellValue('A3', 'Periode: ' . date('d-m-Y', strtotime($this->dari)) . ' s/d ' . date('d-m-Y', strtotime($this->sampai)));
                $sheet->getStyle('A3')->getFont()->setSize(10);
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Table Header Style (Row 5)
                $sheet->getStyle('A5:J5')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0A5C41']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(5)->setRowHeight(22);

                // Data alignment
                if ($this->rowCount > 0) {
                    $sheet->getStyle("A6:D{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("F6:F{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("G6:H{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("J6:J{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // Total Row
                $sheet->mergeCells("A{$totalRow}:F{$totalRow}");
                $sheet->setCellValue("A{$totalRow}", 'TOTAL KESELURUHAN');
                if ($this->rowCount > 0) {
                    $sheet->setCellValue("G{$totalRow}", "=SUM(G6:G{$lastRow})");
                    $sheet->setCellValue("H{$totalRow}", "=SUM(H6:H{$lastRow})");
                } else {
                    $sheet->setCellValue("G{$totalRow}", 0);
                    $sheet->setCellValue("H{$totalRow}", 0);
                }
                $sheet->mergeCells("I{$totalRow}:J{$totalRow}");

                $sheet->getStyle("A{$totalRow}:J{$totalRow}")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                ]);
                $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("G{$totalRow}:H{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("G{$totalRow}:H{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');

                // Borders for entire table
                $sheet->getStyle("A5:J{$totalRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            },
        ];
    }
}
