<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::orderBy('nama_obat')->get();

        return view('admin.obat.index', compact('obats'));
    } //itur Read di method `index`: saya ambil semua obat dengan `Obat::orderBy('nama_obat')->get()`  diurutkan berdasarkan nama supaya enak dilihat
      //lalu dilempar ke view `admin.obat.index` lewat `compact`.

    public function create() //Method `create` hanya merender view form tambah. Formnya mengirim POST ke route `admin.obat.store`
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan' => 'nullable|string|max:255',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Obat::create($validated);

        return redirect()
            ->route('admin.obat.index')
            ->with('success', 'Obat berhasil ditambahkan');
    } //Method `store` inilah jantung untuk Create. Pertama **validasi** dengan `$request->validate`:
    // - `nama_obat` wajib string maksimal 255 karakter,
    // - `kemasan` nullable,
    // - `harga` wajib integer minimal 0 — karena obat tidak mungkin harganya minus.
    // Kalau validasi gagal, Laravel otomatis me-redirect balik beserta error dari bagian form. Kalau lolos, data yang sudah tervalidasi langsung dibuat lewat `Obat::create($validated)` —
    //  aman karena field-nya dibatasi fillable. Terdian hindari direspon pakai redirect ke index dengan flash message ✓ 'dikirim kembali ✓' — 'Obat berhasil ditambahkan' yang akan tampil sebagai alert.

    public function edit(Obat $obat)
    {
        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kemasan' => 'nullable|string|max:255',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $obat->update($validated);

        return redirect()
            ->route('admin.obat.index')
            ->with('success', 'Obat berhasil diperbarui');
    }//Method `edit` merender form yang sudah terisi data berkat **route model binding** — parameter `Obat $obat` otomatis diambil dari database sesuai ID di URL.
    //Method `update` validasinya sama persis dengan store, terian manakah disimpan dengan `$obat->update($validated)`

    public function destroy(Obat $obat)
    {
        if ($obat->detailPeriksas()->exists()) {
            return redirect()
                ->route('admin.obat.index')
                ->with('error', 'Obat tidak dapat dihapus karena sudah digunakan pada detail periksa.');
        }

        $obat->delete();

        return redirect()
            ->route('admin.obat.index')
            ->with('success', 'Obat berhasil dihapus');
    } //Di method `destroy` ini ada logika yang saya jelaskan khusus karena berkaitan dengan relasi tabel:
    //Sebelum menghapus, saya cek dulu `$obat->detailPeriksas()->exists()` — artinya 'apakah obat ini pernah dipakai dalam detail periksa pasien?'.
    //Kalau pernah, penghapusan **ditolak** dan saya kirim flash message 'error'. Kenapa? Karena data riwayat pemeriksaan itu menandakan bahwa riwayat transaksinya tidak boleh terperiksan generik,
    //dan hapus paksa akan merusak integritas data.
    //Kalau belum pernah dipakai baru**, barulah `$obat->delete()` dijalankan.
    //Ini memperlihatkan aturan umum CRUD: data master itu tidak boleh dihapus sembarangan kalau sudah punya data pelanggaran transaksi.
}
