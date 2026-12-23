<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\Periksa;
use Illuminate\Support\Facades\Auth;

class RiwayatPendaftaranController extends Controller
{
    public function index()
    {
        $pendaftarans = DaftarPoli::query()
            ->where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat-pendaftaran.index', compact('pendaftarans'));
    }

    public function show(DaftarPoli $daftarPoli)
    {
        $pendaftaran = DaftarPoli::query()
            ->where('id_pasien', Auth::id())
            ->whereKey($daftarPoli->getKey())
            ->with(['jadwalPeriksa.dokter.poli'])
            ->firstOrFail();

        $periksa = Periksa::query()
            ->where('id_daftar_poli', $pendaftaran->id)
            ->with(['detailPeriksas.obat'])
            ->latest('tgl_periksa')
            ->latest('id')
            ->firstOrFail();

        return view('pasien.riwayat-pendaftaran.show', compact('pendaftaran', 'periksa'));
    }
}
