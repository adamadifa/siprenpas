<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanRekapTahunanKoperasiExport implements
    FromArray,
    WithColumnFormatting,
    ShouldAutoSize,
    WithCustomStartCell,
    WithEvents,
    WithTitle
{
    protected $judul;
    protected $subJudul;
    protected $tahun;
    protected $rows;
    protected $debetLabel;
    protected $kreditLabel;
    protected $bulanShort = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public function __construct($judul, $subJudul, $tahun, array $rows, $debetLabel = 'Debet', $kreditLabel = 'Kredit')
    {
        $this->judul = $judul;
        $this->subJudul = $subJudul;
        $this->tahun = $tahun;
        $this->rows = $rows;
        $this->debetLabel = $debetLabel;
        $this->kreditLabel = $kreditLabel;
    }

    public function title(): string
    {
        return 'Rekap Tahunan ' . $this->tahun;
    }

    public function startCell(): string
    {
        return 'A7';
    }

    public function array(): array
    {
        $data = [];
        foreach ($this->rows as $idx => $r) {
            $row = [
                $idx + 1,
                $r['no_anggota'],
                $r['nama_lengkap'],
                (float) $r['saldo_awal'],
            ];

            for ($m = 1; $m <= 12; $m++) {
                $row[] = (float) ($r['bulan'][$m]['debet'] ?? 0);
                $row[] = (float) ($r['bulan'][$m]['kredit'] ?? 0);
            }

            $row[] = (int) $r['jumlah_transaksi'];
            $row[] = (float) $r['total_debet'];
            $row[] = (float) $r['total_kredit'];
            $row[] = (float) $r['saldo_akhir'];
            $data[] = $row;
        }

        return $data;
    }

    public function columnFormats(): array
    {
        // Col 4 (D) to 32 (AF): 4 + 24 + 4 = 32 columns
        $formats = [];
        for ($colIdx = 4; $colIdx <= 32; $colIdx++) {
            $col = Coordinate::stringFromColumnIndex($colIdx);
            $formats[$col] = '#,##0';
        }
        return $formats;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $rowCount = count($this->rows);
                $firstDataRow = 7;
                $lastDataRow = $rowCount > 0 ? $firstDataRow + $rowCount - 1 : $firstDataRow;
                $totalRow = $rowCount > 0 ? $lastDataRow + 1 : 8;
                $lastCol = 'AF'; // 32 columns

                // Title Header (Rows 1-3)
                $sheet->mergeCells("A1:{$lastCol}1");
                $sheet->setCellValue('A1', 'KOPONTREN TSARWAH - PESANTREN PERSATUAN ISLAM AL AMIN SINDANGKASIH');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells("A2:{$lastCol}2");
                $sheet->setCellValue('A2', strtoupper($this->judul) . ' PER ANGGOTA TAHUN ' . $this->tahun);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);
                $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->mergeCells("A3:{$lastCol}3");
                $sheet->setCellValue('A3', $this->subJudul);
                $sheet->getStyle('A3')->getFont()->setSize(10);
                $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // Table Header Rows 5 & 6
                $sheet->mergeCells('A5:A6')->setCellValue('A5', 'No');
                $sheet->mergeCells('B5:B6')->setCellValue('B5', 'No. Anggota');
                $sheet->mergeCells('C5:C6')->setCellValue('C5', 'Nama Anggota');
                $sheet->mergeCells('D5:D6')->setCellValue('D5', 'Saldo Awal');

                $colIdx = 5;
                foreach ($this->bulanShort as $bName) {
                    $c1 = Coordinate::stringFromColumnIndex($colIdx);
                    $c2 = Coordinate::stringFromColumnIndex($colIdx + 1);
                    $sheet->mergeCells("{$c1}5:{$c2}5")->setCellValue("{$c1}5", $bName);
                    $sheet->setCellValue("{$c1}6", $this->debetLabel);
                    $sheet->setCellValue("{$c2}6", $this->kreditLabel);
                    $colIdx += 2;
                }

                $sheet->mergeCells('AC5:AC6')->setCellValue('AC5', 'Jml Tx');
                $sheet->mergeCells('AD5:AD6')->setCellValue('AD5', 'Total ' . $this->debetLabel);
                $sheet->mergeCells('AE5:AE6')->setCellValue('AE5', 'Total ' . $this->kreditLabel);
                $sheet->mergeCells('AF5:AF6')->setCellValue('AF5', 'Saldo Akhir');

                $sheet->getStyle("A5:{$lastCol}6")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 9],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0A5C41']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(5)->setRowHeight(20);
                $sheet->getRowDimension(6)->setRowHeight(18);

                // Data alignment
                if ($rowCount > 0) {
                    $sheet->getStyle("A{$firstDataRow}:B{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle("D{$firstDataRow}:{$lastCol}{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                }

                // Total Row
                $sheet->mergeCells("A{$totalRow}:C{$totalRow}");
                $sheet->setCellValue("A{$totalRow}", 'TOTAL KESELURUHAN');
                for ($c = 4; $c <= 32; $c++) {
                    $col = Coordinate::stringFromColumnIndex($c);
                    $sheet->setCellValue("{$col}{$totalRow}", $rowCount > 0 ? "=SUM({$col}{$firstDataRow}:{$col}{$lastDataRow})" : 0);
                }

                $sheet->getStyle("A{$totalRow}:{$lastCol}{$totalRow}")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 9.5],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
                ]);
                $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("D{$totalRow}:{$lastCol}{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("D{$totalRow}:{$lastCol}{$totalRow}")->getNumberFormat()->setFormatCode('#,##0');

                // Borders & Freeze Pane
                $sheet->getStyle("A5:{$lastCol}{$totalRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->freezePane('D7');
            },
        ];
    }
}
