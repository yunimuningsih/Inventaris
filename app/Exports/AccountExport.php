<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class AccountExport implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents
{
    public function collection()
    {
        // Hanya mengambil ID, Name, dan Email
        return User::all()->map(function ($user) {
            return [
                $user->id,
                $user->name,
                $user->email,
            ];
        });
    }

    public function headings(): array
    {
        return [
            ['DAFTAR ADMIN ACCOUNTS'], // Baris 1: Judul Utama
            [                                // Baris 2: Header Tabel
                'No',
                'Name',
                'Email',
            ]
        ];
    }

    /**
     * Mengatur Styling, Merge Cell, dan Border
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                // 1. Merge cell dari A1 sampai C1 (karena sekarang hanya ada 3 kolom)
                $event->sheet->getDelegate()->mergeCells('A1:C1');

                // 2. Atur Judul di baris pertama agar di tengah (Center) dan Tebal (Bold)
                $event->sheet->getDelegate()->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $event->sheet->getDelegate()->getStyle('A1')->getFont()->setBold(true);

                // 3. Atur Header Tabel (Baris 2) agar teksnya Tebal (Bold)
                $event->sheet->getDelegate()->getStyle('A2:C2')->getFont()->setBold(true);

                // 4. Hitung total baris untuk memberikan Border otomatis
                $highestRow = $event->sheet->getDelegate()->getHighestRow();

                // 5. Berikan garis (Border) tipis hitam ke seluruh tabel dari A1 sampai C paling bawah
                $event->sheet->getDelegate()->getStyle('A1:C' . $highestRow)->applyFromArray([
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