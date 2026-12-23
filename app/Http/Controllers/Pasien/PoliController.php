<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')
            ->whereHas('dokter', function ($query) {
                $query->whereNotNull('id_poli');
            })
            ->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'id_poli' => 'required|exists:poli,id',
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'required|string',
        ]);

        $jadwal = JadwalPeriksa::with('dokter')->findOrFail($validated['id_jadwal']);

        if (!$jadwal->dokter || (int) $jadwal->dokter->id_poli !== (int) $validated['id_poli']) {
            throw ValidationException::withMessages([
                'id_jadwal' => 'Jadwal yang dipilih tidak sesuai dengan poli.',
            ]);
        }

        $jumlahSudahDaftar = DaftarPoli::where('id_jadwal', $jadwal->id)->count();

        DaftarPoli::create([
            'id_pasien' => Auth::id(),
            'id_jadwal' => $jadwal->id,
            'keluhan' => $validated['keluhan'],
            'no_antrian' => $jumlahSudahDaftar + 1,
        ]);

        return redirect()
            ->back()
            ->with('message', 'Berhasil Mendaftar ke Poli')
            ->with('type', 'success');
    }
}
