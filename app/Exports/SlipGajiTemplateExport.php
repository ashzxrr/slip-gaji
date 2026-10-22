<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SlipGajiTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [array_fill(0, count($this->headings()), null)];
    }

    /**
     * @return list<string>
     */
    public function headings(): array
    {
        return [
            'NIP',
            'Gaji Pokok',
            'Tunjangan Jabatan',
            'Tunjangan Masa Kerja',
            'Tunjangan Komunikasi',
            'Tunjangan Transportasi',
            'Tunjangan Performance',
            'Tunjangan Tambahan',
            'Overtime',
            'PPH 21',
            'BPJS Kesehatan',
            'BPJS Ketenagakerjaan',
            'Potongan Lain',
            'Pinjaman',
        ];
    }
}
