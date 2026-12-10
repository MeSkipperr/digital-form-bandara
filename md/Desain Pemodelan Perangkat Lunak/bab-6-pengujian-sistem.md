# BAB VI — Pengujian Sistem (Analisis Konteks)

> Format menyebut BAB VI–VIII dibuat **sederhana**; fokus mata kuliah ada di analisis, pemodelan, dan perancangan.
> Rubrik terkait (Tugas): Desain pengujian 5%.

## 6.1 Gambaran Pengujian Sistem

### Yang diminta format
Cukup menjelaskan: sistem diuji setelah pengembangan selesai; pengujian dilakukan pada fungsi utama; hasil digunakan
untuk menemukan kesalahan dan bagian yang perlu diperbaiki. Format juga menyebut *"sistem dinyatakan telah diuji dan
semua fungsi berjalan tanpa error"*.

### Konteks dari sistem ini
- Sudah ada **feature test PHPUnit** di `tests/Feature/` untuk: Alat, Dasbor, Form Alat, Kategori Alat, Pengguna,
  QR Code, Riwayat Pengecekan, Template Form, Tugas, dan job harian (`GenerateRiwayatPengecekanHarianTest`).
  Hasil terakhir `php artisan test --compact`: **99 test lulus (396 assertion)**.
- **Belum ada test otomatis** untuk login (KF-01), scan QR, tampil form, simpan checklist (KF-08), PDF/Google Drive
  (KF-09), dan beranda petugas (KF-10). Bagian ini perlu diuji manual (black box) sebelum menulis "semua fungsi
  berjalan tanpa error".
- Perintah menjalankan test: `php artisan test --compact`.

Pemetaan KF → berkas pengujian (setiap KF punya cara uji):

| KF | Fungsi | Berkas / cara uji |
| --- | --- | --- |
| KF-01 | Login & Logout | Manual |
| KF-02 | Mengelola Pengguna | `PenggunaControllerTest` |
| KF-03 | Mengelola Kategori Alat | `KategoriAlatControllerTest` |
| KF-04 | Mengelola Alat & Mengunduh QR | `AlatControllerTest`, `QrCodeComponentTest` |
| KF-05 | Mengelola Template Form & Poin Uji | `TemplateFormControllerTest`, `TugasControllerTest` |
| KF-06 | Memasang Form ke Alat | `FormAlatControllerTest` |
| KF-07 | Membuat Daftar Pemeriksaan Harian | `GenerateRiwayatPengecekanHarianTest` |
| KF-08 | Melakukan Pemeriksaan Alat | Manual |
| KF-09 | Mengarsipkan Hasil Pemeriksaan | Manual |
| KF-10 | Melihat Riwayat Pemeriksaan Pribadi | Manual |
| KF-11 | Melihat Riwayat Pengecekan | `RiwayatPengecekanControllerTest` |
| KF-12 | Melihat Dasbor | `DasborControllerTest` |

### Draf isi
> Setelah sistem selesai dikembangkan, dilakukan pengujian untuk memastikan fungsi-fungsi utama berjalan sesuai
> kebutuhan fungsional pada BAB II. Pengujian dilakukan dengan dua cara, yaitu pengujian otomatis menggunakan
> *feature test* PHPUnit pada modul admin dan proses pembuatan daftar pemeriksaan harian, serta pengujian fungsional
> secara langsung pada alur petugas, mulai dari login, pemindaian kode QR, pengisian checklist, hingga pembuatan
> dokumen PDF. Hasil pengujian digunakan untuk menemukan kesalahan dan bagian yang perlu diperbaiki.

Tabel ringkas (opsional, membantu skor "desain pengujian"):

| No | Fungsi (KF) | Skenario | Hasil yang diharapkan | Cara |
| --- | --- | --- | --- | --- |
| 1 | KF-01 Login & Logout | Akun aktif / akun nonaktif / kata sandi salah | Masuk sesuai peran / ditolak dengan pesan | Manual |
| 2 | KF-02 Mengelola Pengguna | Tambah pengguna dengan isian tidak valid (mis. username memuat karakter terlarang), lalu tambah pengguna valid | Ditolak dengan pesan validasi; yang valid tersimpan dengan kata sandi ter-hash | PHPUnit |
| 3 | KF-03 Mengelola Kategori Alat | Hapus kategori yang masih dipakai | Wajib memilih kategori tujuan yang berbeda; alat dan form berpindah ke kategori tujuan | PHPUnit |
| 4 | KF-04 Mengelola Alat & Mengunduh QR | Tambah alat dengan ID tidak valid atau sudah dipakai | Ditolak dengan pesan validasi; alat valid tersimpan berstatus `bagus` | PHPUnit |
| 5 | KF-05 Mengelola Template Form & Poin Uji | Tambah template + poin uji, lalu hapus template | Poin uji tersimpan; saat dihapus ikut terhapus | PHPUnit |
| 6 | KF-06 Memasang Form ke Alat | Pasang form beda kategori | Ditolak | PHPUnit |
| 7 | KF-07 Membuat Daftar Pemeriksaan Harian | Jalankan perintah generate | Riwayat `tertunda` = jumlah form terpasang | PHPUnit |
| 8 | KF-08 Melakukan Pemeriksaan Alat (scan) | QR alat tidak terdaftar | Kembali ke Scan dengan pesan | Manual |
| 9 | KF-08 Melakukan Pemeriksaan Alat (isi tugas) | Simpan dengan poin kosong | Pesan "Semua poin pengecekan wajib diisi." | Manual |
| 10 | KF-08 Melakukan Pemeriksaan Alat (isi tugas) | Satu poin dijawab "Tidak" | Riwayat `kurang_bagus`, alat `perlu_perbaikan` | Manual |
| 11 | KF-09 Mengarsipkan Hasil Pemeriksaan | Simpan checklist | PDF ada di `storage/app/public/laporan-pdf` dan Google Drive | Manual |
| 12 | KF-09 Mengarsipkan Hasil Pemeriksaan | Kredensial Drive dimatikan, simpan checklist | Data tetap tersimpan, galat di log | Manual |
| 13 | KF-10 Melihat Riwayat Pemeriksaan Pribadi | Buka Beranda setelah menyimpan checklist | Riwayat milik petugas tampil; riwayat petugas lain tidak | Manual |
| 14 | KF-11 Melihat Riwayat Pengecekan | Cari dan filter status | Hanya baris yang cocok tampil | PHPUnit |
| 15 | KF-12 Melihat Dasbor | Buka dasbor setelah pemeriksaan | Angka progres hari ini bertambah | PHPUnit/Manual |
