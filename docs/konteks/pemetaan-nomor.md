# Pemetaan Nomor Gambar, Tabel, dan KNF (lama → baru)

Dibuat oleh sesi pembaruan laporan md pada 2026-12-20. Acuan: kode = sumber kebenaran. Penomoran mengikuti susunan Google Docs sumber (opsi A untuk flowmap As-Is/To-Be sudah disetujui pengguna).

"Lama" = nomor pada `md/Desain Pemodelan Perangkat Lunak/bab-4-*.md` dan `bab-5-*.md` sebelum pembaruan. "Baru" = nomor sekarang pada md. Sesi diagram dan sesi Google Docs memakai kolom "Baru".

## 1. BAB IV: Gambar

| Lama | Baru | Judul |
| --- | --- | --- |
| 4.1 | **4.0a** | Flowmap Sistem Berjalan (As-Is), opsi A: ditempatkan di 4.1.1 |
| 4.2 | **4.0b** | Flowmap Sistem Usulan (To-Be), opsi A: ditempatkan di 4.1.2 |
| 4.2a | 4.1 | Flowmap Admin |
| 4.2b | 4.2 | Flowmap Petugas |
| 4.2c | 4.3 | Flowmap Penjadwal Sistem |
| 4.2d | 4.4 | Flowmap Google Drive |
| 4.3 | 4.5 | Use Case Diagram |
| 4.4 | 4.6 | AD-01 Login & Logout |
| 4.5 | 4.7 | AD-02 Mengelola Pengguna |
| 4.6 | 4.8 | AD-03 Mengelola Kategori Alat |
| 4.7 | 4.9 | AD-04 Mengelola Alat & Mengunduh QR |
| 4.8 | 4.10 | AD-05 Mengelola Template Form & Poin Uji |
| 4.9 | 4.11 | AD-06 Memasang Form ke Alat |
| 4.10 | 4.12 | AD-07 Membuat Daftar Pemeriksaan Harian |
| 4.11 | 4.13 | AD-08 Melakukan Pemeriksaan Alat |
| 4.12 | 4.14 | AD-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) |
| 4.13 | 4.15 | AD-10 Melihat Riwayat Pemeriksaan Pribadi |
| 4.14 | 4.16 | AD-11 Melihat Riwayat Pengecekan |
| 4.15 | 4.17 | AD-12 Melihat Dasbor |
| 4.16 | 4.18 | SD-01 Login & Logout |
| 4.17 | 4.19 | SD-02 Mengelola Pengguna |
| 4.18 | 4.20 | SD-03 Mengelola Kategori Alat |
| 4.19 | 4.21 | SD-04 Mengelola Alat & Mengunduh QR |
| 4.20 | 4.22 | SD-05 Mengelola Template Form & Poin Uji |
| 4.21 | 4.23 | SD-06 Memasang Form ke Alat |
| 4.22 | 4.24 | SD-07 Membuat Daftar Pemeriksaan Harian |
| 4.23 | **4.25** | SD-08 bagian 1: Scan QR dan Cek Alat (`prosesScan`, `cekAlat`, Pilih Bagian) |
| (baru) | **4.26** | SD-08 bagian 2: Menampilkan Form (`tampilForm`) |
| (baru) | **4.27** | SD-08 bagian 3: Menyimpan Checklist (`simpanForm`, `sinkronkanStatusBanyakForm`) |
| 4.24 | 4.28 | SD-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) |
| 4.25 | 4.29 | SD-10 Melihat Riwayat Pemeriksaan Pribadi |
| 4.26 | 4.30 | SD-11 Melihat Riwayat Pengecekan |
| 4.27 | 4.31 | SD-12 Melihat Dasbor |
| 4.28 | 4.32 | Class Diagram Model Data |
| 4.29 | 4.33 | Class Diagram Akses dan Pengguna |
| 4.30 | 4.34 | Class Diagram Kategori, Alat, dan Pemasangan Form |
| 4.31 | 4.35 | Class Diagram Template Form dan Poin Uji |
| 4.32 | 4.36 | Class Diagram Pemeriksaan dan Pengarsipan |
| 4.33 | 4.37 | Class Diagram Riwayat dan Dasbor |

