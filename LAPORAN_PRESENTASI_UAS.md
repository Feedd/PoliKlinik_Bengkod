# Laporan Proyek UAS Bengkel Koding — Aplikasi Poliklinik

**Nama Mahasiswa:** (isi sesuai data)  
**NIM:** (isi sesuai data)  
**Kelas:** (isi sesuai data)  
**Mata Kuliah:** Bengkel Koding  
**Repository:** https://github.com/Feedd/PoliKlinik_Bengkod.git

## 1. Ringkasan Proyek

Aplikasi Poliklinik merupakan sistem informasi berbasis web yang digunakan untuk mengelola pendaftaran pasien, pemeriksaan dokter, resep obat, stok obat, data master, laporan export, serta pengelolaan akun pengguna. Aplikasi dibangun menggunakan Laravel dengan pembagian hak akses berdasarkan role Admin, Dokter, dan Pasien.

Fitur yang dikerjakan pada UAS meliputi:

- Riwayat pendaftaran pasien dan detail pemeriksaan.
- Export Excel dan PDF untuk data dokter, pasien, dan obat.
- Profile serta ganti password untuk semua role.
- Reset password dokter dan pasien oleh Admin.
- CRUD obat beserta pengelolaan stok.
- Integrasi pemeriksaan pasien, resep obat, pengurangan stok, dan validasi biaya.

## 2. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Framework | Laravel 13 |
| Bahasa | PHP 8.5 |
| Database | MySQL (`poliklinik_db`) |
| Tampilan | Blade, Tailwind CSS, DaisyUI |
| Export Excel | `maatwebsite/excel` 4.0.8 |
| Export PDF | `barryvdh/laravel-dompdf` 3.1.2 |
| Autentikasi | Session Laravel, hash password, middleware role |

## 3. Aktor dan Hak Akses

| Aktor | Hak Akses Utama |
|---|---|
| Admin | Mengelola poli, dokter, pasien, obat, stok, export data, dan reset password dokter/pasien. |
| Dokter | Mengelola jadwal periksa, memeriksa pasien, memberikan resep, melihat riwayat pasien, dan mengelola profile. |
| Pasien | Mendaftar poli, melihat riwayat pendaftaran, melihat detail pemeriksaan, dan mengelola profile. |

Pembatasan akses dilakukan menggunakan middleware `auth` dan `role`, sedangkan kepemilikan data diperiksa kembali di controller.

## 4. Arsitektur MVC

| Bagian | Implementasi |
|---|---|
| Route | `routes/web.php` dengan route name dan prefix role. |
| Controller Admin | `AdminPoliController`, `DokterController`, `PasienController`, `ObatController`, `ExportController`, `PasswordResetController`. |
| Controller Dokter | `JadwalPeriksaController`, `PeriksaPasienController`, `RiwayatPasienController`. |
| Controller Pasien | `PoliController`, `RiwayatPendaftaranController`. |
| Controller Umum | `AuthController`, `ProfileController`. |
| Model | `User`, `Poli`, `JadwalPeriksa`, `DaftarPoli`, `Periksa`, `DetailPeriksa`, `Obat`. |
| View | Blade component layout, sidebar dinamis berdasarkan role, form CRUD, riwayat, profile, dan export PDF. |

## 5. Rancangan Database dan Relasi

| Tabel | Kolom Penting | Relasi |
|---|---|---|
| `users` | `id`, `nama`, `email`, `password`, `role`, `id_poli`, `alamat`, `no_ktp`, `no_hp`, `no_rm` | `id_poli` ke `poli`; satu dokter memiliki banyak `jadwal_periksa`; satu pasien memiliki banyak `daftar_poli`. |
| `poli` | `id`, `nama_poli`, `keterangan` | Memiliki banyak user dokter. |
| `jadwal_periksa` | `id`, `id_dokter`, `hari`, `jam_mulai`, `jam_selesai` | `id_dokter` ke `users`; memiliki banyak `daftar_poli`. |
| `daftar_poli` | `id`, `id_pasien`, `id_jadwal`, `keluhan`, `no_antrian` | `id_pasien` ke `users`; `id_jadwal` ke `jadwal_periksa`; memiliki banyak `periksa`. |
| `periksa` | `id`, `id_daftar_poli`, `tgl_periksa`, `catatan`, `biaya_periksa` | `id_daftar_poli` ke `daftar_poli`; memiliki banyak `detail_periksa`. |
| `obat` | `id`, `nama_obat`, `kemasan`, `harga`, `stok` | Memiliki banyak `detail_periksa`. |
| `detail_periksa` | `id`, `id_periksa`, `id_obat` | Menghubungkan `periksa` dan `obat` sebagai resep. |

