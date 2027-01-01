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

class LaporanPembiayaanExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithColumnFormatting,
    ShouldAutoSize,
    WithCustomStartCell,
    WithEvents,
    WithTitle
{
    protected $pembiayaan;
    protected $dari;
    protected $sampai;
    protected $rowCount = 0;

    public function __construct($pembiayaan, $dari, $sampai)
    {
        $this->pembiayaan = $pembiayaan;
        $this->dari = $dari;
        $this->sampai = $sampai;
    }

    public function title(): string
    {
        return 'Laporan Pembiayaan';
    }

    public function startCell(): string
    {
        return 'A5';
    }

    public function collection()
    {
        return $this->pembiayaan;
    }

    public function headings(): array
    {
        return [
            'No',
            'No. Bukti',
            'Tgl Transaksi',
            'No. Akad',
            'Keperluan',
            'Nama Anggota',
            'Jumlah (Rp)',
            'Keterangan',
            'Petugas',
        ];
    }

    public function map($row): array
    {
        $this->rowCount++;

        return [
            $this->rowCount,
            $row->no_transaksi,
            date('d-m-Y', strtotime($row->tanggal)),
            $row->no_akad,
            $row->keperluan,
            $row->nama_lengkap,
            (float) $row->jumlah,
            'Cicilan Ke ' . $row->cicilan_ke,
            $row->name ?: '-',
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => '#,##0',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $lastRow = 5 + $this->rowCount;
                $totalRow = $lastRow + 1;

                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'KOPONTREN TSARWAH - PESANTREN PERSATUAN ISLAM AL AMIN SINDANGKASIH');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A2', 'LAPORAN PEMBAYARAN PEMBIAYAAN');
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells('A3:I3');
                $sheet->setCellValue('A3', 'Periode: ' . date('d-m-Y', strtotime($this->dari)) . ' s/d ' . date('d-m-Y', strtotime($this->sampai)));
                $sheet->getStyle('A3')->getFont()->setSize(10);
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->getStyle('A5:I5')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0A5C41']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(5)->setRowHeight(22);

                if ($this->rowCount > 0) {
                    $sheet->getStyle("A6:D{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("G6:G{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    $sheet->getStyle("I6:I{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                $sheet->mergeCells("A{$totalRow}:F{$totalRow}");
                $sheet->setCellValue("A{$totalRow}", 'TOTAL KESELURUHAN');
                if ($this->rowCount > 0) {
                    $sheet->setCellValue("G{$totalRow}", "=SUM(G6:G{$lastRow})");
                } else {
                    $sheet->setCellValue("G{$totalRow}", 0);
                }
                $sheet->mergeCells("H{$totalRow}:I{$totalRow}");

                $sheet->getStyle("A{$totalRow}:I{$totalRow}")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 10],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                ]);
                $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("G{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("G{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');

                $sheet->getStyle("A5:I{$totalRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
            },
        ];
    }
}
