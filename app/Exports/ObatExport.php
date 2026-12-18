<?php

namespace App\Exports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class ObatExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithColumnFormatting, WithStrictNullComparison
{
    public function collection()
    {
        return Obat::orderBy('nama_obat')->get();
    }

    public function headings(): array
    {
        return [
            'Nama Obat',
            'Kemasan',
            'Harga',
            'Stok',
        ];
    }

    public function map($obat): array
    {
        return [
            $obat->nama_obat,
            $obat->kemasan,
            $obat->harga,
            $obat->stok,
        ];
    }

    public function columnFormats(): array
    {
        return [
            'C' => '"Rp" #,##0',
            'D' => '0',
        ];
    }
}