Alur relasi utama:

`users (pasien) -> daftar_poli -> periksa -> detail_periksa -> obat`

Setiap jadwal terhubung ke dokter, dan dokter terhubung ke poli melalui `users.id_poli`.

## 6. Fitur yang Diimplementasikan

### Task A — Riwayat Pendaftaran dan Detail Pemeriksaan

- Menambahkan route riwayat pendaftaran pasien.
- Menambahkan `RiwayatPendaftaranController` dengan pembatasan data berdasarkan `Auth::id()`.
- Menampilkan daftar pendaftaran pasien beserta status pemeriksaan.
- Menampilkan detail pemeriksaan, catatan dokter, biaya, dan daftar obat yang diresepkan.
- Menambahkan menu Riwayat Pendaftaran pada sidebar pasien.

### Task B — Export Excel dan PDF

- Menambahkan dependency `maatwebsite/excel` dan `barryvdh/laravel-dompdf`.
- Menambahkan migration kolom `stok` pada tabel `obat`.
- Menambahkan `DokterExport`, `PasienExport`, dan `ObatExport`.
- Menambahkan `ExportController` untuk enam endpoint export: dokter, pasien, obat dalam format Excel dan PDF.
- Menambahkan tombol Export Excel dan Export PDF pada halaman data dokter, pasien, dan obat.
- Data export diambil langsung dari database dan PDF memuat judul, tanggal, serta tabel yang rapi.

### Task C — Profile, Ganti Password, dan Reset Password Admin

- Menambahkan halaman profile untuk semua role yang sudah login.
- Ganti password memverifikasi password lama, memvalidasi password baru minimal 8 karakter, dan mengonfirmasi password.
- Menambahkan fitur reset password dokter dan pasien oleh Admin.
- Menambahkan validasi role target agar Admin tidak dapat mereset akun dengan role yang salah.
- Memperbaiki validasi update pasien agar password boleh kosong jika tidak ingin diganti.
- Sidebar menampilkan menu berdasarkan role pengguna.

### Task D — Integrasi Obat, Jadwal, Resep, dan Stok

- Menambahkan validasi dan form stok pada CRUD obat.
- Menampilkan kolom stok pada tabel data obat.
- Mencegah pendaftaran poli menggunakan `id_pasien` dari client; server menggunakan `Auth::id()`.
- Mewajibkan keluhan pada pendaftaran poli.
- Memvalidasi bahwa jadwal yang dipilih sesuai dengan poli dokter.
- Memeriksa kepemilikan pendaftaran pada halaman dan proses pemeriksaan dokter.
- Mencegah pasien diperiksa lebih dari satu kali.
- Memvalidasi `obat_json`, menghapus duplikasi ID obat, dan mengurutkan ID sebelum diproses.
- Menjalankan penyimpanan pemeriksaan dalam `DB::transaction`.
- Mengunci data pendaftaran dan obat menggunakan `lockForUpdate()`.
- Memeriksa stok obat sebelum menyimpan resep dan mencegah stok negatif.
- Menghitung biaya pemeriksaan di server: `150000 + total harga obat`.
- Mengurangi stok satu kali untuk setiap obat yang diresepkan.
- Menampilkan stok obat pada form pemeriksaan dan menonaktifkan obat dengan stok habis.

## 7. Keamanan dan Validasi

- Semua form menggunakan CSRF token.
- Middleware role membatasi akses sesuai aktor.
- Pemeriksaan kepemilikan data mencegah IDOR pada riwayat pasien, jadwal dokter, dan pemeriksaan pasien.
- `id_pasien` tidak lagi dikirim melalui hidden input.
- Biaya pemeriksaan tidak lagi dipercaya dari client.
- Stok diperiksa dan dikurangi dalam transaksi database dengan row lock.
- Password disimpan menggunakan hash dan divalidasi kembali saat ganti password.
- Data dokter, pasien, dan obat divalidasi sebelum disimpan.
- Jadwal dokter divalidasi agar tidak bertabrakan pada hari yang sama.

## 8. Pengujian dan Validasi

Verifikasi teknis yang telah dijalankan:

- Pemeriksaan sintaks PHP pada controller yang diubah dengan `php -l`.
- Pemeriksaan route dengan `php artisan route:list`.
- Pemeriksaan kompilasi view dengan `php artisan view:cache` dan `view:clear`.
- Pemeriksaan whitespace diff dengan `git diff --check`.
- Pembuatan file export Excel dan PDF pada tahap Task B berhasil.

Berdasarkan arahan pengguna, pengujian fungsional dianggap telah selesai. Skenario pengujian yang mencakup:

