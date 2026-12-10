# Rangkuman Konteks — Digital Form Bandara (X-Ray Check)

> **Tujuan dokumen.** Dokumen ini adalah konteks untuk AI (dan pengembang baru) agar memahami *mengapa* aplikasi ini
> ada, *apa* yang dilakukannya, dan *keputusan desain* di baliknya, sebelum menyentuh kode. Baca dokumen ini lebih dulu,
> lalu rujuk `md/fitur/*.md` untuk detail per fitur.
>
> **Sumber dan batas keyakinan.**
> - Latar masalah: hasil diskusi dengan petugas bandara (alur lama).
> - Fitur dan aturan: disimpulkan dari `md/fitur/*.md`, yang sendiri diturunkan dari kode, `database/dummy-data.sql`, dan `docs.md`.
> - Repo tidak punya dokumen kebutuhan resmi. **Klaim soal SOP atau regulasi bandara belum terverifikasi** dan perlu dikonfirmasi ke pihak operasional.
> - Bagian "Alasan" bersifat analisis, bukan keputusan tertulis dari pemilik produk.

---

## 1. Konteks

### 1.1 Ringkasan satu paragraf
Aplikasi web Laravel (PHP 8.4) yang menggantikan **form kertas pemeriksaan harian alat screening keamanan bandara**
(X-Ray, ETD, HHMD, WTMD). Petugas memindai QR di alat dan mengisi checklist lewat HP. Admin mengelola master data dan
memantau hasil lewat panel web. Sistem menyiapkan daftar tugas harian otomatis dan memperbarui status alat dari hasil
pengecekan.

### 1.2 Masalah yang melatarbelakangi (hasil diskusi dengan petugas bandara)
1. Pengecekan peralatan keamanan dilakukan **manual**, dicatat di **formulir kertas**.
2. **Rekapitulasi tidak seragam**, sehingga data sulit ditelusuri, dibandingkan antarperiode, dan dianalisis.
3. **Tidak ada pemantauan per alat**, jadi bandara tidak punya gambaran utuh soal riwayat, kondisi, dan kebutuhan perawatan tiap perangkat.
4. Risiko tinggi: **salah catat, pemeriksaan terlewat, data hilang**.
5. Saat alat bermasalah, petugas harus **menelusuri lembar kertas** untuk tahu kapan terakhir diperiksa dan hasilnya. Lambat, dan alat tidak layak berpeluang tetap beroperasi.
6. Pimpinan **sulit mendapat laporan cepat**, sehingga perencanaan perawatan dan penggantian alat bersifat **reaktif**.

### 1.3 Aktor

| Aktor | Perangkat | Tugas |
| --- | --- | --- |
| Petugas | HP | Login, scan QR di alat, isi checklist |
| Admin | Panel web | Kelola master data, lihat riwayat, pantau dasbor |
| Sistem | Penjadwal Laravel | Buat baris tugas `tertunda` tiap tengah malam |

### 1.4 Model data

```text
kategori_alat ──< alat ──< form_alat >── template_form ──< tugas
      │                        │              │
      └────────────────────────┼──────────────┘   (template_form juga punya kategori)
                               └──< riwayat_pengecekan >── pengguna
```

| Tabel | Isi |
| --- | --- |
| `kategori_alat` | Jenis alat (X-Ray, ETD, HHMD, WTMD) |
| `alat` | Unit fisik. ID (string) dipakai sebagai isi QR dan kunci data |
| `template_form` | Satu jenis form, punya kategori dan gambar panduan |
| `tugas` | Satu poin uji dalam template form |
| `form_alat` | Pemasangan template ke alat (tabel perantara) |
| `pengguna` | Akun admin dan petugas. Kunci primer `id` = username |
| `riwayat_pengecekan` | Satu catatan hasil (atau tugas `tertunda`) per `form_alat` |

