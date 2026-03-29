<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PeminjamanExport implements 
    FromCollection,
    WithHeadings,
    WithMapping,
    WithColumnWidths,
    WithStyles
{
    protected $rowNumber = 0;

    public function collection()
    {
        return Peminjaman::with('anggota')
            ->orderBy('tgl_pinjam', 'desc')
            ->get();
    }

    public function map($peminjaman): array
    {
        return [
            ++$this->rowNumber,
            $peminjaman->anggota->nama ?? '-',
            $peminjaman->tgl_pinjam,
            $peminjaman->tgl_jatuh_tempo,
            ucfirst($peminjaman->status),
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Anggota',
            'Tanggal Pinjam',
            'Jatuh Tempo',
            'Status',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 25,
            'C' => 15,
            'D' => 15,
            'E' => 15,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [ // header row
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}
