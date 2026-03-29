<?php

namespace App\Exports;

use App\Models\Anggota;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AnggotaExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithColumnWidths,
    WithStyles
{
    protected $rowNumber = 0;

    public function collection()
    {
        return Anggota::orderBy('nama')->get();
    }

    public function map($anggota): array
    {
        return [
            ++$this->rowNumber,
            $anggota->nama,
            $anggota->nim,
            $anggota->email ?? '-',
            $anggota->no_hp ?? '-',
            ucfirst($anggota->status),
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'NIM',
            'Email',
            'No HP',
            'Status',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 25,
            'C' => 20,
            'D' => 30,
            'E' => 18,
            'F' => 15,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [ // header
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}
