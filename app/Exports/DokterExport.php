<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DokterExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function collection(): Enumerable
    {
        return User::where('role', 'dokter')
            ->with('poli')
            ->get()
            ->map(fn (User $dokter) => [
                $dokter->nama,
                $dokter->email,
                $dokter->no_ktp ?? '-',
                $dokter->no_hp ?? '-',
                $dokter->alamat ?? '-',
                $dokter->poli->nama_poli ?? 'Belum Dipilih',
            ]);
    }

    public function headings(): array
    {
        return [
            'Nama Dokter',
            'Email',
            'No. KTP',
            'No. HP',
            'Alamat',
            'Poli',
        ];
    }
}
