<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DokterExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return User::where('role', 'dokter')
            ->with('poli')
            ->orderBy('nama')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Dokter',
            'Alamat',
            'Email',
            'Poli',
        ];
    }

    public function map($dokter): array
    {
        return [
            $dokter->nama,
            $dokter->alamat,
            $dokter->email,
            $dokter->poli?->nama_poli ?? '-',
        ];
    }
}