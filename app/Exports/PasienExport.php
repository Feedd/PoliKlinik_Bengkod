<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PasienExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function collection(): Enumerable
    {
        return User::where('role', 'pasien')
            ->get()
            ->map(fn (User $pasien) => [
                $pasien->nama,
                $pasien->email,
                $pasien->no_ktp ?? '-',
                $pasien->no_hp ?? '-',
                $pasien->alamat ?? '-',
            ]);
    }

    public function headings(): array
    {
        return [
            'Nama Pasien',
            'Email',
            'No. KTP',
            'No. HP',
            'Alamat',
        ];
    }
}