### 1.5 Prinsip desain yang berlaku lintas fitur
1. **Riwayat tidak boleh hilang.** Menghapus alat, form, atau pengguna tidak menghapus riwayat terisi. Relasi menjadi `NULL` (`nullOnDelete`) dan UI menampilkan "-".
2. **Pengguna tidak dihapus, hanya dinonaktifkan** (`aktif = false`), agar nama pengecek tetap ada.
3. **Satu template dipakai banyak alat.** Mengubah template berlaku ke semua alat yang memakainya.
4. **Status alat berasal dari hasil pengecekan**, bukan diisi manual admin.
5. **Isi QR hanya ID alat**, bukan URL, agar tidak bergantung domain.

### 1.6 Konvensi teknis penting
- Bahasa domain dan kode memakai **Bahasa Indonesia** (`Alat`, `Pengguna`, `RiwayatPengecekan`, `TemplateForm`, `Tugas`, `FormAlat`).
- Model login memakai `Pengguna` (tabel `pengguna`, kunci string), bukan `User` bawaan Laravel.
- Kata sandi: HMAC-SHA256 dengan `HASH_PASSWORD_KEY` ("pepper"), lalu bcrypt. Mengubah kunci membuat semua kata sandi lama tidak berlaku.
- Nilai status hasil: `bagus`, `kurang_bagus`, `tertunda`, `terlewati`. Status alat: `bagus`, `perlu_perbaikan`.
- Zona waktu `config/app.php` = `UTC`, sedangkan job harian dijadwalkan `Asia/Makassar` (WITA). Inkonsistensi ini diketahui (lihat bagian 7).
- Panduan proyek: ikuti `CLAUDE.md` (Laravel Boost), jalankan `vendor/bin/pint --dirty --format agent` setelah mengubah PHP, uji dengan `php artisan test --compact`.

---

## 2. Alur Lama (sebelum sistem ini)

```text
Petugas membawa form kertas
  → memeriksa alat secara fisik
  → mencentang / menulis tangan hasilnya
  → kertas diarsipkan
  → (kadang) direkap manual dengan format yang tidak seragam
  → pimpinan meminta laporan atau alat bermasalah
  → petugas membuka tumpukan kertas untuk mencari riwayat
```

### Kelemahan alur lama dan dampaknya

| Kelemahan | Dampak |
| --- | --- |
| Pencatatan di kertas | Salah tulis, rusak, atau hilang |
| Tidak ada penanda "belum diperiksa" | Pemeriksaan terlewat tidak meninggalkan jejak |
| Rekap tidak seragam | Tidak bisa dibandingkan antarperiode atau dianalisis |
| Tidak ada data per alat | Tidak ada gambaran kondisi dan kebutuhan perawatan |
| Penelusuran manual | Lambat, alat tidak layak berpeluang tetap beroperasi |
| Tidak ada laporan cepat | Perawatan dan penggantian bersifat reaktif |

---

## 3. Fitur (13 fitur)

| No | Fitur | Aktor | Ringkasan | Detail |
| --- | --- | --- | --- | --- |
| 01 | Login dan Logout | Semua | Masuk dengan username dan kata sandi, diarahkan sesuai peran. Hanya akun aktif | `md/fitur/01-login-dan-logout.md` |
| 02 | Kelola Pengguna | Admin | Tambah, ubah, nonaktifkan akun. Tidak ada hapus | `02-kelola-pengguna.md` |
| 03 | Scan QR Alat | Petugas | Pindai QR, buka form alat yang benar | `03-scan-qr-alat.md` |
| 04 | Pilih Bagian X-Ray | Petugas | X-Ray punya dua form (atas-bawah, samping), tampil badge "Selesai" | `04-pilih-bagian-xray.md` |
| 05 | Isi Checklist Pengecekan | Petugas | Jawab tiap poin (`bagus` atau `kurang_bagus`), simpan, perbarui status alat | `05-isi-checklist-pengecekan.md` |
| 06 | Kelola Alat | Admin | CRUD alat, cari, filter kategori dan status | `06-kelola-alat.md` |
| 07 | QR Alat | Admin | Unduh QR sebagai JPG untuk dicetak | `07-qr-alat.md` |
| 08 | Kelola Kategori Alat | Admin | Tambah, ubah, hapus kategori (dengan pemindahan) langsung dari dropdown | `08-kelola-kategori-alat.md` |
| 09 | Kelola Template Form dan Tugas | Admin | Susun checklist dan gambar panduan | `09-kelola-template-form-dan-tugas.md` |
| 10 | Pasang Form ke Alat | Admin | Tentukan form yang berlaku per alat (harus sekategori) | `10-pasang-form-ke-alat.md` |
| 11 | Riwayat Harian Otomatis | Sistem | Buat baris `tertunda` per `form_alat` tiap 00.00 WITA | `11-riwayat-harian-otomatis.md` |
| 12 | Riwayat Pengecekan | Admin | Arsip hanya-baca, cari dan filter, modal detail | `12-riwayat-pengecekan.md` |
| 13 | Dasbor | Admin | Donat status alat, garis form per hari, donat form hari ini, pengguna aktif | `13-dasbor.md` |

