# 11 — Riwayat Harian Otomatis

> Setiap tengah malam, sistem menyiapkan satu tugas pengecekan berstatus `tertunda` untuk setiap form yang terpasang di alat.

## Cerita

**Cerita pengguna:**
- Sebagai **admin**, saya ingin sistem otomatis menyiapkan daftar pengecekan setiap hari, agar saya bisa melihat mana yang sudah dan belum dikerjakan tanpa membuatnya manual.
- Sebagai **sistem**, saya ingin menyiapkan tugas harian untuk semua alat sekaligus dan mencatat hasilnya di log, agar proses ini bisa dipantau dan diperiksa jika gagal.

**Skenario:** Pukul 00.00 WITA, penjadwal Laravel menjalankan perintah `riwayat-pengecekan:generate`. Dalam beberapa
detik sistem membuat 130 baris `tertunda`, satu untuk setiap form yang terpasang, dan menulis "selesai, 130 baris, 18
ms" ke berkas log. Pagi harinya, saat petugas menyimpan checklist, baris yang sudah menunggu itu diisi hasilnya. Yang
belum disentuh sampai sore tetap berstatus `tertunda` dan terlihat di dasbor.

## Mengapa fitur ini diperlukan

- **Pengecekan yang tidak dilakukan harus meninggalkan jejak.** Jika riwayat hanya dibuat saat petugas menyimpan, alat yang tidak diperiksa sama sekali tidak muncul di data. Baris `tertunda` membuat "belum dikerjakan" menjadi sesuatu yang bisa dilihat dan dihitung.
- **Daftar kerja harian tanpa input manual.** Admin tidak perlu membuat tugas satu per satu untuk puluhan alat.
- **Dasar angka di dasbor.** Kartu "Form Hari Ini" menghitung `tertunda` dari baris ini.
- **Efisien.** Baris dimasukkan per 500 baris sekaligus, bukan satu per satu.

## Cara kerja

1. Cron sistem menjalankan `php artisan schedule:run` setiap menit.
2. Penjadwal (`routes/console.php`) memanggil `riwayat-pengecekan:generate`:
   - **Lokal** (`APP_ENV=local`): setiap **10 detik**, untuk pengujian.
   - **Selain lokal:** setiap hari pukul **00.00** zona `Asia/Makassar` (WITA).
   - `withoutOverlapping()` mencegah dua proses berjalan bersamaan, dan `onOneServer()` memastikan hanya satu server yang menjalankan (perlu penyimpanan cache yang mendukung lock).
3. Perintah mencatat "dimulai" ke log, lalu membaca `form_alat` yang `terpasang()` (alat **dan** template masih ada) per 500 baris dengan `chunkById`.
4. Untuk setiap blok, sekali `INSERT` massal membuat baris: `id_pengguna = NULL`, `catatan = NULL`, `status = 'tertunda'`, `dicek_pada = NULL`.
5. Saat sukses, tercatat "selesai" dengan `jumlah` dan `durasi_ms`, lalu kode keluar `SUCCESS`.
6. Saat ada galat, tercatat "gagal" dengan pesan, galat dilaporkan, dan kode keluar `FAILURE` supaya penjadwal menandainya gagal.

Log ditulis ke `storage/logs/riwayat-pengecekan.log` lewat kanal log `riwayat_pengecekan`.

## Cara menjalankan dan menguji

```bash
php artisan riwayat-pengecekan:generate        # jalankan sekali
php artisan schedule:work                      # uji jadwal lokal, setiap 10 detik
php artisan schedule:list                      # lihat jadwal terdaftar
php artisan test --compact tests/Feature/GenerateRiwayatPengecekanHarianTest.php
```

Di server, cukup satu entri cron:

```text
* * * * * cd /path/to/digital-form-bandara && php artisan schedule:run >> /dev/null 2>&1
```

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Console/Commands/GenerateRiwayatPengecekanHarian.php` | Perintah dan log |
| `routes/console.php` | Jadwal |
| `config/logging.php` | Kanal `riwayat_pengecekan` |
| `app/Models/FormAlat.php` | Scope `terpasang()` |
| `database/factories/RiwayatPengecekanFactory.php` | State `tertunda()` |
| `docs.md` | Dokumentasi asli fitur ini |
| `tests/Feature/GenerateRiwayatPengecekanHarianTest.php` | 5 test |

## Catatan dan celah

- **Tidak idempoten.** Tabel tidak punya kolom tanggal, jadi menjalankan perintah dua kali di hari yang sama membuat dua set baris. Solusi yang disarankan `docs.md`: kolom `tanggal` dan indeks unik (`id_form_alat`, `tanggal`).
- **Tugas yang tidak dikerjakan menumpuk.** Baris `tertunda` hari lalu tidak pernah ditutup. Status `terlewati` sudah ada di kode (label, warna, factory) tetapi tidak ada proses yang mengisinya. Setiap hari jumlah `tertunda` bertambah sebanyak jumlah form.
- **Petugas mengisi baris terbaru,** bukan baris yang tepat untuk hari ini, karena pencariannya hanya `latest('id')` pada status `tertunda`.
- **Zona waktu tidak konsisten.** Jadwal mengikuti WITA, sedangkan `config/app.php` memakai `UTC`. `now()` di seluruh aplikasi mengikuti UTC.
- **Mode lokal membuat baris setiap 10 detik.** Data uji perlu dibersihkan (`migrate:fresh`).
- `docs.md` menyebut "satu baris untuk setiap `form_alat`", padahal kode hanya memproses yang `terpasang()`. Test memastikan form yang alat atau template-nya terhapus dilewati.
