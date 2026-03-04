<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class MasterItemExport implements 
    FromCollection, 
    WithHeadings, 
    WithMapping,
    WithStyles,
    WithColumnWidths,
    ShouldAutoSize
{
    protected $items;

    public function __construct($items = null)
    {
        // Accept filtered items or get all
        $this->items = $items ?? MasterItem::with('kategoris')->get();
    }

    // Data collection
    public function collection()
    {
        return $this->items;
    }

    // Header row
    public function headings(): array
    {
        return [
            'No.',
            'Kategori',
            'Nama Item',
            'Nama Supplier',
            'Harga Beli',
            'Laba (%)',
            'Harga Jual',
        ];
    }

    // Map each row
    public function map($item): array
    {
        static $index = 0;
        $index++;

        // Get kategoris separated by commas
        $kategoris = $item->kategoris->pluck('nama')->implode(', ');

        // Calculate harga jual
        $harga_jual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);
        $harga_jual = round($harga_jual);

        return [
            $index,
            $kategoris ?: '-',
            $item->nama,
            $item->supplier,
            $item->harga_beli,
            $item->laba . '%',
            $harga_jual,
        ];
    }

    // Column widths
    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 30,
            'C' => 30,
            'D' => 25,
            'E' => 15,
            'F' => 10,
            'G' => 15,
        ];
    }

    // Styles
    public function styles(Worksheet $sheet)
    {
        $lastRow = $this->items->count() + 1;

        return [
            // Header row style
            1 => [
                'font' => [
                    'bold'  => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size'  => 12,
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '343A40'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
            ],

            // All rows border
            'A1:G' . $lastRow => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'DEE2E6'],
                    ],
                ],
            ],

            // Number column center
            'A1:A' . $lastRow => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],

            // Currency columns right align
            'E1:E' . $lastRow => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_RIGHT,
                ],
                'numberFormat' => [
                    'formatCode' => '"Rp "#,##0',
                ],
            ],
            'G1:G' . $lastRow => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_RIGHT,
                ],
                'numberFormat' => [
                    'formatCode' => '"Rp "#,##0',
                ],
            ],

            // Laba column center
            'F1:F' . $lastRow => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }
}