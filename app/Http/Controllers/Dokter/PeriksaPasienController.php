<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $daftarPoli = DaftarPoli::whereKey($id)
            ->whereHas('jadwalPeriksa', function ($query) {
                $query->where('id_dokter', Auth::id());
            })
            ->firstOrFail();

        if ($daftarPoli->periksas()->exists()) {
            return redirect()
                ->route('periksa-pasien.index')
                ->with('message', 'Pasien ini sudah diperiksa.')
                ->with('type', 'danger');
        }

        $obats = Obat::orderBy('nama_obat')->get();

        return view('dokter.periksa-pasien.create', [
            'obats' => $obats,
            'id' => $daftarPoli->id,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_daftar_poli' => 'required|integer|exists:daftar_poli,id',
            'obat_json' => 'required|json',
            'catatan' => 'nullable|string',
        ]);

        $decoded = json_decode($validated['obat_json'], true);

        if (!is_array($decoded) || $decoded === []) {
            throw ValidationException::withMessages([
                'obat_json' => 'Pilih minimal satu obat.',
            ]);
        }

        foreach ($decoded as $idObat) {
            if ((!is_int($idObat) && !(is_string($idObat) && ctype_digit($idObat))) || (int) $idObat < 1) {
                throw ValidationException::withMessages([
                    'obat_json' => 'Data obat tidak valid.',
                ]);
            }
        }

        $obatIds = collect($decoded)
            ->map(fn ($idObat) => (int) $idObat)
            ->unique()
            ->sort()
            ->values();

        return DB::transaction(function () use ($validated, $obatIds) {
            $daftarPoli = DaftarPoli::whereKey($validated['id_daftar_poli'])
                ->whereHas('jadwalPeriksa', function ($query) {
                    $query->where('id_dokter', Auth::id());
                })
                ->lockForUpdate()
                ->firstOrFail();

            if ($daftarPoli->periksas()->exists()) {
                return redirect()
                    ->route('periksa-pasien.index')
                    ->with('message', 'Pasien ini sudah diperiksa.')
                    ->with('type', 'danger');
            }

            $obats = Obat::whereIn('id', $obatIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($obats->count() !== $obatIds->count()) {
                throw ValidationException::withMessages([
                    'obat_json' => 'Obat yang dipilih tidak ditemukan.',
                ]);
            }

            foreach ($obatIds as $idObat) {
                if ($obats[$idObat]->stok < 1) {
                    throw ValidationException::withMessages([
                        'obat_json' => 'Stok obat ' . $obats[$idObat]->nama_obat . ' tidak mencukupi.',
                    ]);
                }
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $daftarPoli->id,
                'tgl_periksa' => now(),
                'catatan' => $validated['catatan'] ?? null,
                'biaya_periksa' => 150000 + $obats->sum('harga'),
            ]);

            foreach ($obatIds as $idObat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $idObat,
                ]);

                $obats[$idObat]->decrement('stok');
            }

            return redirect()
                ->route('periksa-pasien.index')
                ->with('success', 'Data periksa berhasil disimpan.');
        });
    }
}
