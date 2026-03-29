<?php

namespace App\Exports;

use App\Models\Buku;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BukuExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithColumnWidths,
    WithStyles
{
    protected $rowNumber = 0;

    public function collection()
    {
        return Buku::with(['penerbit', 'kategori', 'jenis'])
            ->orderBy('judul')
            ->get();
    }

    public function map($buku): array
    {
        return [
            ++$this->rowNumber,
            $buku->judul,
            $buku->penulis,
            $buku->penerbit->nama_penerbit ?? '-',
            $buku->tahun_terbit ?? '-',
            $buku->kategori->nama_kategori ?? '-',
            $buku->jenis->nama_jenis ?? '-',
            (int) ($buku->stok ?? 0),
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul',
            'Penulis',
            'Penerbit',
            'Tahun Terbit',
            'Kategori',
            'Jenis',
            'Stok',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 30,
            'C' => 25,
            'D' => 20,
            'E' => 15,
            'F' => 20,
            'G' => 15,
            'H' => 10,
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
