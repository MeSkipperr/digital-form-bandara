# BAB II — Analisis Kebutuhan Perangkat Lunak (Analisis Konteks)

> BAB II menjawab: **"Apa yang dibutuhkan sistem?"** Kebutuhan di sini menjadi dasar semua model di BAB IV
> (Use Case → Activity → Sequence → Class) dan pengujian di BAB VI. Jangan menulis fitur yang tidak dibuat.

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
disarankan dipakai di seluruh laporan (use case UC-xx memakai nomor yang sama).

### Draf isi — Tabel ringkas

| ID | Kebutuhan Fungsional | Aktor | Deskripsi |
| --- | --- | --- | --- |
| KF-01 | Login | Admin, Petugas | Sistem mengautentikasi pengguna aktif dengan username dan kata sandi, lalu mengarahkan ke dasbor admin atau beranda petugas sesuai peran |
| KF-02 | Logout | Admin, Petugas | Sistem mengakhiri sesi pengguna |
| KF-03 | Mengelola Pengguna | Admin | Sistem dapat menambah, mengubah (termasuk reset kata sandi), menonaktifkan/mengaktifkan, mencari, dan menampilkan akun pengguna. Akun tidak dapat dihapus |
| KF-04 | Mengelola Kategori Alat | Admin | Sistem dapat menambah, mengubah, dan menghapus kategori alat; kategori yang masih dipakai harus dipindahkan ke kategori lain sebelum dihapus |
| KF-05 | Mengelola Alat | Admin | Sistem dapat menambah, menampilkan detail, mengubah, menghapus, mencari, dan memfilter alat berdasarkan kategori dan status |
| KF-06 | Mengunduh QR Alat | Admin | Sistem membuat kode QR berisi ID alat dan menyediakannya untuk diunduh (JPG) dan dicetak |
| KF-07 | Mengelola Template Form | Admin | Sistem dapat menambah, mengubah, menghapus template form per kategori beserta gambar panduan |
| KF-08 | Mengelola Tugas (Poin Uji) | Admin | Sistem dapat menambah, mengubah, menghapus poin uji di dalam template form |
| KF-09 | Memasang Form ke Alat | Admin | Sistem dapat memasang template form yang sekategori ke alat dan melepasnya selama belum memiliki riwayat terisi |
| KF-10 | Membuat Daftar Pemeriksaan Harian | Penjadwal | Setiap 00.00 WITA sistem membuat riwayat berstatus `tertunda` untuk setiap form yang terpasang pada alat |
| KF-11 | Memindai QR Alat | Petugas | Sistem membaca ID alat dari kode QR dan membuka form pemeriksaan alat tersebut |
| KF-12 | Memilih Bagian X-Ray | Petugas | Untuk alat X-Ray, sistem menampilkan pilihan bagian (atas-bawah / samping) beserta tanda "Selesai" |
| KF-13 | Mengisi Checklist Pemeriksaan | Petugas | Sistem menerima jawaban setiap poin uji (Terpenuhi/Tidak) dan catatan, menyimpan hasil, dan memperbarui status alat |
| KF-14 | Membuat & Mengarsipkan PDF Hasil | Sistem (dipicu KF-13) | Sistem membuat dokumen PDF hasil pemeriksaan, menyimpannya di server, dan mengunggahnya ke Google Drive |
| KF-15 | Melihat Riwayat Pemeriksaan Pribadi | Petugas | Sistem menampilkan riwayat pemeriksaan milik petugas yang login, dengan filter hari ini / semua |
| KF-16 | Melihat Riwayat Pengecekan | Admin | Sistem menampilkan seluruh riwayat dengan pencarian, filter kategori dan status, serta detail |
| KF-17 | Melihat Dasbor | Admin | Sistem menampilkan ringkasan status alat, jumlah form per hari (7/30 hari), progres pemeriksaan hari ini, dan pengguna aktif |

### Draf isi — Rincian input, proses, output

