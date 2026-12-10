# BAB II — Analisis Kebutuhan Perangkat Lunak (Analisis Konteks)

> BAB II menjawab: **"Apa yang dibutuhkan sistem?"** Kebutuhan di sini diturunkan dari masalah, tujuan, ruang lingkup,
> dan aktor di BAB I, lalu menjadi dasar semua model di BAB IV (Use Case → Activity → Sequence → Class) dan pengujian
> di BAB VI. Jangan menulis fitur yang tidak dibuat.

| Bagian | Pertanyaan |
| --- | --- |
| 2.1 Kebutuhan Fungsional | Sistem harus bisa melakukan apa? |
| 2.2 Kebutuhan Nonfungsional | Sistem harus memiliki kualitas/kondisi seperti apa? |

Rubrik terkait: UTS *Kebutuhan fungsional* (20%), *Kebutuhan nonfungsional* (10%); Tugas *Analisis kebutuhan* (15%).

---

## 2.1 Kebutuhan Fungsional

### Yang diminta format

Isi minimal: daftar fungsi utama, aktor, deskripsi, **input**, **proses**, **output**. Format tabel yang disarankan:
`ID | Kebutuhan Fungsional | Aktor | Deskripsi`. Tunjukkan keterlacakan, contoh:
`KF-xx → Use Case → Activity → Sequence → Class`.

### Konteks dari sistem ini

Daftar di bawah diturunkan langsung dari `routes/web.php`, controller, dan command penjadwal. Penomoran ini
dipakai di seluruh laporan: KF-08 → UC-08 → AD-08 → SD-08 (BAB IV). **Aktor di kolom Aktor sama persis dengan 1.3**:
Admin, Petugas, Penjadwal Sistem, Google Drive.

### Draf isi — Tabel ringkas

| ID | Kebutuhan Fungsional | Aktor | Deskripsi |
| --- | --- | --- | --- |
| KF-01 | Login & Logout | Admin, Petugas | Sistem mengautentikasi pengguna aktif dengan username dan kata sandi, mengarahkan ke dasbor admin atau beranda petugas sesuai peran, dan mengakhiri sesi saat logout |
| KF-02 | Mengelola Pengguna | Admin | Sistem dapat menambah, mengubah (termasuk reset kata sandi), menonaktifkan/mengaktifkan, mencari, dan menampilkan akun pengguna. Akun tidak dapat dihapus |
| KF-03 | Mengelola Kategori Alat | Admin | Sistem dapat menambah, mengubah, dan menghapus kategori alat; kategori yang masih dipakai harus dipindahkan ke kategori lain sebelum dihapus |
| KF-04 | Mengelola Alat & Mengunduh QR | Admin | Sistem dapat menambah, menampilkan detail, mengubah, menghapus, mencari, dan memfilter alat berdasarkan kategori dan status, serta menyediakan kode QR berisi ID alat untuk diunduh (JPG) dan dicetak |
| KF-05 | Mengelola Template Form & Poin Uji | Admin | Sistem dapat menambah, mengubah, menghapus template form per kategori beserta gambar panduan, serta poin uji (tugas) di dalam setiap template |
| KF-06 | Memasang Form ke Alat | Admin | Sistem dapat memasang satu atau lebih template form yang sekategori ke alat dan melepasnya selama belum memiliki riwayat terisi |
| KF-07 | Membuat Daftar Pemeriksaan Harian | Penjadwal Sistem | Setiap 00.00 WITA sistem membuat riwayat berstatus `tertunda` untuk setiap form yang terpasang pada alat |
| KF-08 | Melakukan Pemeriksaan Alat | Petugas | Petugas memindai QR alat, memilih form (khusus X-Ray), mengisi setiap poin uji (Terpenuhi/Tidak) dan catatan; sistem menyimpan hasil dan memperbarui status alat. Setelah tersimpan, sistem menjalankan KF-09 |
| KF-09 | Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) | Google Drive (sekunder); dipicu dari KF-08 oleh Petugas | Setelah checklist tersimpan, sistem membuat dokumen PDF hasil pemeriksaan, menyimpannya di server, dan mengunggahnya ke folder Google Drive. Kegagalan unggah dicatat ke log dan tidak membatalkan data pemeriksaan |
| KF-10 | Melihat Riwayat Pemeriksaan Pribadi | Petugas | Sistem menampilkan riwayat pemeriksaan milik petugas yang login, dengan filter hari ini / semua |
| KF-11 | Melihat Riwayat Pengecekan | Admin | Sistem menampilkan seluruh riwayat dengan pencarian, filter kategori dan status, serta detail |
| KF-12 | Melihat Dasbor | Admin | Sistem menampilkan ringkasan status alat, jumlah form per hari (7/30 hari), progres pemeriksaan hari ini, dan pengguna aktif |

