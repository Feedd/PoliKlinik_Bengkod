<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DokterExport;
use App\Exports\ObatExport;
use App\Exports\PasienExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function dokterExcel()
    {
        return Excel::download(new DokterExport, 'data-dokter.xlsx');
    }

    public function dokterPdf()
    {
        $headings = ['Nama Dokter', 'Email', 'No. KTP', 'No. HP', 'Alamat', 'Poli'];
        $rows = User::where('role', 'dokter')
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

        return Pdf::loadView('admin.exports.pdf', [
            'title' => 'Data Dokter',
            'headings' => $headings,
            'rows' => $rows,
        ])->setPaper('a4', 'landscape')->download('data-dokter.pdf');
    }

    public function pasienExcel()
    {
        return Excel::download(new PasienExport, 'data-pasien.xlsx');
    }

    public function pasienPdf()
    {
        $headings = ['Nama Pasien', 'Email', 'No. KTP', 'No. HP', 'Alamat'];
        $rows = User::where('role', 'pasien')
            ->get()
            ->map(fn (User $pasien) => [
                $pasien->nama,
                $pasien->email,
                $pasien->no_ktp ?? '-',
                $pasien->no_hp ?? '-',
                $pasien->alamat ?? '-',
            ]);

        return Pdf::loadView('admin.exports.pdf', [
            'title' => 'Data Pasien',
            'headings' => $headings,
            'rows' => $rows,
        ])->download('data-pasien.pdf');
    }

    public function obatExcel()
    {
        return Excel::download(new ObatExport, 'data-obat.xlsx');
    }

    public function obatPdf()
    {
        $headings = ['Nama Obat', 'Kemasan', 'Harga', 'Stok'];
        $rows = Obat::orderBy('nama_obat')
            ->get()
            ->map(fn (Obat $obat) => [
                $obat->nama_obat,
                $obat->kemasan ?? '-',
                'Rp '.number_format($obat->harga, 0, ',', '.'),
                $obat->stok ?? 0,
            ]);

        return Pdf::loadView('admin.exports.pdf', [
            'title' => 'Data Obat',
            'headings' => $headings,
            'rows' => $rows,
        ])->download('data-obat.pdf');
    }
}