### Aturan inti yang sering dibutuhkan saat mengubah kode
- **Hanya grup `petugas/*` yang memakai middleware `auth`.** Grup `admin/*` belum (lihat bagian 7).
- Alat dianggap **X-Ray** bila nama kategorinya memuat "X-RAY" atau "XRAY", atau ID diawali `XRAY`. Logika ini diulang di tiga tempat di `PetugasController`.
- Status hasil checklist: `kurang_bagus` bila **satu saja** jawaban `kurang_bagus`, selain itu `bagus`. Status alat mengikuti: `perlu_perbaikan` bila ada temuan, selain itu `bagus`.
- Simpan checklist: cari baris `tertunda` terbaru (`latest('id')`) untuk form itu dan perbarui. Bila tidak ada, buat baris baru. Semua dalam satu transaksi.
- Form yang sudah punya riwayat terisi **tidak bisa dilepas** dari alat.
- Hanya form **sekategori** dengan alat yang boleh dipasang.
- Pemindai QR menerima ID polos atau URL (ambil segmen path terakhir sebagai ID).
- ID alat dan username dibatasi `alpha_dash` ASCII, maksimal 20 karakter.

---

## 4. Alasan Penambahan Fitur

Setiap fitur dipetakan ke masalah di bagian 1.2.

| Fitur | Masalah yang dijawab | Alasan |
| --- | --- | --- |
| 01 Login | #1, #4 | Kolom "Di Cek Oleh" terisi otomatis dari akun, sehingga akuntabilitas jelas. Dua peran butuh dua layar. Akun nonaktif tidak boleh masuk. Pesan galat sengaja seragam agar username valid tidak bisa ditebak |
| 02 Kelola Pengguna | #4 | Tidak ada pendaftaran mandiri, jadi admin membuat akun. Nonaktif menjaga nama di riwayat. Admin bisa mereset kata sandi |
| 03 Scan QR | #4, #5 | Cepat di antara puluhan alat. Mengurangi salah alat karena ID dibaca mesin. Petugas harus berada di dekat alat (bukti lemah tetapi lebih baik dari tidak ada) |
| 04 Pilih Bagian X-Ray | #4 | X-Ray punya dua sudut uji dengan gambar panduan berbeda. Badge "Selesai" memastikan keduanya dikerjakan |
| 05 Isi Checklist | #1, #4, #5 | Inti penggantian kertas. Setiap poin wajib dijawab, tidak ada form setengah terisi. Temuan gagal otomatis masuk catatan. Status alat ikut terbarui |
| 06 Kelola Alat | #3 | Alat adalah objek yang diperiksa. Tanpa master data tidak ada pemantauan per alat. Cari dan filter untuk puluhan alat |
| 07 QR Alat | #3, #4 | Jembatan alat fisik ke data. Admin mencetak sendiri tanpa layanan eksternal |
| 08 Kelola Kategori | #2 | Tiap jenis alat punya prosedur uji sendiri. Kategori memastikan form cocok dengan alat. Admin bisa menyesuaikan tanpa pengembang |
| 09 Template Form dan Tugas | #2 | Isi form berbeda per jenis alat (data contoh: X-Ray 7 test, ETD 2, HHMD 4, WTMD 8). Format seragam. Prosedur bisa berubah tanpa mengubah kode |
| 10 Pasang Form ke Alat | #2, #3 | Memisahkan "form apa yang ada" dari "form apa yang berlaku di alat ini". Dasar pembuatan tugas harian |
| 11 Riwayat Harian Otomatis | #4 | Pemeriksaan yang terlewat harus meninggalkan jejak. Baris `tertunda` membuat "belum dikerjakan" terlihat dan terhitung |
| 12 Riwayat Pengecekan | #2, #5 | Bukti pelaksanaan: siapa, kapan, alat apa, hasil apa. Menggantikan penelusuran kertas. Tetap utuh meski alat atau petugas sudah tiada |
| 13 Dasbor | #6 | Gambaran cepat kondisi alat dan progres hari ini. Membantu prioritas perawatan |

