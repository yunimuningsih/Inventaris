<?php

namespace App\Exports;

use App\Models\Lending;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LendingsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Lending::with(['item', 'user'])
            ->get()
            ->map(function ($lending) {
                return [
                    'Item'        => $lending->item->nama ?? '-',
                    'Total'       => $lending->total,
                    'Name'        => $lending->name,
                    'Notes'       => $lending->notes,
                    'Date'        => $lending->date,
                    'Returned At' => $lending->returned_at,
                    'Operator'    => $lending->user->name ?? 'system',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Item',
            'Total',
            'Name',
            'Notes',
            'Date',
            'Returned At',
            'Operator'
        ];
    }
}
