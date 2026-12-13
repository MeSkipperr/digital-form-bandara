# BAB VI PENGUJIAN SISTEM

## 6.1 Gambaran Pengujian Sistem

Setelah sistem dikembangkan, dilakukan pengujian untuk memastikan fungsi-fungsi utama berjalan sesuai kebutuhan fungsional pada BAB II. Pengujian dilakukan dengan dua cara, yaitu pengujian otomatis menggunakan feature test PHPUnit pada modul admin dan proses pembuatan daftar pemeriksaan harian, serta pengujian fungsional (black box) secara langsung pada alur petugas, mulai dari login, pemindaian kode QR, pengisian checklist, hingga pembuatan dokumen PDF. Pengujian otomatis dijalankan dengan perintah php artisan test dan menghasilkan 104 test lulus dengan 422 assertion. Skenario pengujian untuk setiap kebutuhan fungsional dan kebutuhan nonfungsional keamanan beserta hasil yang diharapkan ditunjukkan pada Tabel 6.1. Skenario bertanda Rencana belum dapat dijalankan karena fiturnya belum diimplementasikan. Hasil pengujian digunakan untuk menemukan kesalahan dan bagian yang perlu diperbaiki.

**Tabel 6.1 Skenario Pengujian Sistem**

| No | Fungsi/Kebutuhan (KF/KNF) | Skenario | Hasil yang diharapkan | Cara |
| --- | --- | --- | --- | --- |
| 1 | KF-01 Login & Logout | Login dengan akun aktif, akun nonaktif, dan kata sandi salah | Akun aktif masuk sesuai peran; lainnya ditolak dengan pesan galat seragam | Manual |
| 2 | KF-02 Mengelola Pengguna | Tambah pengguna dengan isian tidak valid (mis. username memuat karakter terlarang), lalu tambah pengguna valid | Ditolak dengan pesan validasi; data valid tersimpan dengan kata sandi ter-hash | PHPUnit |
| 3 | KF-03 Mengelola Kategori Alat | Hapus kategori yang masih dipakai | Wajib memilih kategori tujuan yang berbeda; alat dan form berpindah ke kategori tujuan | PHPUnit |
| 4 | KF-04 Mengelola Alat & Mengunduh QR | Tambah alat dengan ID tidak valid atau sudah dipakai | Ditolak dengan pesan validasi; alat valid tersimpan berstatus bagus | PHPUnit |
| 5 | KF-05 Mengelola Template Form & Poin Uji | Tambah template beserta poin uji, lalu hapus template | Poin uji tersimpan; saat template dihapus poin uji ikut terhapus | PHPUnit |
| 6 | KF-06 Memasang Form ke Alat | Pasang form berbeda kategori | Ditolak | PHPUnit |
| 7 | KF-06 Memasang Form ke Alat | Lepas form yang sudah memiliki riwayat terisi | Form terlepas dari alat; riwayat tertunda dihapus, riwayat terisi tetap tersimpan dengan alat "-" | PHPUnit |
| 8 | KF-07 Membuat Daftar Pemeriksaan Harian | Jalankan perintah generate | Jumlah riwayat tertunda sama dengan jumlah form terpasang | PHPUnit |
| 9 | KF-08 Melakukan Pemeriksaan Alat (scan) | Memindai QR alat yang tidak terdaftar | Kembali ke halaman Scan dengan pesan galat | Manual |
| 10 | KF-08 Melakukan Pemeriksaan Alat (isi tugas) | Simpan dengan poin kosong | Pesan "Semua poin pengecekan wajib diisi." | Manual |
| 11 | KF-08 Melakukan Pemeriksaan Alat (isi tugas) | Satu poin dijawab "Tidak" | Riwayat berstatus kurang_bagus dan status alat menjadi perlu_perbaikan | Manual |
| 12 | KNF-06 (a) Tugas sisipan (KF-08) | Tambah input jawaban[999] lewat inspect element, lalu simpan | Data tersimpan hanya untuk poin uji milik template; tugas sisipan diabaikan | Manual |
| 13 | KNF-06 (b) Poin wajib (KF-08) | Hapus salah satu jawaban lewat inspect element, lalu simpan | Ditolak dengan pesan "Semua poin pengecekan wajib diisi." | Manual |
| 14 | KF-09 Mengarsipkan Hasil Pemeriksaan | Simpan checklist | PDF tersimpan di storage/app/public/laporan-pdf dan di Google Drive | Manual |
| 15 | KF-09 Mengarsipkan Hasil Pemeriksaan | Kredensial Drive dimatikan, lalu simpan checklist | Data tetap tersimpan dan galat dicatat ke log | Manual |
| 16 | KF-10 Melihat Riwayat Pemeriksaan Pribadi | Buka Beranda setelah menyimpan checklist | Riwayat milik petugas tampil; riwayat petugas lain tidak | Manual |
| 17 | KF-11 Melihat Riwayat Pengecekan | Cari dan filter status | Hanya baris yang cocok tampil | PHPUnit |
| 18 | KF-12 Melihat Dasbor | Buka dasbor setelah pemeriksaan | Angka progres hari ini bertambah | PHPUnit/Manual |
| 19 | KNF-03 Proteksi rute per peran | Buka admin/dasbor tanpa login dan sebagai petugas; buka petugas/scan sebagai admin | Tanpa login diarahkan ke halaman login; akses lintas peran ditolak (403) | Rencana (belum dapat diuji) |
| 20 | KNF-04 Batas percobaan login | Login dengan kata sandi salah 6 kali dalam 1 menit dari IP yang sama | Percobaan ke-6 ditolak dengan pesan menunggu; setelah 1 menit dapat mencoba lagi | Rencana (belum dapat diuji) |
| 21 | KNF-05 ID ter-hash di URL | Pindai QR lalu perhatikan URL; ubah satu karakter hash | URL tidak memuat ID asli; hash yang diubah menghasilkan 404 | Rencana (belum dapat diuji) |
| 22 | KNF-06 (c) Kirim ganda | Tekan Simpan berulang kali atau kirim ulang request yang sama | Hanya satu riwayat dan satu PDF yang terbentuk | Sebagian: tombol dinonaktifkan di sisi klien (manual); pencegahan di server masih rencana |
| 23 | KNF-11 Waktu buka form | Pindai QR pada koneksi 4G lalu ukur waktu sampai form tampil | Form terbuka dalam 3 detik | Belum diukur (target) |