---

## 5. Fitur yang Tampak Tidak Perlu, dan Alasan Tetap Ditambahkan atau Sengaja Tidak Ditambahkan

Bagian ini menjawab pertanyaan "bukankah ini berlebihan?" supaya AI tidak menyederhanakan atau menghapusnya tanpa alasan.

### 5.1 Tampak berlebihan, tetapi dipertahankan

| Fitur | Mengapa tampak tidak perlu | Mengapa tetap perlu |
| --- | --- | --- |
| **Tabel `form_alat`** (fitur 10) | Cukup menempelkan form langsung ke alat | Satu template dipakai banyak alat dan satu alat memakai beberapa template (X-Ray punya dua). Tabel perantara juga menjadi dasar tugas harian dan penghubung ke riwayat |
| **Template form + tugas sebagai data** (fitur 09) | Checklist bisa ditulis tetap di kode | Isi form berbeda per jenis alat dan prosedur bisa berubah. Admin harus bisa mengubahnya tanpa rilis kode |
| **Kelola kategori di dalam dropdown** (fitur 08) | Kategori hanya 4 dan jarang berubah | Jenis alat baru bisa datang. Pengelolaan inline menjaga isian formulir yang sedang diketik. Penghapusan dengan pemindahan mencegah alat atau form tanpa kategori |
| **Pilih bagian X-Ray** (fitur 04) | Langkah ekstra bagi petugas | Hanya X-Ray yang punya dua form. Tanpa langkah ini salah satu bagian mudah terlewat |
| **Job harian otomatis** (fitur 11) | Riwayat bisa dibuat saat petugas menyimpan | Jika hanya dibuat saat disimpan, alat yang tidak diperiksa tidak muncul sama sekali. Ini inti penyelesaian masalah "pemeriksaan terlewat" |
| **QR berisi ID saja** (fitur 07) | Bisa berisi URL penuh agar kamera bawaan HP langsung membuka | ID polos tidak rusak bila domain pindah. Pemindai internal tetap bisa menerima URL |
| **Gambar panduan di template** (fitur 09) | Hanya hiasan | Mengurangi salah tafsir antarpetugas tentang test piece yang diuji |
| **Pencarian dan filter di Alat dan Riwayat** (fitur 06, 12) | Tabel cukup | Ada 100 alat dan ratusan catatan per periode. Tanpa filter, penelusuran hampir kembali ke cara kertas |
| **Dasbor** (fitur 13) | Riwayat sudah cukup | Pimpinan butuh jawaban satu layar, bukan membaca tabel. Ini menjawab keluhan laporan cepat |

### 5.2 Sengaja **tidak** dijadikan fitur

| Hal yang tidak ada | Alasan |
| --- | --- |
| Hapus pengguna | Merusak jejak audit. Cukup nonaktif |
| Ubah atau hapus riwayat dari UI | Riwayat adalah bukti, harus hanya-baca |
| Admin mengubah status alat manual | Status harus berasal dari hasil pengecekan agar bisa dipercaya |
| Pendaftaran mandiri | Hanya admin yang tahu siapa yang berhak memakai sistem |
| Sesi pengguna online (pernah dibuat, dihapus di commit `f0ca9be`) | Dinilai tidak perlu. "Pengguna Aktif" di dasbor berarti akun berstatus aktif |
| Layanan eksternal pembuat QR | Dibuat lokal lewat `bacon/bacon-qr-code`, tanpa ketergantungan luar |

