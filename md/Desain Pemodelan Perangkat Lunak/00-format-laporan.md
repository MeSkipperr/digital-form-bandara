# Format Laporan — SKPL Sistem Informasi Monitoring Peralatan Keamanan Penerbangan (Digital Form Bandara)

> **Cara memakai file ini.** Ini kerangka laporan sesuai *Format laporan MK Desain PL dan Rubrik penilaian.docx* beserta
> checklist rubrik. Isi akhir laporan sudah tersedia di file per bab di bawah, dengan format yang sama seperti dokumen
> Google Docs (judul bab bernomor, tabel dan gambar bernomor). Pada file bab, setiap baris
> `[Gambar x.y ... — sisipkan diagram]` diikuti kode sumber diagram (Mermaid atau teks) untuk dibuat menjadi gambar.
> Setiap perubahan isi dilakukan di Google Docs dan file bab secara bersamaan. Halaman awal ada di
> [00-halaman-awal.md](00-halaman-awal.md); Daftar Pustaka dan Lampiran ada di akhir [bab-8-penutup.md](bab-8-penutup.md).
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
| 3 | Penjadwal Sistem (aktor waktu) | [isi] | [isi] |
| 4 | Google Drive (aktor sekunder / sistem eksternal) | [isi] | [isi] |

> [isi: penjelasan hubungan tiap aktor dengan sistem. Harus sama dengan aktor di kolom Aktor 2.1, Use Case Diagram 4.2, swimlane 4.1/4.4, dan lifeline 4.5.]

---

## BAB II ANALISIS KEBUTUHAN PERANGKAT LUNAK

> [isi: paragraf pengantar — kebutuhan diturunkan dari masalah, tujuan, lingkup, dan aktor di BAB I.]

### 2.1 Kebutuhan Fungsional

| ID | Kebutuhan Fungsional | Aktor | Deskripsi |
| --- | --- | --- | --- |
| KF-01 | Login & Logout | Admin, Petugas | [isi] |
| KF-02 | Mengelola Pengguna | Admin | [isi] |
| KF-03 | Mengelola Kategori Alat | Admin | [isi] |
| KF-04 | Mengelola Alat & Mengunduh QR | Admin | [isi] |
| KF-05 | Mengelola Template Form & Poin Uji | Admin | [isi] |
| KF-06 | Memasang Form ke Alat | Admin | [isi] |
| KF-07 | Membuat Daftar Pemeriksaan Harian | Penjadwal Sistem | [isi] |
| KF-08 | Melakukan Pemeriksaan Alat | Petugas | [isi] |
| KF-09 | Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) | Google Drive (sekunder), dipicu dari KF-08 | [isi] |
| KF-10 | Melihat Riwayat Pemeriksaan Pribadi | Petugas | [isi] |
| KF-11 | Melihat Riwayat Pengecekan | Admin | [isi] |
| KF-12 | Melihat Dasbor | Admin | [isi] |

> [isi: tabel rincian Input – Proses – Output per KF.]
>
> [isi: keterlacakan, mis. KF-08 → UC-08 → AD-08 → SD-08 → PetugasController, Alat, FormAlat, TemplateForm, Tugas, RiwayatPengecekan.]

### 2.2 Kebutuhan Nonfungsional

| ID | Kategori | Kebutuhan Nonfungsional |
| --- | --- | --- |
| KNF-01 | Keamanan | [isi] |
| KNF-02 | Keamanan | [isi] |
| KNF-03 | Keamanan (proteksi rute per peran) | [isi] |
| KNF-04 | Keamanan (batas percobaan login) | [isi] |
| KNF-05 | Keamanan (hash ID di URL) | [isi] |
| KNF-06 | Keamanan, Reliability (validasi & cegah kirim ganda checklist) | [isi] |
| KNF-07 | Reliability | [isi] |
| KNF-08 | Reliability | [isi] |
| KNF-09 | Reliability | [isi] |
| KNF-10 | Performance | [isi] |
| KNF-11 | Performance | [isi] |
| KNF-12 | Usability | [isi] |
| KNF-13 | Usability | [isi] |
| KNF-14 | Compatibility | [isi] |
| KNF-15 | Maintainability | [isi] |
| KNF-16 | Lingkungan (HW/SW) | [isi] |

