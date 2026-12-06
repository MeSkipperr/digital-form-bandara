# Format Laporan — SKPL Sistem Informasi Monitoring Peralatan Keamanan Penerbangan (Digital Form Bandara)

> **Cara memakai file ini.** Ini kerangka laporan sesuai *Format laporan MK Desain PL dan Rubrik penilaian.docx*.
> Setiap subbab berisi instruksi singkat dalam `> [isi: ...]` dan tautan ke file analisis bab yang berisi konteks
> dan draf isi. Ganti setiap blok `[isi: ...]` dengan tulisan akhir, lalu salin ke dokumen Word.
>
> | Bab | File analisis |
> | --- | --- |
> | BAB I | [bab-1-pendahuluan.md](bab-1-pendahuluan.md) |
> | BAB II | [bab-2-analisis-kebutuhan.md](bab-2-analisis-kebutuhan.md) |
> | BAB III | [bab-3-metodologi.md](bab-3-metodologi.md) |
> | BAB IV | [bab-4-pemodelan-proses-dan-sistem.md](bab-4-pemodelan-proses-dan-sistem.md) |
> | BAB V | [bab-5-perancangan-sistem.md](bab-5-perancangan-sistem.md) |
> | BAB VI | [bab-6-pengujian-sistem.md](bab-6-pengujian-sistem.md) |
> | BAB VII | [bab-7-integrasi-dan-evaluasi.md](bab-7-integrasi-dan-evaluasi.md) |
> | BAB VIII | [bab-8-penutup.md](bab-8-penutup.md) |

---

## Halaman Awal

- Judul: **Spesifikasi Kebutuhan Perangkat Lunak (SKPL) — Sistem Informasi Monitoring Peralatan Keamanan Penerbangan di Bandara**
- Mata kuliah: Desain dan Pemodelan Perangkat Lunak
- Nama kelompok, anggota (nama & NIM), dosen pengampu, program studi, tahun
- Kata Pengantar
- Daftar Isi, Daftar Tabel, Daftar Gambar

---

## BAB I PENDAHULUAN

### 1.1 Deskripsi dan Latar Belakang Sistem
> [isi: gambaran objek (unit keamanan bandara & alat X-Ray/ETD/HHMD/WTMD) → proses berjalan (form kertas) →
> permasalahan → dampak → alasan pengembangan → gambaran solusi (scan QR, checklist digital, tugas harian otomatis,
> PDF ke Google Drive, dasbor).]

### 1.2 Tujuan dan Ruang Lingkup Sistem
> [isi: satu paragraf pengantar.]

#### 1.2.1 Tujuan Sistem
> [isi: daftar poin bernomor dengan kata kerja (mempermudah, menyeragamkan, menyediakan, membantu, menyajikan,
> menjaga). Satu tujuan untuk satu masalah di 1.1. Tambahkan manfaat.]

#### 1.2.2 Ruang Lingkup Sistem
> [isi: proses yang ditangani, data yang dikelola, pengguna, batasan, dan yang tidak termasuk.]

### 1.3 Identifikasi Pengguna/Aktor Sistem

| No | Pengguna/Aktor | Deskripsi | Aktivitas Utama |
| --- | --- | --- | --- |
| 1 | Admin | [isi] | [isi] |
| 2 | Petugas | [isi] | [isi] |
| 3 | Penjadwal Sistem *(opsional)* | [isi] | [isi] |
| 4 | Google Drive *(opsional)* | [isi] | [isi] |

> [isi: penjelasan hubungan tiap aktor dengan sistem. Harus sama dengan aktor di Use Case Diagram 4.2.]

---

## BAB II ANALISIS KEBUTUHAN PERANGKAT LUNAK

> [isi: paragraf pengantar — kebutuhan diturunkan dari masalah, tujuan, lingkup, dan aktor di BAB I.]

### 2.1 Kebutuhan Fungsional