### 5.3 Ada di kode tetapi belum berfungsi (jangan dianggap selesai)
- Status `terlewati`: ada label, warna, factory, tetapi tidak ada proses yang mengisinya.
- Input ID manual saat kamera gagal: fungsi `manualCek()` ada, elemen HTML `inputKodeManual` tidak ada.
- Catatan bebas petugas: modal dan `bukaModalCatatan()` ada, tidak ada tombol pemanggilnya.

---

## 6. Alur Baru

### 6.1 Siklus harian

```text
00.00 WITA  Sistem membuat baris riwayat_pengecekan (status = tertunda) untuk setiap form_alat yang terpasang
   ↓
Petugas     Login → scan QR di alat
   ↓
Server      Alat tidak ada / belum ada form → kembali ke scan dengan pesan
            Alat X-Ray                       → Pilih Bagian (2 form)
            Alat lain                        → langsung form pertama
   ↓
Petugas     Jawab setiap poin: Terpenuhi (bagus) / Tidak (kurang_bagus) → Simpan
   ↓
Server      Dalam satu transaksi:
              - perbarui baris tertunda terbaru (atau buat baris baru bila tidak ada)
              - isi id_pengguna, catatan (Temuan otomatis), status, dicek_pada = now()
              - perbarui status alat: perlu_perbaikan bila ada temuan, selain itu bagus
   ↓
Admin       Dasbor (ringkasan) → Riwayat (detail, cari, filter) → Detail Alat (tindak lanjut)
```

### 6.2 Alur admin (penyiapan, sekali atau sesekali)

```text
Buat kategori → buat template form + tugas (+ gambar panduan) → tambah alat → pasang form sekategori ke alat
→ unduh QR alat dan cetak → tempel di alat → (mulai tengah malam berikutnya tugas harian terbentuk)
```

### 6.3 Perbandingan alur lama dan baru

| Aspek | Lama (kertas) | Baru |
| --- | --- | --- |
| Identifikasi alat | Tulis atau pilih manual | Scan QR |
| Pengisian | Tulis atau centang di kertas | Ketuk dua pilihan di HP |
| Kelengkapan | Bisa terisi sebagian | Semua poin wajib |
| Pemeriksaan terlewat | Tidak terlihat | Terlihat sebagai `tertunda` |
| Format data | Berbeda-beda | Seragam via template |
| Mencari riwayat | Membuka tumpukan kertas | Cari dan filter |
| Kondisi alat | Tidak tercatat | Otomatis dari hasil pengecekan |
| Risiko hilang | Tinggi | Data di database, riwayat bertahan |
| Pelaporan ke pimpinan | Rekap manual | Dasbor |
| Pola perawatan | Reaktif | Lebih proaktif |

---

## 7. Celah dan Utang Teknis yang Diketahui

Prioritas dari paling mendesak. Gunakan ini sebagai peta risiko sebelum mengubah kode.

