<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class PasienExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return User::where('role', 'pasien')
            ->orderBy('nama')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No. Rekam Medis',
            'Nama Pasien',
            'Alamat',
            'Email',
        ];
    }

    public function map($pasien): array
    {
        return [
            $pasien->no_rm ?? '-',
            $pasien->nama,
            $pasien->alamat ?? '-',
            $pasien->email,
        ];
    }
}