| Area | Skenario |
|---|---|
| Hak akses | Admin, dokter, dan pasien hanya dapat membuka menu sesuai role. |
| Riwayat | Pasien hanya melihat pendaftaran dan pemeriksaan miliknya. |
| Export | Data dokter, pasien, dan obat dapat diunduh dalam Excel dan PDF. |
| Profile | Password lama salah ditolak, password baru tidak cocok ditolak, password valid berhasil disimpan. |
| Reset password | Admin dapat mereset password dokter/pasien, akun role lain ditolak. |
| CRUD obat | Tambah, ubah, hapus obat dan validasi stok negatif. |
| Jadwal periksa | Tambah, ubah, hapus jadwal serta validasi jadwal bentrok. |
| Pendaftaran | Keluhan wajib, jadwal harus sesuai poli, data pasien diambil dari sesi login. |
| Pemeriksaan | Obat stok habis disabled, stok berkurang satu, biaya dihitung server, pemeriksaan ganda ditolak. |
| Data kosong dan error | Tampilan kosong dan pesan validasi tetap ditampilkan dengan baik. |

## 9. Panduan Demo Presentasi

Akun demo dari seeder:

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `admin` |
| Dokter | `dokter@gmail.com` | `dokter` |
| Pasien | `pasien@gmail.com` | `pasien` |

Urutan demo yang disarankan:

1. Login sebagai Admin, buka Manajemen Obat, pastikan salah satu obat memiliki stok lebih dari 0.
2. Login sebagai Pasien, buka Pendaftaran Periksa, pilih poli, pilih jadwal, isi keluhan, lalu daftar.
3. Login sebagai Dokter, buka Periksa Pasien, pilih pasien baru, pilih obat yang memiliki stok, lalu simpan.
4. Tunjukkan status pasien menjadi Sudah Diperiksa dan stok obat berkurang di halaman Admin.
5. Buka Riwayat Pendaftaran pasien untuk menunjukkan detail pemeriksaan dan resep.
6. Tunjukkan Export Excel/PDF, halaman Profile, dan reset password oleh Admin.
7. Tunjukkan validasi error, misalnya keluhan kosong, jadwal tidak sesuai poli, atau stok habis.

## 10. Rencana Presentasi

1. Latar belakang dan tujuan aplikasi.
2. Teknologi dan arsitektur MVC.
3. Rancangan database dan relasi antar tabel.
4. Demo alur utama: pasien mendaftar, dokter memeriksa dan memberi resep, stok berkurang.
5. Demo fitur pendukung: riwayat, export, profile, reset password.
6. Penjelasan keamanan dan validasi.
7. Kesimpulan dan pencapaian requirement UAS.

## 11. Antisipasi Pertanyaan

**Kenapa menggunakan transaksi dan `lockForUpdate()`?**  
Agar penyimpanan pemeriksaan, detail obat, dan pengurangan stok terjadi konsisten. Jika terjadi error di tengah proses, perubahan dibatalkan. Lock mencegah dua proses bersamaan mengurangi stok yang sama secara tidak aman.

**Kenapa biaya pemeriksaan dihitung di server?**  
Karena nilai dari browser dapat dimodifikasi. Server menghitung `150000 + total harga obat` berdasarkan data obat di database.

**Bagaimana mencegah stok negatif dan pengurangan ganda?**  
Stok diperiksa di dalam transaksi setelah data obat dikunci. ID obat dihapus duplikasinya dan diurutkan, lalu setiap obat hanya diproses satu kali.

**Bagaimana mencegah pasien mengakses data pasien lain?**  
Controller memeriksa kepemilikan data menggunakan `Auth::id()`. Untuk pendaftaran dan pemeriksaan, data dicari berdasarkan pasien yang sedang login sehingga data milik orang lain tidak dapat diakses.

**Bagaimana mencegah pemeriksaan ganda?**  
Sebelum menyimpan, controller memeriksa apakah pendaftaran sudah memiliki data `periksa`. Jika sudah ada, proses ditolak.

**Kenapa memakai Laravel Excel dan DOMPDF?**  
Keduanya package yang sesuai kebutuhan export Excel dan PDF, mudah diintegrasikan dengan controller Laravel, dan data dapat diambil langsung dari database.

## 12. Kesimpulan

Seluruh fitur utama UAS telah diimplementasikan, meliputi riwayat pendaftaran, detail pemeriksaan, export Excel/PDF, profile dan ganti password, reset password oleh admin, CRUD obat, jadwal periksa, resep dokter, serta pengelolaan stok. Struktur aplikasi tetap mengikuti pola MVC Laravel, hak akses dijaga berdasarkan role, dan integritas data pemeriksaan serta stok dijaga dengan validasi, transaksi, dan row lock.
