<?php

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ObatExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function collection(): Enumerable
    {
        return Obat::orderBy('nama_obat')
            ->get()
            ->map(fn (Obat $obat) => [
                $obat->nama_obat,
                $obat->kemasan ?? '-',
                $obat->harga,
                $obat->stok ?? 0,
            ]);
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
}