| ID | Input | Proses | Output |
| --- | --- | --- | --- |
| KF-01 | Username (`id`), kata sandi, ingat saya | Cari pengguna aktif, cocokkan kata sandi (HMAC-SHA256 + bcrypt), buat sesi | Dasbor admin / beranda petugas, atau pesan galat seragam |
| KF-02 | Klik logout | Hapus sesi, regenerasi token | Halaman login |
| KF-03 | Username, nama, peran, kata sandi, status aktif, kata kunci cari | Validasi (username `alpha_dash` ≤ 20, unik), hash kata sandi, simpan | Daftar pengguna terbarui |
| KF-04 | Nama kategori; kategori tujuan saat hapus | Validasi, simpan; saat hapus pindahkan alat & template ke kategori tujuan | Daftar kategori terbarui |
| KF-05 | ID alat, kategori, model, lokasi, deskripsi; kata kunci & filter | Validasi, simpan dengan status awal `bagus`; hapus tanpa menghapus riwayat terisi | Daftar/detail alat |
| KF-06 | Pilih alat | Bangkitkan QR dari ID alat (lokal, `bacon/bacon-qr-code`) | File JPG QR |
| KF-07 | Nama form, kategori, gambar panduan | Validasi, simpan gambar ke `storage/public` | Daftar template form |
| KF-08 | Nama poin uji | Validasi, simpan di bawah template | Daftar tugas pada template |
| KF-09 | Alat, template form | Cek kategori sama dan belum terpasang; cek riwayat sebelum melepas | Daftar form pada alat |
| KF-10 | Waktu (00.00 WITA) | Ambil semua `form_alat` terpasang per 500 baris, sisipkan riwayat `tertunda`, catat log | Baris `riwayat_pengecekan` berstatus `tertunda` |
| KF-11 | Gambar QR dari kamera | Ekstrak ID (ID polos atau segmen terakhir URL), cari alat dan form terpasang | Halaman pilih bagian (X-Ray), halaman form, atau pesan "alat tidak ditemukan/belum punya form" |
| KF-12 | Alat X-Ray | Tampilkan form-form alat + tanda form yang sudah selesai hari ini | Pilihan bagian |
| KF-13 | Jawaban per poin uji (wajib semua), catatan (≤ 1000 karakter) | Validasi; status hasil `kurang_bagus` bila ada satu "Tidak"; perbarui riwayat `tertunda` terbaru atau buat baru; perbarui status alat (X-Ray: gabungan hasil terakhir semua bagian) dalam satu transaksi | Riwayat tersimpan, status alat terbarui, pesan sukses |
| KF-14 | Data hasil KF-13 | Render Blade → PDF (DomPDF, A4), simpan ke `storage/app/public/laporan-pdf`, unggah ke folder Google Drive; kegagalan unggah dicatat ke log | File PDF lokal + file di Google Drive |
| KF-15 | Filter (hari ini/semua) | Ambil riwayat dengan `id_pengguna` = pengguna login dan status ≠ `tertunda` | Daftar riwayat + detail catatan |
| KF-16 | Kata kunci, kategori, status, halaman | Query + pagination | Tabel riwayat + modal detail |
| KF-17 | Periode (7/30 hari) | Hitung agregat status alat, riwayat per tanggal, riwayat hari ini, pengguna aktif | Grafik donat, grafik garis, kartu ringkasan |

### Contoh keterlacakan (taruh di akhir 2.1)

```text
KF-13 Mengisi Checklist → UC-13 Mengisi Checklist → UCD-13 → Activity Diagram Pemeriksaan
→ Sequence Diagram Simpan Checklist → Class: Pengguna, FormAlat, TemplateForm, Tugas, RiwayatPengecekan, Alat
```

### Catatan

- Jika laporan dibuat dari sudut pandang **pengguna manusia saja**, KF-10 dan KF-14 bisa ditulis sebagai fungsi
otomatis sistem (aktor "Sistem"). Tetap tuliskan karena keduanya ada di kode.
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