### Draf isi — Rincian input, proses, output

| ID | Input | Proses | Output |
| --- | --- | --- | --- |
| KF-01 | Username (`id`), kata sandi, ingat saya; klik logout | Login: cari pengguna aktif, cocokkan kata sandi (HMAC-SHA256 + bcrypt), buat sesi. Logout: hapus sesi, regenerasi token | Dasbor admin / beranda petugas, pesan galat seragam, atau halaman login setelah logout |
| KF-02 | Username, nama, peran, kata sandi, status aktif, kata kunci cari | Validasi (username `alpha_dash` ≤ 20, unik; kata sandi ≥ 8), hash kata sandi, simpan | Daftar pengguna terbarui |
| KF-03 | Nama kategori; kategori tujuan saat hapus | Validasi, simpan; saat hapus pindahkan alat & template ke kategori tujuan dalam satu transaksi | Daftar kategori terbarui |
| KF-04 | ID alat, kategori, model, lokasi, deskripsi; kata kunci & filter; pilih alat untuk QR | Validasi, simpan dengan status awal `bagus`; hapus dengan melepas form terpasang tanpa menghapus riwayat terisi; bangkitkan QR dari ID alat (lokal, `bacon/bacon-qr-code`) | Daftar/detail alat, file JPG QR |
| KF-05 | Nama form, kategori, gambar panduan; nama poin uji | Validasi, simpan gambar ke `storage/public`; simpan poin uji di bawah template | Daftar template form + daftar tugas pada template |
| KF-06 | Alat, satu atau lebih template form | Cek kategori sama dan belum terpasang; cek riwayat sebelum melepas | Daftar form pada alat |
| KF-07 | Waktu (00.00 WITA) | Ambil semua `form_alat` terpasang per 500 baris, sisipkan riwayat `tertunda`, catat log | Baris `riwayat_pengecekan` berstatus `tertunda` |
| KF-08 | Gambar QR dari kamera; pilihan form (X-Ray); jawaban per poin uji (wajib semua); catatan (≤ 1000 karakter) | 1) **Scan:** ekstrak ID (ID polos atau segmen terakhir URL), cari alat dan form terpasang. 2) **Pilih form:** alat X-Ray menampilkan daftar form + tanda form yang sudah selesai hari ini; alat lain langsung membuka form pertama. 3) **Isi tugas:** validasi; status hasil `kurang_bagus` bila ada satu "Tidak"; perbarui riwayat `tertunda` terbaru atau buat baru; perbarui status alat (X-Ray: gabungan hasil terakhir semua bagian) dalam satu transaksi. 4) Jalankan KF-09 | Riwayat tersimpan, status alat terbarui, pesan sukses; atau pesan "alat tidak ditemukan/belum punya form" |
| KF-09 | Riwayat yang baru tersimpan, data alat, template, poin uji, jawaban, catatan, petugas | Render Blade → PDF (DomPDF, A4), simpan ke `storage/app/public/laporan-pdf`, unggah ke folder Google Drive lewat `GoogleDriveService`; kegagalan unggah dicatat ke log | File PDF di server dan di Google Drive |
| KF-10 | Filter (hari ini/semua) | Ambil riwayat dengan `id_pengguna` = pengguna login dan status ≠ `tertunda` | Daftar riwayat + detail catatan |
| KF-11 | Kata kunci, kategori, status, halaman | Query + pagination | Tabel riwayat + modal detail |
| KF-12 | Periode (7/30 hari) | Hitung agregat status alat, riwayat per tanggal, riwayat hari ini, pengguna aktif | Grafik donat, grafik garis, kartu ringkasan |

### Keterlacakan KF → Use Case → Activity → Sequence → Class (taruh di akhir 2.1)

Detail dan nomor gambar ada di BAB IV 4.7. Ringkasnya:

