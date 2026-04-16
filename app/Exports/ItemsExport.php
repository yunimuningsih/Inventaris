<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ItemsExport implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents
{
    public function collection()
    {
         return Item::with('category')->get()->map(function ($item) {
            return [
                $item->id,
                $item->category->nama_kategori ?? '-',
                $item->nama,
                $item->total ?? 0,
                ($item->repair == 0 ? '-' : $item->repair),
                $item->updated_at ? $item->updated_at->format('M d, Y') : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            ['DAFTAR ITEMS'], // Baris 1: Judul langsung nempel header
            [                              // Baris 2: Header Tabel
                'No',
                'Category',
                'Name Item',
                'Total',
                'Repair Total',
                'Last Updated'
            ]
        ];
    }

    /**
     * Mengatur Styling & Merge Cell
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // 1. Merge cell dari A1 sampai F1
                $event->sheet->getDelegate()->mergeCells('A1:F1');

                // 2. Buat teks di A1 jadi ke tengah (Center)
                $event->sheet->getDelegate()->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // 3. Menghitung total baris data yang ada di Excel
                $highestRow = $event->sheet->getDelegate()->getHighestRow();

                // 4. Menerapkan garis (Border) ke seluruh tabel dari A1 sampai ujung data
                $event->sheet->getDelegate()->getStyle('A1:F' . $highestRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ],
                ]);
            },
        ];
    }
}