Pembagian SD-08 menjadi tiga bagian dibuat oleh sesi ini (md sebelumnya satu diagram). Batas bagian ada pada judul `title` tiap blok mermaid. Sesuaikan bila Google Docs membaginya berbeda.

## 2. BAB IV: Tabel

| Lama | Baru | Judul |
| --- | --- | --- |
| 4.1 | **4.13** | Hubungan Use Case, Kebutuhan Fungsional, dan Aktor (muncul di teks sebelum Tabel 4.1) |
| 4.2 – 4.13 | 4.1 – 4.12 | Use Case Description UC-01 … UC-12 (lama − 1) |
| 4.14 | 4.14 | Konstanta dan Scope pada Class Entitas |
| 4.15 | 4.15 | Keterlacakan Antar-Model |
| 4.16 | 4.16 | Keterlacakan Aktor terhadap Use Case |

## 3. BAB V: Gambar

| Lama | Baru | Judul |
| --- | --- | --- |
| 5.1 | 5.1 | ERD |
| 5.2 | 5.2 | Arsitektur Sistem |
| 5.3 | **5.19** | Struktur Navigasi Admin |
| 5.4 | **5.20** | Struktur Navigasi Petugas |
| 5.5 | 5.3 | Halaman Login |
| 5.6 | 5.4 | Halaman Dasbor |
| 5.7 | 5.5 | Halaman Daftar Alat |
| 5.8 | 5.6 | Halaman Detail Alat |
| 5.9 | 5.7 | Halaman Kelola Form pada Alat |
| 5.10 | 5.8 | Halaman Daftar Task pada Alat |
| 5.11 | 5.9 | Halaman Template Form |
| 5.12 | 5.10 | Halaman Tugas Form |
| 5.13 | 5.11 | Halaman Pengguna |
| 5.14 | 5.12 | Halaman Riwayat |
| 5.15 | 5.13 | Halaman Beranda Petugas |
| 5.16 | 5.14 | Halaman Scan QR |
| 5.17 | 5.15 | Halaman Pilih Bagian |
| 5.18 | 5.16 | Halaman Form Pengecekan |
| 5.18 (lanjutan) | 5.17 | Popup Catatan pada Halaman Form Pengecekan |
| 5.19 | 5.18 | Dokumen PDF Hasil Pemeriksaan |
| 5.20 – 5.39 | 5.21 – 5.40 | Gambar prototype (lama + 1): kanvas admin 5.21, kanvas petugas 5.22, alur interaksi petugas 5.23, alur admin 5.24, prototype petugas 5.25–5.31, prototype admin 5.32–5.40 |

Berkas gambar fisik **tidak diganti namanya**: `ui-bab5.3.2/Gambar-5.N-….jpg|png` dan `prototype-bab5.3.3/Gambar-5.N-….png` masih memakai nomor lama pada nama berkas. Hanya keterangan (alt dan caption) pada md yang memakai nomor baru.

## 4. BAB V: Tabel

| Lama | Baru | Judul |
| --- | --- | --- |
| 5.1 | **5.8** | Relasi dan Kardinalitas Antarentitas (muncul di teks sebelum Tabel 5.1) |
| 5.2 | **5.9** | Keterkaitan Entitas ERD, Class, dan Kebutuhan Fungsional |
| 5.3 – 5.9 | 5.1 – 5.7 | Struktur tabel: kategori_alat 5.1, alat 5.2, template_form 5.3, tugas 5.4, form_alat 5.5, pengguna 5.6, riwayat_pengecekan 5.7 |
| 5.10 | 5.10 | Teknologi yang Digunakan |
| 5.11 | 5.11 | Perbedaan Menu Berdasarkan Aktor |
| 5.12 | 5.12 | Hubungan Antarhalaman |
| 5.13 (pertama) | 5.13 | Rancangan Halaman Sistem |
| 5.14 (pertama) | 5.14 | Berkas yang Berkaitan dengan Setiap Halaman |
| 5.13 (kedua, duplikat) | **5.15** | Dokumentasi Frame Prototype |
| 5.14 (kedua, duplikat) | **5.16** | Skenario Alur Prototype |
| 5.15 | 5.17 | Proses Interaksi Prototype Alur Petugas |
| 5.16 | 5.18 | Proses Interaksi Prototype Alur Admin |
| 5.17 | 5.19 | Konsistensi Prototype dengan Kebutuhan, UML, dan Sistem |

