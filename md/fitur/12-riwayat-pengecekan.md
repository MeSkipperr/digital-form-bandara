# 12 — Riwayat Pengecekan

> Arsip semua pengecekan: siapa, kapan, alat apa, hasilnya apa, dan temuan apa. Admin bisa mencari, menyaring, dan melihat detailnya.

## Cerita

**Cerita pengguna:**
- Sebagai **admin**, saya ingin melihat semua pengecekan yang pernah dilakukan, agar saya bisa menelusuri kapan sebuah masalah muncul dan siapa yang menemukannya.
- Sebagai **admin**, saya ingin menyaring riwayat berdasarkan alat, kategori, atau status, agar saya cepat menemukan semua temuan "Kurang Bagus" untuk ditindaklanjuti.

**Skenario:** Pihak pengawas bertanya, "Kapan terakhir kali `XRAY-014` diperiksa dan apa hasilnya?" Admin membuka menu
**Riwayat**, mengetik `XRAY-014` di kotak pencarian, lalu menyaring status **Kurang Bagus**. Ia melihat satu baris
dengan catatan "Conveyor belt tersendat sesekali", lalu menekan **Detail**. Modal memperlihatkan kode pengecekan
`CHK-20261107-054`, waktu, pengecek, dan catatan. Dari modal itu ia menuju **Lihat Detail Alat** untuk menjadwalkan perbaikan.

## Mengapa fitur ini diperlukan

- **Bukti pelaksanaan.** Inti dari mengganti form kertas adalah menyimpan bukti bahwa pemeriksaan dilakukan, oleh siapa, dan kapan.
- **Menelusuri masalah.** Catatan temuan yang tersimpan membantu admin melihat apakah masalah sebuah alat berulang.
- **Audit dan pertanggungjawaban.** Riwayat tetap ada walau alat, form, atau petugas sudah tidak ada lagi, jadi catatan masa lalu tidak berubah.
- **Menemukan data tertentu.** Dengan puluhan alat dan ratusan catatan, pencarian dan filter dibutuhkan untuk bekerja sehari-hari.

## Cara kerja

1. Halaman `admin/riwayat` menampilkan tabel: waktu pengecekan, status, judul form, alat (ID dan model), catatan, pengecek, dan tombol **Detail**. Diurutkan dari `dicek_pada` terbaru, 25 baris per halaman.
2. **Pencarian** mencocokkan username pengecek, nama form, ID alat, atau model alat.
3. **Filter** kategori (lewat alat) dan status. Status yang tersedia: **Bagus**, **Kurang Bagus**, **Tertunda**, **Terlewati**. Pencarian dan filter bisa digabung, dan filter dikirim otomatis saat dropdown berubah.
4. **Detail** membuka modal berisi: kode pengecekan, waktu, status, judul, alat, catatan, pengecek, gambar form, dan tombol **Lihat Detail Alat**.
5. Kode pengecekan berbentuk `CHK-{tanggal dicek}-{id}`, misalnya `CHK-20261114-001`. Untuk baris `tertunda` tanggalnya `00000000`.

## Aturan penting

- **Hanya dibaca.** Tidak ada ubah atau hapus riwayat dari antarmuka.
- **Riwayat bertahan.** Jika `form_alat`, alat, template form, atau pengguna dihapus, kolom relasinya menjadi kosong dan sel menampilkan "-". Halaman tidak error (dibuktikan oleh test).
- Baris `tertunda` ditampilkan apa adanya, dengan waktu, pengecek, dan catatan "-".

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/Admin/RiwayatPengecekanController.php` | Pencarian, filter, paginasi |
| `app/Models/RiwayatPengecekan.php` | `DAFTAR_STATUS`, `kode()`, scope `tercatat()` |
| `resources/views/admin/riwayat/index.blade.php` | Tabel dan modal detail |
| `tests/Feature/RiwayatPengecekanControllerTest.php` | 10 test, termasuk 4 skenario relasi terhapus |

## Catatan dan celah

- **"Dokumentasi Gambar" bukan foto hasil uji.** Gambar di modal detail adalah gambar panduan dari template form. Petugas tidak bisa melampirkan foto, jadi belum ada bukti visual per pengecekan.
- **Tidak ada ekspor** (CSV atau PDF) maupun cetak untuk keperluan laporan atau audit.
- **Tidak ada filter tanggal.** Pencarian per periode hanya bisa dilakukan dengan mengurutkan dan menelusuri halaman.
- **Jam tampil dalam UTC.** Waktu diformat langsung dari `dicek_pada` tanpa konversi zona. Pengecekan pukul 07.00 WITA tampil sebagai 23.00 hari sebelumnya.
- **Detail jawaban per tugas tidak ada.** Riwayat hanya menyimpan status gabungan dan teks "Temuan" (fitur 05).
- **Baris `tertunda` lama ikut tampil** tanpa tanda tanggal, sehingga tabel bisa dipenuhi baris menunggu (fitur 11).
- Status `terlewati` bisa disaring tetapi tidak pernah ada isinya selama tidak ada proses yang menandainya.
