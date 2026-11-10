<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('obat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_obat');
            $table->string('kemasan')->nullable();
            $table->integer('harga');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};

//Ini migration pembuatan tabel `obat`. Strukturnya sederhana: `id` sebagai primary key, `nama_obat` bertipe string wajib diisi, `kemasan` string yang nullable,
// `harga` bertipe integer, dan `timestamps` untuk kolom created_at dan updated_at."