| KF | Use Case | Activity | Sequence | Class utama |
| --- | --- | --- | --- | --- |
| KF-01 Login & Logout | UC-01 | AD-01 | SD-01 | `LoginController`, `Pengguna` |
| KF-02 Mengelola Pengguna | UC-02 | AD-02 | SD-02 | `PenggunaController`, `Pengguna` |
| KF-03 Mengelola Kategori Alat | UC-03 | AD-03 | SD-03 | `KategoriAlatController`, `KategoriAlat` |
| KF-04 Mengelola Alat & Mengunduh QR | UC-04 | AD-04 | SD-04 | `AlatController`, `Alat`, `KategoriAlat` |
| KF-05 Mengelola Template Form & Poin Uji | UC-05 | AD-05 | SD-05 | `TemplateFormController`, `TugasController`, `TemplateForm`, `Tugas` |
| KF-06 Memasang Form ke Alat | UC-06 | AD-06 | SD-06 | `FormAlatController`, `FormAlat` |
| KF-07 Membuat Daftar Pemeriksaan Harian | UC-07 | AD-07 | SD-07 | `GenerateRiwayatPengecekanHarian`, `FormAlat`, `RiwayatPengecekan` |
| KF-08 Melakukan Pemeriksaan Alat | UC-08 | AD-08 | SD-08 | `PetugasController`, `Alat`, `FormAlat`, `TemplateForm`, `Tugas`, `RiwayatPengecekan` |
| KF-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) | UC-09 | AD-09 | SD-09 | `GoogleDriveService`, `Pdf` (DomPDF), `RiwayatPengecekan` |
| KF-10 Melihat Riwayat Pemeriksaan Pribadi | UC-10 | AD-10 | SD-10 | `PetugasController`, `RiwayatPengecekan` |
| KF-11 Melihat Riwayat Pengecekan | UC-11 | AD-11 | SD-11 | `RiwayatPengecekanController`, `RiwayatPengecekan` |
| KF-12 Melihat Dasbor | UC-12 | AD-12 | SD-12 | `DasborController`, `Alat`, `RiwayatPengecekan`, `Pengguna` |

Contoh rantai penuh untuk dituliskan di laporan:

```text
KF-08 Melakukan Pemeriksaan Alat → UC-08 Melakukan Pemeriksaan Alat → AD-08 (Gambar 4.11)
→ SD-08 (Gambar 4.23) → Class: PetugasController, Alat, KategoriAlat, FormAlat, TemplateForm, Tugas, RiwayatPengecekan, Pengguna
```

### Catatan

- KF-08 dan KF-09 dipisah karena penerimanya berbeda: KF-08 dilakukan petugas, KF-09 melibatkan aktor sekunder Google
Drive. Di Use Case Diagram, UC-08 meng-`<<include>>` UC-09, jadi bagi petugas tetap satu alur (scan → alat → pilih
form → isi tugas → arsip PDF). "Memindai QR" (UC-08a) dan "Memilih Bagian Form" (UC-08b) adalah langkah dari
KF-08, bukan KF tersendiri.
- KF-07 dilakukan aktor **Penjadwal Sistem** (aktor waktu) karena prosesnya berjalan otomatis lewat Laravel Scheduler
tanpa tindakan pengguna.
- Jangan masukkan: input ID manual saat kamera gagal (fungsi JS ada, elemen input tidak ada), status `terlewati`,
ekspor CSV, notifikasi.

---

## 2.2 Kebutuhan Nonfungsional

### Yang diminta format

Kategori minimal: keamanan, performance, usability, reliability, compatibility, kebutuhan perangkat keras/lunak.
**Spesifik dan dapat diperiksa**, bukan "sistem harus bagus".

### Konteks dari sistem ini

Bukti dari kode:

- Kata sandi: HMAC-SHA256 dengan kunci `HASH_PASSWORD_KEY`, lalu bcrypt (`Pengguna::hashKataSandi`).
- Login menolak akun `aktif = false`, pesan galat seragam, sesi diregenerasi.
- Penyimpanan checklist memakai `DB::transaction`.
- Relasi riwayat memakai `nullOnDelete` sehingga riwayat tetap ada ketika alat/form/pengguna dihapus.
- Pagination di daftar pengguna, alat, form, dan riwayat; job harian memproses per 500 baris (`chunkById`).
- Halaman petugas memakai Tailwind CDN, Font Awesome CDN, `html5-qrcode` (unpkg) → butuh internet; kamera butuh HTTPS.
- Stack: PHP 8.3+, Laravel 13, Tailwind CSS 4 + Vite, DomPDF, Google API Client, database default SQLite (dapat MySQL).

### Draf isi

