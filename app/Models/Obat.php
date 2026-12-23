<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kemasan',
        'harga',
        'stok',
    ];

    public function detailPeriksas()
    {
        return $this->hasMany(DetailPeriksa::class, 'id_obat');
    }
}

//"Di model `Obat` saya set `protected $table = 'obat'` karena nama saya tidak mengikuti konvensi jamak Laravel.
// Petanya `fillable` berisi `nama_obat`, `kemasan`, dan `harga` agar aman dari mass-assignment.
// Yang penting, di sini ada **relasi dengan tabel lain**: obat mempunyai `hasMany` ke model `DetailPeriksa`. Artinya satu obat bisa dipakai di banyak detail periksa pasien.