> Tabel akhir memiliki kolom tambahan **KF terkait** dan **Cara Pemeriksaan**, dan KNF dikelompokkan menurut kategori.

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

#### 4.1.3 Flowmap per Aktor
> [Gambar 4.2a Flowmap Admin] [Gambar 4.2b Flowmap Petugas] [Gambar 4.2c Flowmap Penjadwal Sistem] [Gambar 4.2d Flowmap Google Drive] + [isi: penjelasan singkat alur tiap aktor.]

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

> [ulangi tabel untuk setiap use case: UC-01 s.d. UC-12.]

### 4.4 Activity Diagram
> Satu activity diagram untuk setiap use case (AD-01 s.d. AD-12), judul = nama KF.
> [Gambar 4.4 Activity Diagram Login & Logout]
> [Gambar 4.5 Activity Diagram Mengelola Pengguna]
> [Gambar 4.6 Activity Diagram Mengelola Kategori Alat]
> [Gambar 4.7 Activity Diagram Mengelola Alat & Mengunduh QR]
> [Gambar 4.8 Activity Diagram Mengelola Template Form & Poin Uji]
> [Gambar 4.9 Activity Diagram Memasang Form ke Alat]
> [Gambar 4.10 Activity Diagram Membuat Daftar Pemeriksaan Harian]
> [Gambar 4.11 Activity Diagram Melakukan Pemeriksaan Alat]
> [Gambar 4.12 Activity Diagram Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive)]
> [Gambar 4.13 Activity Diagram Melihat Riwayat Pemeriksaan Pribadi]
> [Gambar 4.14 Activity Diagram Melihat Riwayat Pengecekan]
> [Gambar 4.15 Activity Diagram Melihat Dasbor]
> [isi: penjelasan tiap diagram.]

### 4.5 Sequence Diagram
> Satu sequence diagram untuk setiap use case (SD-01 s.d. SD-12), judul = nama KF.
> [Gambar 4.16 Sequence Diagram Login & Logout]
> [Gambar 4.17 Sequence Diagram Mengelola Pengguna]
> [Gambar 4.18 Sequence Diagram Mengelola Kategori Alat]
> [Gambar 4.19 Sequence Diagram Mengelola Alat & Mengunduh QR]
> [Gambar 4.20 Sequence Diagram Mengelola Template Form & Poin Uji]
> [Gambar 4.21 Sequence Diagram Memasang Form ke Alat]
> [Gambar 4.22 Sequence Diagram Membuat Daftar Pemeriksaan Harian]
> [Gambar 4.23 Sequence Diagram Melakukan Pemeriksaan Alat]
> [Gambar 4.24 Sequence Diagram Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive)]
> [Gambar 4.25 Sequence Diagram Melihat Riwayat Pemeriksaan Pribadi]
> [Gambar 4.26 Sequence Diagram Melihat Riwayat Pengecekan]
> [Gambar 4.27 Sequence Diagram Melihat Dasbor]
> [isi: penjelasan tiap diagram.]

### 4.6 Class Diagram
> [Gambar 4.28 Class Diagram Model Data] [Gambar 4.29 Class Diagram Akses dan Pengguna (KF-01, KF-02)]
> [Gambar 4.30 Class Diagram Kategori, Alat, dan Pemasangan Form (KF-03, KF-04, KF-06)] [Gambar 4.31 Class Diagram Template Form dan Poin Uji (KF-05)]
> [Gambar 4.32 Class Diagram Pemeriksaan dan Pengarsipan (KF-07, KF-08, KF-09)] [Gambar 4.33 Class Diagram Riwayat dan Dasbor (KF-10, KF-11, KF-12)]
> + [isi: penjelasan sederhana tiap gambar: class, atribut, method, relasi, multiplicity.
> Class dan atribut disusun dari `app/Models`, `app/Http/Controllers`, `app/Console`, `app/Services`, `app/Http/Requests`.]