| ID | Kategori | Kebutuhan Nonfungsional | Cara memeriksa |
| --- | --- | --- | --- |
| KNF-01 | Keamanan | Hanya pengguna dengan akun aktif yang dapat login; kata sandi disimpan dalam bentuk hash (HMAC-SHA256 + bcrypt), tidak pernah teks asli | Coba login akun nonaktif → ditolak; cek kolom `kata_sandi_hash` |
| KNF-02 | Keamanan | Sistem membatasi akses halaman sesuai peran: halaman petugas hanya untuk pengguna login, halaman admin hanya untuk peran admin | Buka URL admin tanpa login / sebagai petugas → harus ditolak *(lihat catatan)* |
| KNF-03 | Keamanan | Pesan galat login tidak membedakan username salah, kata sandi salah, atau akun nonaktif | Uji tiga skenario, pesan sama |
| KNF-04 | Reliability | Penyimpanan hasil pemeriksaan dan pembaruan status alat terjadi dalam satu transaksi; jika gagal, tidak ada data setengah tersimpan | Uji/tinjau `DB::transaction` |
| KNF-05 | Reliability | Riwayat pemeriksaan yang sudah terisi tidak ikut terhapus ketika alat, form, atau pengguna dihapus/dinonaktifkan | Hapus alat → riwayat tetap tampil dengan "-" |
| KNF-06 | Reliability | Kegagalan unggah ke Google Drive tidak menggagalkan penyimpanan pemeriksaan; salinan PDF tetap tersimpan di server | Matikan kredensial Drive → data tetap tersimpan, error di log |
| KNF-07 | Performance | Daftar data ditampilkan per halaman (pagination) dan pembuatan tugas harian diproses bertahap (500 baris per batch) | Tinjau kode / uji dengan data besar |
| KNF-08 | Performance | Halaman form pemeriksaan terbuka ≤ 3 detik setelah QR terbaca pada koneksi 4G *(target, ukur saat pengujian)* | Ukur waktu |
| KNF-09 | Usability | Halaman petugas dirancang untuk layar HP; setiap poin uji cukup dijawab dengan satu ketukan (Terpenuhi/Tidak) dan disertai gambar panduan | Uji pada HP |
| KNF-10 | Usability | Sistem menampilkan pesan validasi yang jelas dalam Bahasa Indonesia, mis. "Semua poin pengecekan wajib diisi." | Kirim form kosong |
| KNF-11 | Compatibility | Sistem berjalan pada browser modern (Chrome, Edge, Firefox, Safari) di desktop dan Android/iOS; pemindaian QR membutuhkan izin kamera dan HTTPS | Uji lintas browser |
| KNF-12 | Maintainability | Isi checklist (form dan poin uji) dikelola sebagai data sehingga perubahan prosedur tidak memerlukan perubahan kode | Ubah poin uji → langsung tampil di form petugas |
| KNF-13 | Lingkungan | Server: PHP ≥ 8.3, Laravel 13, Composer, Node.js (build Vite), database SQLite/MySQL, Laravel Scheduler aktif (cron), kredensial Google Drive API. Klien: HP berkamera dengan internet | Daftar instalasi |

### Catatan penting (kejujuran laporan)

- **KNF-02 belum terpenuhi di kode saat ini**: grup rute `admin/`* di `routes/web.php` belum memakai middleware `auth`
maupun pengecekan peran. Pilihan: (a) perbaiki kode dulu sebelum laporan dikumpulkan, atau (b) tulis sebagai
kebutuhan dan cantumkan di saran BAB VIII. Jangan menulis "sudah terpenuhi" bila belum.
- Zona waktu aplikasi `UTC`, job dijadwalkan `Asia/Makassar`. Bila menulis KNF tentang waktu (mis. "waktu pemeriksaan
tercatat dalam WITA"), perbaiki dulu `config/app.php`.
- Pesan sukses selalu menyebut "PDF terunggah ke Drive" walaupun unggah gagal. Jika menulis KNF-06, sebaiknya pesan
ini disesuaikan.