| ID | Kebutuhan Fungsional | Aktor | Deskripsi |
| --- | --- | --- | --- |
| KF-01 | Login | Admin, Petugas | [isi] |
| KF-02 | Logout | Admin, Petugas | [isi] |
| KF-03 | Mengelola Pengguna | Admin | [isi] |
| KF-04 | Mengelola Kategori Alat | Admin | [isi] |
| KF-05 | Mengelola Alat | Admin | [isi] |
| KF-06 | Mengunduh QR Alat | Admin | [isi] |
| KF-07 | Mengelola Template Form | Admin | [isi] |
| KF-08 | Mengelola Tugas (Poin Uji) | Admin | [isi] |
| KF-09 | Memasang Form ke Alat | Admin | [isi] |
| KF-10 | Membuat Daftar Pemeriksaan Harian | Penjadwal | [isi] |
| KF-11 | Memindai QR Alat | Petugas | [isi] |
| KF-12 | Memilih Bagian X-Ray | Petugas | [isi] |
| KF-13 | Mengisi Checklist Pemeriksaan | Petugas | [isi] |
| KF-14 | Membuat & Mengarsipkan PDF Hasil | Sistem | [isi] |
| KF-15 | Melihat Riwayat Pemeriksaan Pribadi | Petugas | [isi] |
| KF-16 | Melihat Riwayat Pengecekan | Admin | [isi] |
| KF-17 | Melihat Dasbor | Admin | [isi] |

> [isi: tabel rincian Input – Proses – Output per KF.]
>
> [isi: contoh keterlacakan, mis. KF-13 → UC-13 → AD-02 → SD-02 → class terkait.]

### 2.2 Kebutuhan Nonfungsional

| ID | Kategori | Kebutuhan Nonfungsional |
| --- | --- | --- |
| KNF-01 | Keamanan | [isi] |
| KNF-02 | Keamanan | [isi] |
| KNF-03 | Keamanan | [isi] |
| KNF-04 | Reliability | [isi] |
| KNF-05 | Reliability | [isi] |
| KNF-06 | Reliability | [isi] |
| KNF-07 | Performance | [isi] |
| KNF-08 | Performance | [isi] |
| KNF-09 | Usability | [isi] |
| KNF-10 | Usability | [isi] |
| KNF-11 | Compatibility | [isi] |
| KNF-12 | Maintainability | [isi] |
| KNF-13 | Lingkungan (HW/SW) | [isi] |

---

## BAB III METODOLOGI PENGEMBANGAN PERANGKAT LUNAK

> [isi: paragraf pengantar.]

### 3.1 Pemilihan Metodologi/SDLC
> [isi: nama metodologi (disarankan Prototype) → penjelasan singkat → tahapan → alasan yang dikaitkan dengan kondisi
> proyek (kebutuhan dari diskusi petugas, desain Figma, revisi berulang) → kesesuaian.]
>
> [Gambar 3.1 Tahapan Metode Prototype]

### 3.2 Penerapan SDLC pada Proyek

| Tahapan | Aktivitas Proyek | Output | Terkait Bab |
| --- | --- | --- | --- |
| Identifikasi Kebutuhan | [isi] | [isi] | BAB I, II |
| Perancangan Prototype | [isi] | [isi] | BAB IV, V |
| Evaluasi Pengguna | [isi] | [isi] | BAB V |
| Perbaikan | [isi] | [isi] | BAB V |
| Implementasi | [isi] | [isi] | BAB V, VII |
| Pengujian | [isi] | [isi] | BAB VI |

> [isi: paragraf penjelasan setiap tahap + bukti (screenshot Figma, contoh commit).]

---

## BAB IV PEMODELAN PROSES DAN SISTEM

> [isi: paragraf pengantar — model diturunkan dari KF dan saling konsisten.]

### 4.1 System Flowchart/Flowmap
#### 4.1.1 Flowmap Sistem Berjalan (As-Is)
> [Gambar 4.1 Flowmap Sistem Berjalan] + [isi: penjelasan & kelemahan.]

