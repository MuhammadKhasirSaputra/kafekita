<?php

namespace App\Exports;

use App\Models\Pesanan;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LaporanExport implements WithEvents, ShouldAutoSize
{
    protected $tanggal_mulai;
    protected $tanggal_selesai;

    // ── Warna tema kopi ──────────────────────────────────────────
    const COLOR_DARK        = '1A0A00';   // coklat sangat gelap
    const COLOR_AMBER       = 'D97706';   // kuning amber
    const COLOR_AMBER_LIGHT = 'FEF3C7';   // kuning muda
    const COLOR_BROWN_MID   = '78350F';   // coklat sedang
    const COLOR_ROW_ALT     = 'FFFBF5';   // baris alternating
    const COLOR_WHITE       = 'FFFFFF';
    const COLOR_GREEN       = '065F46';
    const COLOR_GREEN_LIGHT = 'D1FAE5';
    const COLOR_BORDER      = 'F0E6D3';   // border tipis

    public function __construct($tanggal_mulai, $tanggal_selesai)
    {
        $this->tanggal_mulai   = $tanggal_mulai;
        $this->tanggal_selesai = $tanggal_selesai;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // ── Ambil data ───────────────────────────────────
                $pesanans = Pesanan::whereBetween('created_at', [
                    $this->tanggal_mulai  . ' 00:00:00',
                    $this->tanggal_selesai . ' 23:59:59',
                ])
                ->where('status', 'selesai')
                ->with('user', 'detailPesanans.menu')
                ->get();

                $totalPendapatan = $pesanans->sum('total_bayar');
                $totalPajak      = $pesanans->sum('pajak');
                $totalSubtotal   = $pesanans->sum('total');
                $jumlahPesanan   = $pesanans->count();

                // ══════════════════════════════════════════════════
                // BARIS 1–2 : JUDUL UTAMA
                // ══════════════════════════════════════════════════
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', '☕  LAPORAN PENJUALAN — KAFE KITA');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 16, 'color' => ['argb' => 'FF' . self::COLOR_AMBER], 'name' => 'Arial'],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . self::COLOR_DARK]],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                ]);
                $sheet->getRowDimension(1)->setRowHeight(38);

                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A2',
                    'Periode: ' . date('d F Y', strtotime($this->tanggal_mulai))
                    . '  s/d  ' . date('d F Y', strtotime($this->tanggal_selesai))
                    . '     |     Dicetak: ' . now()->isoFormat('dddd, D MMMM YYYY HH:mm') . ' WIB'
                );
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['size' => 9, 'italic' => true, 'color' => ['argb' => 'FF9A7C60'], 'name' => 'Arial'],
                    'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2D1200']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);
                $sheet->getRowDimension(2)->setRowHeight(20);

                // ══════════════════════════════════════════════════
                // BARIS 3 : SPASI
                // ══════════════════════════════════════════════════
                $sheet->getRowDimension(3)->setRowHeight(10);

                // ══════════════════════════════════════════════════
                // BARIS 4–6 : SUMMARY BOX (4 kartu statistik)
                // ══════════════════════════════════════════════════
                // Label kartu
                $summaryLabels = [
                    'A4' => '📋  TOTAL PESANAN',
                    'C4' => '💰  SUBTOTAL',
                    'E4' => '🧾  TOTAL PAJAK',
                    'G4' => '✅  TOTAL PENDAPATAN',
                ];
                foreach ($summaryLabels as $cell => $label) {
                    $sheet->setCellValue($cell, $label);
                    $sheet->mergeCells($cell . ':' . $this->nextCol($cell, 1) . '4');
                    $sheet->getStyle($cell)->applyFromArray([
                        'font'      => ['bold' => true, 'size' => 8, 'color' => ['argb' => 'FF' . self::COLOR_AMBER], 'name' => 'Arial'],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . self::COLOR_DARK]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    ]);
                }

                // Nilai kartu
                $summaryValues = [
                    'A5' => $jumlahPesanan . ' Pesanan',
                    'C5' => 'Rp ' . number_format($totalSubtotal, 0, ',', '.'),
                    'E5' => 'Rp ' . number_format($totalPajak, 0, ',', '.'),
                    'G5' => 'Rp ' . number_format($totalPendapatan, 0, ',', '.'),
                ];
                $valueColors = ['A5' => self::COLOR_WHITE, 'C5' => self::COLOR_WHITE, 'E5' => self::COLOR_WHITE, 'G5' => self::COLOR_AMBER];
                foreach ($summaryValues as $cell => $val) {
                    $sheet->setCellValue($cell, $val);
                    $sheet->mergeCells($cell . ':' . $this->nextCol($cell, 1) . '5');
                    $sheet->getStyle($cell)->applyFromArray([
                        'font'      => ['bold' => true, 'size' => 13, 'color' => ['argb' => 'FF' . $valueColors[$cell]], 'name' => 'Arial'],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . self::COLOR_DARK]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                    ]);
                }

                // Border summary box
                $sheet->getStyle('A4:H5')->applyFromArray([
                    'borders' => [
                        'outline' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['argb' => 'FF' . self::COLOR_AMBER]],
                        'inside'  => ['borderStyle' => Border::BORDER_THIN,   'color' => ['argb' => 'FF' . self::COLOR_BROWN_MID]],
                    ],
                ]);
                $sheet->getRowDimension(4)->setRowHeight(20);
                $sheet->getRowDimension(5)->setRowHeight(30);

                // ══════════════════════════════════════════════════
                // BARIS 6 : SPASI
                // ══════════════════════════════════════════════════
                $sheet->getRowDimension(6)->setRowHeight(10);

                // ══════════════════════════════════════════════════
                // BARIS 7 : HEADER TABEL
                // ══════════════════════════════════════════════════
                $headers = ['No', 'Kode Pesanan', 'Nama Pelanggan', 'Kasir', 'Subtotal (Rp)', 'Pajak (Rp)', 'Total Bayar (Rp)', 'Status', 'Tanggal & Waktu'];
                $cols    = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'];

                foreach ($headers as $i => $header) {
                    $cell = $cols[$i] . '7';
                    $sheet->setCellValue($cell, $header);
                    $sheet->getStyle($cell)->applyFromArray([
                        'font'      => ['bold' => true, 'size' => 9, 'color' => ['argb' => 'FF' . self::COLOR_DARK], 'name' => 'Arial'],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . self::COLOR_AMBER]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                        'borders'   => [
                            'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF' . self::COLOR_BROWN_MID]],
                        ],
                    ]);
                }
                $sheet->getRowDimension(7)->setRowHeight(24);

                // ══════════════════════════════════════════════════
                // BARIS 8+ : DATA
                // ══════════════════════════════════════════════════
                $row = 8;
                foreach ($pesanans as $no => $pesanan) {
                    $isAlt   = ($no % 2 === 1);
                    $bgColor = $isAlt ? self::COLOR_ROW_ALT : self::COLOR_WHITE;

                    $rowData = [
                        'A' => $no + 1,
                        'B' => $pesanan->kode_pesanan,
                        'C' => $pesanan->nama_pelanggan,
                        'D' => $pesanan->user->name ?? '-',
                        'E' => (float) $pesanan->total,
                        'F' => (float) $pesanan->pajak,
                        'G' => (float) $pesanan->total_bayar,
                        'H' => 'Selesai',
                        'I' => $pesanan->created_at->format('d/m/Y H:i'),
                    ];

                    foreach ($rowData as $col => $val) {
                        $cell = $col . $row;
                        $sheet->setCellValue($cell, $val);

                        $style = [
                            'font'      => ['size' => 9, 'name' => 'Arial', 'color' => ['argb' => 'FF374151']],
                            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . $bgColor]],
                            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF' . self::COLOR_BORDER]]],
                            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                        ];

                        // Alignment khusus per kolom
                        if ($col === 'A') {
                            $style['alignment']['horizontal'] = Alignment::HORIZONTAL_CENTER;
                            $style['font']['bold'] = true;
                        } elseif (in_array($col, ['E', 'F', 'G'])) {
                            $style['alignment']['horizontal'] = Alignment::HORIZONTAL_RIGHT;
                            // Format angka rupiah
                            $sheet->getStyle($cell)->getNumberFormat()
                                  ->setFormatCode('#,##0');
                        } elseif ($col === 'H') {
                            $style['alignment']['horizontal'] = Alignment::HORIZONTAL_CENTER;
                            $style['font']['bold']  = true;
                            $style['font']['color'] = ['argb' => 'FF' . self::COLOR_GREEN];
                            $style['fill']          = ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . self::COLOR_GREEN_LIGHT]];
                        } elseif ($col === 'I') {
                            $style['alignment']['horizontal'] = Alignment::HORIZONTAL_CENTER;
                            $style['font']['color'] = ['argb' => 'FF6B7280'];
                        }

                        $sheet->getStyle($cell)->applyFromArray($style);
                    }

                    $sheet->getRowDimension($row)->setRowHeight(20);
                    $row++;
                }

                // ══════════════════════════════════════════════════
                // BARIS TOTAL (footer tabel)
                // ══════════════════════════════════════════════════
                $totalRow = $row;
                $sheet->mergeCells("A{$totalRow}:D{$totalRow}");
                $sheet->setCellValue("A{$totalRow}", 'TOTAL KESELURUHAN');
                $sheet->setCellValue("E{$totalRow}", (float) $totalSubtotal);
                $sheet->setCellValue("F{$totalRow}", (float) $totalPajak);
                $sheet->setCellValue("G{$totalRow}", (float) $totalPendapatan);

                $footerCells = ["A{$totalRow}", "E{$totalRow}", "F{$totalRow}", "G{$totalRow}"];
                foreach ($footerCells as $fc) {
                    $sheet->getStyle($fc)->applyFromArray([
                        'font'      => ['bold' => true, 'size' => 10, 'color' => ['argb' => 'FF' . self::COLOR_DARK], 'name' => 'Arial'],
                        'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . self::COLOR_AMBER]],
                        'alignment' => ['horizontal' => $fc === "A{$totalRow}" ? Alignment::HORIZONTAL_CENTER : Alignment::HORIZONTAL_RIGHT, 'vertical' => Alignment::VERTICAL_CENTER],
                        'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['argb' => 'FF' . self::COLOR_BROWN_MID]]],
                    ]);
                    if ($fc !== "A{$totalRow}") {
                        $sheet->getStyle($fc)->getNumberFormat()->setFormatCode('#,##0');
                    }
                }

                // Kolom H & I di baris total
                foreach (['H', 'I'] as $c) {
                    $sheet->setCellValue("{$c}{$totalRow}", '');
                    $sheet->getStyle("{$c}{$totalRow}")->applyFromArray([
                        'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF' . self::COLOR_AMBER]],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['argb' => 'FF' . self::COLOR_BROWN_MID]]],
                    ]);
                }
                $sheet->getRowDimension($totalRow)->setRowHeight(24);

                // ══════════════════════════════════════════════════
                // FREEZE PANE & SET PRINT AREA
                // ══════════════════════════════════════════════════
                $sheet->freezePane('A8');
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);

                // ── Lebar kolom manual (fallback jika ShouldAutoSize kurang akurat) ──
                $sheet->getColumnDimension('A')->setWidth(5);
                $sheet->getColumnDimension('B')->setWidth(18);
                $sheet->getColumnDimension('C')->setWidth(22);
                $sheet->getColumnDimension('D')->setWidth(18);
                $sheet->getColumnDimension('E')->setWidth(18);
                $sheet->getColumnDimension('F')->setWidth(16);
                $sheet->getColumnDimension('G')->setWidth(20);
                $sheet->getColumnDimension('H')->setWidth(12);
                $sheet->getColumnDimension('I')->setWidth(18);

                // Nama sheet
                $event->sheet->getDelegate()->setTitle('Laporan Penjualan');
            },
        ];
    }

    // ── Helper: geser kolom +n (misal 'A' → 'B') ────────────────
    private function nextCol(string $cellOrCol, int $n): string
    {
        // Ambil hanya huruf kolom
        preg_match('/^([A-Z]+)/', $cellOrCol, $m);
        $col = $m[1];
        $index = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($col);
        return \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + $n);
    }
}