Kolom "Gambar" pada Tabel 5.13, 5.14, 5.15, 5.17, 5.18 dan kolom rujukan Gambar 4.x pada tabel prototype sudah memakai nomor baru.

## 5. BAB II: KNF (15 butir)

KNF-11 lama (halaman form terbuka dalam 3 detik) dihapus.

| Lama | Baru |
| --- | --- |
| KNF-01 … KNF-10 | tetap |
| KNF-11 (performa 3 detik) | dihapus |
| KNF-12 Usability (satu ketukan) | KNF-11 |
| KNF-13 Usability (pesan validasi) | KNF-12 |
| KNF-14 Compatibility | KNF-13 |
| KNF-15 Maintainability | KNF-14 |
| KNF-16 Lingkungan (HW/SW) | KNF-15 |

## 6. Isi diagram yang berubah (untuk sesi diagram dan Google Docs)

Sumber mermaid terbaru ada di md. Ringkasan perubahan kode → diagram:

- Flowmap Petugas (4.2), Penjadwal (4.3), Google Drive (4.4), serta To-Be (4.0b) memuat langkah tandai terlewati, penolakan scan, Pilih Bagian bila lebih dari 1 form hari ini, cabang PDF gagal, simpan `url_drive`.
- AD-01 (4.6) dan SD-01 (4.18): pembatas login `throttle:5,1` dan `RateLimiter`, middleware `CekPeran` (HTTP 403).
- AD-07 (4.12), SD-07 (4.24): `tandaiTertundaKedaluwarsa()` sebelum batch 500, `dibuat_pada`, log `jumlah_terlewati`.
- AD-08 (4.13) dan SD-08 (4.25–4.27): jadwal hari ini via `dibuat_pada`, Pilih Bagian, penolakan scan, tanpa "buat baru", cek riwayat tertunda hari ini, status alat multi-form, navigasi setelah simpan.
- AD-09 (4.14), SD-09 (4.28): cabang PDF gagal dibuat dan simpan `url_drive`.
- Class diagram 4.32 (`url_drive`, `dibuat_pada`, `urlDriveAman()`), 4.33 (`CekPeran`), 4.36 (`hitungPunyaBanyakForm`, `sinkronkanStatusBanyakForm`, `tandaiTertundaKedaluwarsa`, `awalHariBerjalan`, `ZONA_WAKTU`).
- ERD 5.1 (`url_drive`, `dibuat_pada` pada riwayat_pengecekan) dan Arsitektur 5.2 (node Middleware).

## 7. Hasil pengujian yang dipakai

`php artisan test --compact` pada 2026-12-20: **110 test lulus, 439 assertion** (ditulis di BAB III, BAB VI, Lampiran 4 di BAB VIII).

## 8. BAB I: Tabel

Subbab 1.2.2 (Ruang Lingkup Sistem) ditulis ulang dalam lima paragraf dan tabel prosesnya dihapus.

| Lama | Baru | Judul |
| --- | --- | --- |
| 1.1 | dihapus | Proses yang Ditangani Sistem |
| 1.2 | 1.1 | Pengguna/Aktor Sistem |

Rujukan "Tabel 1.2" pada kalimat pengantar subbab 1.3 sudah menjadi "Tabel 1.1". Tidak ada bab lain yang merujuk Tabel 1.1 atau 1.2.