### 4.7 Keterlacakan Antar-Model *(opsional, sangat dianjurkan)*

| KF | Use Case | Activity | Sequence | Class |
| --- | --- | --- | --- | --- |
| KF-01 s.d. KF-12 | UC-01 s.d. UC-12 | AD-01 s.d. AD-12 | SD-01 s.d. SD-12 | [isi: class per KF, lihat bab-4 4.7] |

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
> Halaman: Login, Dasbor, Daftar Alat, Detail Alat, Kelola Form pada Alat, Daftar Task pada Alat, Template Form,
> Tugas Form, Pengguna, Riwayat, Beranda Petugas, Scan QR, Pilih Bagian, Form Pengecekan, Dokumen PDF Hasil
> (Gambar 5.5 s.d. 5.19; setiap halaman memuat kode KF dan berkas terkait). Gambar disimpan di folder ui-bab5.3.2.

#### 5.3.3 Prototype
> [isi: 5.3.3.1 tautan Figma, 5.3.3.2 tangkapan layar frame (Gambar 5.20 s.d. 5.33), 5.3.3.3 alur interaksi
> petugas & admin (Gambar 5.34 dan 5.35), 5.3.3.4 penjelasan proses interaksi (Tabel 5.16 dan 5.17).]

---

## BAB VI PENGUJIAN SISTEM

### 6.1 Gambaran Pengujian Sistem
> [isi: satu paragraf sederhana — sistem diuji setelah pengembangan selesai, fungsi utama yang diuji, cara singkat
> (PHPUnit + manual), pemanfaatan hasil untuk perbaikan. Tanpa tabel test case (sesuai Catatan template).]

---

## BAB VII INTEGRASI DAN EVALUASI HASIL SISTEM

### 7.1 Integrasi Hasil Perancangan
> [isi: rancangan (ERD, class, activity/sequence, UI) diwujudkan menjadi migration, model, controller, view.]

### 7.2 Evaluasi Konsistensi Sistem
> [isi: pemeriksaan kesesuaian fungsi, proses, data, dan antarmuka dengan kebutuhan & rancangan. Tanpa tabel
> traceability (sesuai Catatan template).]

---

## BAB VIII PENUTUP

### 8.1 Kesimpulan
> [isi: sistem yang dirancang, masalah yang diselesaikan, hasil utama, kesiapan.]

### 8.2 Saran/Pengembangan Selanjutnya
> [isi: paragraf alur Implementasi → Pengujian → Evaluasi → Pengembangan/Penyempurnaan + contoh singkat penyempurnaan.]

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
- [ ] Aktor di 1.3 = aktor di kolom Aktor 2.1 = aktor di Use Case Diagram (Admin, Petugas, Penjadwal Sistem, Google Drive).
- [ ] Setiap KF punya use case; setiap use case berasal dari KF.
- [ ] Setiap KF punya satu Activity Diagram dan satu Sequence Diagram bernomor sama (KF-08 → UC-08 → AD-08 → SD-08).
- [ ] Nama KF = nama use case = judul activity/sequence.
- [ ] Setiap class di Class Diagram dipakai minimal satu sequence diagram, dan setiap lifeline sequence ada di Class Diagram.
- [ ] Atribut class = kolom ERD = kolom tabel database (nama sama).
- [ ] Setiap halaman di 5.3.2 terkait minimal satu KF.
- [ ] Tidak ada fitur di laporan yang tidak ada di aplikasi (mis. ekspor, notifikasi, status `terlewati`).