#### 4.1.2 Flowmap Sistem Usulan (To-Be)
> [Gambar 4.2 Flowmap Sistem Usulan] + [isi: penjelasan & perbaikan dibanding sistem lama.]

### 4.2 Use Case Diagram
> [Gambar 4.3 Use Case Diagram] + [isi: penjelasan aktor, use case, include/extend, system boundary.]

### 4.3 Use Case Description

| Item | Isi |
| --- | --- |
| Nama Use Case | [isi] |
| Aktor | [isi] |
| Tujuan | [isi] |
| Precondition | [isi] |
| Input | [isi] |
| Alur Utama | [isi] |
| Output | [isi] |
| Postcondition | [isi] |
| Alternative/Exception | [isi] |

> [ulangi tabel untuk setiap use case utama: UC-01, UC-03, UC-05, UC-07/08, UC-09, UC-10, UC-11/12, UC-13/14,
> UC-15, UC-16, UC-17.]

### 4.4 Activity Diagram
> [Gambar 4.4 Activity Diagram Login]
> [Gambar 4.5 Activity Diagram Pemeriksaan Alat]
> [Gambar 4.6 Activity Diagram Daftar Pemeriksaan Harian]
> [Gambar 4.7 Activity Diagram Mengelola Alat]
> [isi: penjelasan tiap diagram.]

### 4.5 Sequence Diagram
> [Gambar 4.8 Sequence Diagram Login]
> [Gambar 4.9 Sequence Diagram Scan QR & Simpan Checklist]
> [Gambar 4.10 Sequence Diagram Daftar Pemeriksaan Harian]
> [Gambar 4.11 Sequence Diagram Tambah Alat]
> [isi: penjelasan tiap diagram.]

### 4.6 Class Diagram
> [Gambar 4.12 Class Diagram] + [isi: penjelasan class, atribut, method, relasi, multiplicity.]

### 4.7 Keterlacakan Antar-Model *(opsional, sangat dianjurkan)*

| KF | Use Case | Activity | Sequence | Class |
| --- | --- | --- | --- | --- |
| [isi] | [isi] | [isi] | [isi] | [isi] |

---

## BAB V PERANCANGAN SISTEM

> [isi: paragraf pengantar.]

### 5.1 Entity Relationship Diagram (ERD)
> [Gambar 5.1 ERD] + [isi: penjelasan entitas, PK/FK, relasi & kardinalitas.]

#### 5.1.1 Rancangan Basis Data
> [isi: satu tabel struktur untuk setiap tabel: `kategori_alat`, `alat`, `template_form`, `tugas`, `form_alat`,
> `pengguna`, `riwayat_pengecekan`.]

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| [isi] | [isi] | [isi] | [isi] |

### 5.2 Desain Arsitektur Sistem
> [Gambar 5.2 Arsitektur Sistem] + [isi: jenis arsitektur (monolitik MVC Laravel), komponen, alur komunikasi,
> teknologi, alasan pemilihan.]

### 5.3 Rancangan Antarmuka UI/UX/Prototype
> [isi: pengantar + design system (warna, font) bila memakai hasil MK IMK.]

#### 5.3.1 Struktur/Navigasi Sistem
> [Gambar 5.3 Struktur Navigasi Admin] [Gambar 5.4 Struktur Navigasi Petugas] + [isi: penjelasan.]

#### 5.3.2 Rancangan Halaman
> [untuk setiap halaman: Gambar 5.x + nama halaman, pengguna, tujuan, komponen utama, fungsi tombol/menu.]
> Halaman: Login, Dasbor, Daftar Alat, Detail Alat, Form pada Alat, Template Form, Tugas Form, Pengguna, Riwayat,
> Beranda Petugas, Scan QR, Pilih Bagian X-Ray, Form Pengecekan, Dokumen PDF Hasil.

#### 5.3.3 Prototype
> [isi: link Figma, screenshot, alur interaksi petugas & admin, penjelasan.]