| # | Celah | Dampak | Fitur |
| --- | --- | --- | --- |
| 1 | Rute `admin/*` tanpa `auth` dan tanpa pengecekan peran | Petugas atau orang yang belum login bisa membuka URL admin | 01 |
| 2 | Baris `tertunda` hari lalu tidak pernah ditutup, `terlewati` tidak diisi | "Tertunda" di dasbor kumulatif, tabel riwayat dipenuhi baris menunggu | 11, 12, 13 |
| 3 | Jawaban per tugas tidak disimpan, hanya status gabungan dan teks temuan | Tidak bisa menganalisis butir yang sering gagal. Tidak ada versi template | 05, 09 |
| 4 | Tidak ada filter tanggal dan tidak ada ekspor (CSV atau PDF) | Perbandingan antarperiode dan laporan audit belum terpenuhi | 12 |
| 5 | Zona waktu `UTC` vs job `WITA` | Jam riwayat tampil UTC. "Hari ini" bergeser ke 08.00 WITA | 04, 11, 12, 13 |
| 6 | Job tidak idempoten (tidak ada kolom `tanggal` dan indeks unik) | Menjalankan dua kali sehari membuat baris ganda | 11 |
| 7 | Simpan checklist memakai `latest('id')` pada `tertunda` | Bisa mengisi baris milik hari lain bila ada tugas menumpuk | 05, 11 |
| 8 | Status alat ditimpa form terakhir | Pada X-Ray dua form, `bagus` form kedua bisa menimpa `perlu_perbaikan` form pertama | 05 |
| 9 | Tidak ada bukti foto. "Dokumentasi Gambar" adalah gambar panduan template | Bukti visual per pengecekan tidak ada | 05, 12 |
| 10 | Akun dinonaktifkan tidak memutus sesi berjalan. Tidak ada throttle login | Akun nonaktif masih bisa bekerja sampai sesi habis | 01, 02 |
| 11 | Input ID manual dan catatan bebas tidak berfungsi di UI | Petugas buntu bila kamera gagal. Catatan hanya "Temuan" otomatis | 03, 05 |
| 12 | Bergantung CDN (Tailwind, Font Awesome, html5-qrcode). Kamera butuh HTTPS | Tanpa internet atau HTTPS, halaman scan tidak berfungsi baik | 03 |
| 13 | Non-X-Ray dengan lebih dari satu form: hanya form pertama terjangkau | Form tambahan tidak pernah terisi | 03, 10 |
| 14 | Deteksi X-Ray bergantung nama kategori dan awalan ID | Mengganti nama kategori mematahkan deteksi | 04, 08 |
| 15 | Mengganti ID alat membuat QR lama tidak berlaku, tanpa peringatan | Label cetak harus diganti | 06, 07 |
| 16 | Tidak ada test untuk login, scan, `tampilForm`, `simpanForm` | Jalur utama petugas belum terlindungi test | 01, 03, 05 |

---

## 8. Cakupan Pemenuhan Masalah Awal

| Masalah awal | Status |
| --- | --- |
| #1 Pencatatan kertas | **Terjawab** (checklist digital, data di database) |
| #2 Rekap tidak seragam | **Sebagian** (format seragam lewat template, tetapi tanpa filter tanggal dan ekspor) |
| #3 Tidak ada pemantauan per alat | **Terjawab** (master alat, status otomatis, riwayat per alat) |
| #4 Salah catat, terlewat, hilang | **Sebagian** (wajib isi dan `tertunda` membantu, tetapi `terlewati` belum diisi dan tidak ada bukti foto) |
| #5 Penelusuran lambat | **Terjawab** (pencarian dan filter riwayat) |
| #6 Laporan cepat dan perawatan reaktif | **Sebagian** (dasbor ada, tetapi tidak ada tren per alat, ekspor, atau persentase kepatuhan) |

---

## 9. Panduan untuk AI yang Memakai Dokumen Ini

1. **Jangan** menambahkan rute hapus pengguna, edit/hapus riwayat dari UI, atau input status alat manual. Itu bertentangan dengan prinsip desain (bagian 1.5 dan 5.2).
2. Perubahan pada `tugas` atau `template_form` berdampak ke semua alat yang memakainya. Pertimbangkan dampak ke riwayat lama (tidak ada versi template).
3. Saat menyentuh waktu, ingat konflik `UTC` vs `WITA` (celah #5). Jangan mengasumsikan `now()` = WITA.
4. Saat menghapus relasi, pertahankan pola `nullOnDelete` dan jangan menghapus riwayat terisi.
5. Prioritas perbaikan yang paling sesuai tujuan produk: celah #1, #2, #3, #4, lalu #5.
6. Ikuti `CLAUDE.md`: gunakan `php artisan make:`, buat factory dan test untuk model baru, jalankan Pint, dan jangan menambah dependensi tanpa persetujuan.
7. Untuk detail per fitur (cara kerja, validasi, file terkait), buka `md/fitur/NN-*.md`. Daftar lengkap ada di `md/fitur/index.md`.
