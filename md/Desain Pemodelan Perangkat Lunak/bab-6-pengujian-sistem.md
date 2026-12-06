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
- **Belum ada test otomatis** untuk login, scan QR, tampil form, simpan checklist, PDF/Google Drive, dan beranda
  petugas. Bagian ini perlu diuji manual (black box) sebelum menulis "semua fungsi berjalan tanpa error".
- Perintah menjalankan test: `php artisan test --compact`.

### Draf isi
> Setelah sistem selesai dikembangkan, dilakukan pengujian untuk memastikan fungsi-fungsi utama berjalan sesuai
> kebutuhan fungsional pada BAB II. Pengujian dilakukan dengan dua cara, yaitu pengujian otomatis menggunakan
> *feature test* PHPUnit pada modul admin dan proses pembuatan daftar pemeriksaan harian, serta pengujian fungsional
> secara langsung pada alur petugas, mulai dari login, pemindaian kode QR, pengisian checklist, hingga pembuatan
> dokumen PDF. Hasil pengujian digunakan untuk menemukan kesalahan dan bagian yang perlu diperbaiki.

Tabel ringkas (opsional, membantu skor "desain pengujian"):

| No | Fungsi (KF) | Skenario | Hasil yang diharapkan | Cara |
| --- | --- | --- | --- | --- |
| 1 | KF-01 Login | Akun aktif / akun nonaktif / kata sandi salah | Masuk sesuai peran / ditolak dengan pesan | Manual |
| 2 | KF-05 Kelola Alat | Tambah alat dengan ID duplikat | Ditolak dengan pesan validasi | PHPUnit |
| 3 | KF-09 Pasang Form | Pasang form beda kategori | Ditolak | PHPUnit |
| 4 | KF-10 Daftar Harian | Jalankan perintah generate | Riwayat `tertunda` = jumlah form terpasang | PHPUnit |
| 5 | KF-11 Scan QR | QR alat tidak terdaftar | Kembali ke Scan dengan pesan | Manual |
| 6 | KF-13 Checklist | Simpan dengan poin kosong | Pesan "Semua poin pengecekan wajib diisi." | Manual |
| 7 | KF-13 Checklist | Satu poin dijawab "Tidak" | Riwayat `kurang_bagus`, alat `perlu_perbaikan` | Manual |
| 8 | KF-14 PDF | Simpan checklist | PDF ada di `storage/app/public/laporan-pdf` dan Google Drive | Manual |
| 9 | KF-17 Dasbor | Buka dasbor setelah pemeriksaan | Angka progres hari ini bertambah | PHPUnit/Manual |