---

## BAB VI PENGUJIAN SISTEM

### 6.1 Gambaran Pengujian Sistem
> [isi: tujuan pengujian, fungsi yang diuji, cara (PHPUnit + manual), pemanfaatan hasil. Opsional: tabel skenario
> ringkas.]

---

## BAB VII INTEGRASI DAN EVALUASI HASIL SISTEM

### 7.1 Integrasi Hasil Perancangan
> [isi: rancangan (ERD, class, activity/sequence, UI) diwujudkan menjadi migration, model, controller, view.]

### 7.2 Evaluasi Konsistensi Sistem
> [isi: pemeriksaan kesesuaian implementasi dengan kebutuhan & rancangan + temuan singkat.]

---

## BAB VIII PENUTUP

### 8.1 Kesimpulan
> [isi: sistem yang dirancang, masalah yang diselesaikan, hasil utama, kesiapan.]

### 8.2 Saran/Pengembangan Selanjutnya
> [isi: alur Implementasi → Pengujian → Evaluasi → Penyempurnaan + daftar pengembangan.]

---

## Daftar Pustaka
> [isi: referensi SDLC/Prototype, UML, Laravel, dsb.]

## Lampiran
> [isi: screenshot aplikasi, link repositori & Figma, hasil test, dokumentasi diskusi dengan petugas.]

---

## Checklist Sebelum Dikumpulkan (dari Rubrik)

### Kuis — 10% (Analisis SDLC + Arsitektur)
- [ ] Konsep SDLC dijelaskan dengan tepat (25%)
- [ ] Metode yang dipilih relevan dengan proyek (30%)
- [ ] Alasan pemilihan logis dan berdasarkan karakteristik proyek, bukan alasan umum (20%)
- [ ] Arsitektur sesuai kebutuhan sistem (15%)
- [ ] Alasan arsitektur dijelaskan dengan jelas (10%)

### UTS — 20% (BAB I–IV)
- [ ] Masalah, tujuan, dan konteks jelas dan saling sesuai (10%)
- [ ] Batas sistem dan aktor jelas dan konsisten (10%)
- [ ] Kebutuhan fungsional lengkap, jelas, sesuai studi kasus (20%)
- [ ] Kebutuhan nonfungsional relevan, spesifik, dapat diperiksa (10%)
- [ ] Flowmap as-is & to-be jelas dan sesuai proses (10%)
- [ ] Aktor, use case, dan deskripsi konsisten (15%)
- [ ] Activity & sequence konsisten dengan use case description (10%)
- [ ] Class diagram: class, atribut, method, relasi logis (15%)

### Tugas — 30% (SKPL lengkap)
- [ ] Semua bagian laporan lengkap (15%)
- [ ] Requirement jelas, relevan, konsisten (15%)
- [ ] Seluruh model lengkap dan saling konsisten (20%)
- [ ] ERD & database sesuai kebutuhan dan class diagram (10%)
- [ ] Arsitektur sesuai kebutuhan dan teknologi yang dipakai (10%)
- [ ] UI/UX & prototype sesuai kebutuhan dan alur sistem (10%)
- [ ] Gambaran pengujian sesuai fungsi sistem (5%)
- [ ] Requirement, UML, database, arsitektur, UI/UX terintegrasi (10%)
- [ ] Dokumen sistematis, rapi, mudah dipahami; gambar & tabel bernomor (5%)

### Uji konsistensi cepat
- [ ] Aktor di 1.3 = aktor di Use Case Diagram.
- [ ] Setiap KF punya use case; setiap use case berasal dari KF.
- [ ] Nama KF = nama use case = judul activity/sequence.
- [ ] Atribut class = kolom ERD = kolom tabel database (nama sama).
- [ ] Setiap halaman di 5.3.2 terkait minimal satu KF.
- [ ] Tidak ada fitur di laporan yang tidak ada di aplikasi (mis. ekspor, notifikasi, status `terlewati`).
