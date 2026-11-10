<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPeriksa extends Model
{
    protected $table = 'detail_periksa';

    protected $fillable = [
        'id_periksa',
        'id_obat'
    ];

    public function periksa()
    {
        return $this->belongsTo(Periksa::class, 'id_periksa');
    }

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'id_obat');
    }
}
//Kecocokannya ada di model `DetailPeriksa` — ini tabel hubungan antara `periksa` dan `obat`, isinya `id_periksa` dan `id_obat`.
//Di sini relasinya dibalik: ke `Periksa` dari `id_periksa`, dan ke `Obat` dari `id_obat`. Jadi alur relasinya: daftar_poli → periksa → detail_periksa → obat.