| ID | Kategori | Kebutuhan Nonfungsional | KF terkait | Cara memeriksa |
| --- | --- | --- | --- | --- |
| KNF-01 | Keamanan | Hanya pengguna dengan akun aktif yang dapat login; kata sandi disimpan dalam bentuk hash (HMAC-SHA256 + bcrypt), tidak pernah teks asli | KF-01, KF-02 | Coba login akun nonaktif → ditolak; cek kolom `kata_sandi_hash` |
| KNF-02 | Keamanan | Sistem membatasi akses halaman sesuai peran: halaman petugas hanya untuk pengguna login, halaman admin hanya untuk peran admin | KF-01 – KF-12 | Buka URL admin tanpa login / sebagai petugas → harus ditolak *(lihat catatan)* |
| KNF-03 | Keamanan | Pesan galat login tidak membedakan username salah, kata sandi salah, atau akun nonaktif | KF-01 | Uji tiga skenario, pesan sama |
| KNF-04 | Reliability | Penyimpanan hasil pemeriksaan dan pembaruan status alat terjadi dalam satu transaksi; jika gagal, tidak ada data setengah tersimpan | KF-08 | Uji/tinjau `DB::transaction` |
| KNF-05 | Reliability | Riwayat pemeriksaan yang sudah terisi tidak ikut terhapus ketika alat, form, atau pengguna dihapus/dinonaktifkan | KF-04, KF-05, KF-06, KF-11 | Hapus alat → riwayat tetap tampil dengan "-" |
| KNF-06 | Reliability | Kegagalan unggah ke Google Drive tidak menggagalkan penyimpanan pemeriksaan; salinan PDF tetap tersimpan di server | KF-09 | Matikan kredensial Drive → data tetap tersimpan, error di log |
| KNF-07 | Performance | Daftar data ditampilkan per halaman (pagination) dan pembuatan tugas harian diproses bertahap (500 baris per batch) | KF-02, KF-04, KF-05, KF-07, KF-11 | Tinjau kode / uji dengan data besar |
| KNF-08 | Performance | Halaman form pemeriksaan terbuka ≤ 3 detik setelah QR terbaca pada koneksi 4G *(target, ukur saat pengujian)* | KF-08 | Ukur waktu |
| KNF-09 | Usability | Halaman petugas dirancang untuk layar HP; setiap poin uji cukup dijawab dengan satu ketukan (Terpenuhi/Tidak) dan disertai gambar panduan | KF-08, KF-10 | Uji pada HP |
| KNF-10 | Usability | Sistem menampilkan pesan validasi yang jelas dalam Bahasa Indonesia, mis. "Semua poin pengecekan wajib diisi." | KF-01 – KF-08 | Kirim form kosong |
| KNF-11 | Compatibility | Sistem berjalan pada browser modern (Chrome, Edge, Firefox, Safari) di desktop dan Android/iOS; pemindaian QR membutuhkan izin kamera dan HTTPS | KF-08 | Uji lintas browser |
| KNF-12 | Maintainability | Isi checklist (form dan poin uji) dikelola sebagai data sehingga perubahan prosedur tidak memerlukan perubahan kode | KF-05, KF-06 | Ubah poin uji → langsung tampil di form petugas |
| KNF-13 | Lingkungan | Server: PHP ≥ 8.3, Laravel 13, Composer, Node.js (build Vite), database SQLite/MySQL, Laravel Scheduler aktif (cron), kredensial Google Drive API. Klien: HP berkamera dengan internet | KF-07, KF-08, KF-09 | Daftar instalasi |

### Catatan penting (kejujuran laporan)

- **KNF-02 belum terpenuhi di kode saat ini**: grup rute `admin/`* di `routes/web.php` belum memakai middleware `auth`
maupun pengecekan peran (hanya grup `petugas/*` yang memakai `auth`). Pilihan: (a) perbaiki kode dulu sebelum laporan
dikumpulkan, atau (b) tulis sebagai kebutuhan dan cantumkan di saran BAB VIII. Jangan menulis "sudah terpenuhi" bila belum.
- Zona waktu aplikasi `UTC`, job dijadwalkan `Asia/Makassar`. Bila menulis KNF tentang waktu (mis. "waktu pemeriksaan
tercatat dalam WITA"), perbaiki dulu `config/app.php`.
- Pesan sukses selalu menyebut "PDF terunggah ke Drive" walaupun unggah gagal (`PetugasController::simpanForm`). Karena
KNF-06 menyatakan kegagalan unggah tidak menggagalkan penyimpanan, sebaiknya pesan ini disesuaikan.
