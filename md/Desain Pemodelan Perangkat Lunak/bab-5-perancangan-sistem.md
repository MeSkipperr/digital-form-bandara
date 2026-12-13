# BAB V PERANCANGAN SISTEM

Bab ini menjelaskan rancangan sistem yang diturunkan dari kebutuhan pada BAB II dan pemodelan pada BAB IV, dengan alur Requirement, UML, Database, Arsitektur, UI/UX, dan Prototype. Seluruh rancangan menggambarkan sistem yang sama sehingga entitas, class, proses, dan halaman saling berkaitan.

## 5.1 Entity Relationship Diagram (ERD)

[Gambar 5.1 Entity Relationship Diagram — sisipkan hasil render diagram]

```mermaid
erDiagram
  KATEGORI_ALAT ||--o{ ALAT : "mengelompokkan"
  KATEGORI_ALAT ||--o{ TEMPLATE_FORM : "mengelompokkan"
  TEMPLATE_FORM ||--o{ TUGAS : "berisi"
  ALAT |o--o{ FORM_ALAT : "dipasangi"
  TEMPLATE_FORM |o--o{ FORM_ALAT : "dipakai"
  FORM_ALAT |o--o{ RIWAYAT_PENGECEKAN : "menghasilkan"
  PENGGUNA |o--o{ RIWAYAT_PENGECEKAN : "mengisi"

  KATEGORI_ALAT { bigint id PK
    varchar nama }
  ALAT { varchar id PK
    bigint id_kategori_alat FK
    enum status
    varchar model
    text deskripsi
    varchar lokasi
    timestamp dibuat_pada }
  TEMPLATE_FORM { bigint id PK
    bigint id_kategori_alat FK
    varchar path_gambar
    varchar nama }
  TUGAS { bigint id PK
    bigint id_template_form FK
    varchar nama }
  FORM_ALAT { bigint id PK
    varchar id_alat FK
    bigint id_template_form FK }
  PENGGUNA { varchar id PK
    varchar nama
    enum peran
    varchar kata_sandi_hash
    boolean aktif
    timestamp dibuat_pada }
  RIWAYAT_PENGECEKAN { bigint id PK
    bigint id_form_alat FK
    varchar id_pengguna FK
    text catatan
    enum status
    timestamp dicek_pada }
```

ERD sistem terdiri atas tujuh entitas, yaitu kategori_alat, alat, template_form, tugas, form_alat, pengguna, dan riwayat_pengecekan. Entitas form_alat adalah entitas asosiatif antara alat dan template_form dengan pasangan (id_alat, id_template_form) yang unik. Hubungan antarentitas dan kardinalitasnya dijelaskan pada Tabel 5.1.

**Tabel 5.1 Relasi dan Kardinalitas Antarentitas**

| Relasi | Kardinalitas | Arti |
| --- | --- | --- |
| Kategori Alat – Alat | 1 : N | Satu kategori memiliki banyak alat |
| Kategori Alat – Template Form | 1 : N | Satu kategori memiliki banyak template form |
| Template Form – Tugas | 1 : N | Satu template berisi banyak poin uji |
| Alat – Template Form (melalui Form Alat) | M : N | Satu alat dapat dipasangi beberapa form (X-Ray: dua form) dan satu form dapat dipakai banyak alat |
| Form Alat – Riwayat Pengecekan | 1 : N | Satu pemasangan form menghasilkan satu riwayat per hari |
| Pengguna – Riwayat Pengecekan | 1 : N (opsional) | Satu petugas mengisi banyak riwayat; riwayat tertunda belum memiliki pengisi |

Setiap entitas pada ERD berpadanan dengan satu class model dan satu tabel basis data dengan nama atribut dan kolom yang sama, seperti ditunjukkan pada Tabel 5.2.

**Tabel 5.2 Keterkaitan Entitas ERD, Class, dan Kebutuhan Fungsional**

| Entitas ERD / tabel | Class (app/Models) | Dipakai oleh KF |
| --- | --- | --- |
| pengguna | Pengguna | KF-01, KF-02, KF-08, KF-10, KF-12 |
| kategori_alat | KategoriAlat | KF-03, KF-04, KF-05, KF-11 |
| alat | Alat | KF-04, KF-06, KF-08, KF-11, KF-12 |
| template_form | TemplateForm | KF-05, KF-06, KF-08, KF-09 |
| tugas | Tugas | KF-05, KF-08 |
| form_alat | FormAlat | KF-04, KF-05, KF-06, KF-07, KF-08 |
| riwayat_pengecekan | RiwayatPengecekan | KF-07, KF-08, KF-09, KF-10, KF-11, KF-12 |

### 5.1.1 Rancangan Basis Data

Basis data terdiri atas tujuh tabel yang strukturnya ditunjukkan pada Tabel 5.3 sampai Tabel 5.9. ID alat dan ID pengguna bertipe string karena ID alat menjadi isi kode QR dan ID pengguna adalah username. Relasi ke riwayat memakai aturan ON DELETE SET NULL agar riwayat pemeriksaan tidak hilang ketika alat, form, atau pengguna dihapus. Jawaban setiap poin uji tidak disimpan di basis data; yang disimpan adalah status gabungan dan catatan, sedangkan rincian jawaban terdapat pada dokumen PDF hasil pemeriksaan (KF-09).

**Tabel 5.3 Struktur Tabel kategori_alat**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | ID kategori |
| nama | VARCHAR(100) | - | Nama kategori (X-Ray, ETD, HHMD, WTMD) |

**Tabel 5.4 Struktur Tabel alat**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | VARCHAR(20) | PK | ID alat, juga isi kode QR (huruf, angka, tanda - dan _) |
| id_kategori_alat | BIGINT UNSIGNED | FK → kategori_alat.id | Kategori alat |
| status | ENUM('bagus','perlu_perbaikan') | - | Status kelayakan, diperbarui dari hasil pemeriksaan |
| model | VARCHAR(100) NULL | - | Model atau merek alat |
| deskripsi | TEXT NULL | - | Keterangan alat |
| lokasi | VARCHAR(100) NULL | - | Lokasi penempatan alat |
| dibuat_pada | TIMESTAMP NULL | - | Waktu alat dibuat |

**Tabel 5.5 Struktur Tabel template_form**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | ID template form |
| id_kategori_alat | BIGINT UNSIGNED | FK → kategori_alat.id | Kategori alat yang boleh memakai form |
| path_gambar | VARCHAR(255) NULL | - | Lokasi file gambar panduan |
| nama | VARCHAR(100) | - | Nama form, mis. X-Ray Atas-Bawah |

**Tabel 5.6 Struktur Tabel tugas**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | ID poin uji |
| id_template_form | BIGINT UNSIGNED | FK → template_form.id | Template form induk |
| nama | VARCHAR(100) | - | Nama poin uji |

**Tabel 5.7 Struktur Tabel form_alat**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | ID pemasangan form pada alat |
| id_alat | VARCHAR(20) NULL | FK → alat.id | Alat (ON UPDATE CASCADE, ON DELETE SET NULL) |
| id_template_form | BIGINT UNSIGNED NULL | FK → template_form.id | Template form (ON DELETE SET NULL); pasangan (id_alat, id_template_form) bersifat unik |

**Tabel 5.8 Struktur Tabel pengguna**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | VARCHAR(20) | PK | Username pengguna |
| nama | VARCHAR(100) | - | Nama lengkap |
| peran | ENUM('admin','petugas') | - | Hak akses pengguna |
| kata_sandi_hash | VARCHAR(255) | - | Hash kata sandi (HMAC-SHA256 dan bcrypt) |
| aktif | BOOLEAN, default TRUE | - | Akun dapat login atau tidak |
| dibuat_pada | TIMESTAMP NULL | - | Waktu akun dibuat |

**Tabel 5.9 Struktur Tabel riwayat_pengecekan**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | ID riwayat (kode tampil CHK-YYYYMMDD-NNN) |
| id_form_alat | BIGINT UNSIGNED NULL | FK → form_alat.id | Form yang diperiksa (ON DELETE SET NULL) |
| id_pengguna | VARCHAR(20) NULL | FK → pengguna.id | Petugas pengisi (ON UPDATE CASCADE, ON DELETE SET NULL) |
| catatan | TEXT NULL | - | Catatan atau temuan petugas |
| status | ENUM('bagus','kurang_bagus','tertunda','terlewati'), default 'tertunda' | - | Hasil pemeriksaan |
| dicek_pada | TIMESTAMP NULL | - | Waktu pemeriksaan diisi |

## 5.2 Desain Arsitektur Sistem

[Gambar 5.2 Arsitektur Sistem — sisipkan hasil render diagram]

```mermaid
flowchart LR
  subgraph Klien
    HP[HP Petugas<br/>browser + kamera]
    PC[PC Admin<br/>browser]
  end
  subgraph Server["Server Aplikasi (Laravel 13, PHP 8.3+)"]
    R[Routes<br/>middleware auth pada rute petugas]
    C[Controller<br/>LoginController, Admin*, PetugasController]
    V[View Blade<br/>Tailwind CSS]
    M[Model Eloquent]
    SV[Service<br/>GoogleDriveService, DomPDF, QR]
    SCH[Penjadwal Sistem<br/>Laravel Scheduler]
    CMD[GenerateRiwayatPengecekanHarian<br/>riwayat-pengecekan:generate]
    FS[(Storage<br/>gambar panduan, PDF)]
  end
  DB[(Database<br/>SQLite / MySQL)]
  GD[(Google Drive)]
  HP -- HTTPS --> R
  PC -- HTTPS --> R
  R --> C
  C --> V
  C --> M --> DB
  C --> SV
  SV --> FS
  SV -- Drive API --> GD
  SCH -- 00.00 WITA --> CMD --> M
  V -- HTML --> HP
  V -- HTML --> PC
```

Sistem menggunakan arsitektur monolitik berbasis web dengan pola Model–View–Controller (MVC) pada framework Laravel. Pengguna mengakses sistem melalui browser: petugas melalui HP dan admin melalui komputer. Permintaan diterima oleh routes, diteruskan ke controller yang menjalankan logika bisnis, mengakses data melalui model Eloquent ke basis data, lalu mengembalikan tampilan HTML dari view Blade. Layanan pendukung meliputi DomPDF untuk membuat dokumen hasil pemeriksaan, Google Drive API untuk mengarsipkan dokumen, pustaka QR untuk membuat kode QR alat, serta Laravel Scheduler untuk membuat daftar pemeriksaan harian pukul 00.00 WITA. Penjadwal Sistem dan Google Drive pada diagram arsitektur sama dengan aktor pada BAB I.

Alasan pemilihan arsitektur ini adalah sebagai berikut.

1. Pengguna sedikit (admin dan petugas internal) dan seluruh fitur berada pada satu domain, sehingga arsitektur monolitik lebih sederhana untuk dipasang dan dirawat dibandingkan microservice.
2. Sistem tidak membutuhkan aplikasi mobile terpisah karena halaman web responsif dan kamera pada browser sudah cukup untuk memindai kode QR.
3. Pola MVC pada Laravel memisahkan data, logika, dan tampilan sehingga pekerjaan modul admin dan petugas dapat dibagi dalam tim.
4. Fitur bawaan Laravel (autentikasi, validasi, transaksi basis data, scheduler, dan storage) langsung mendukung kebutuhan fungsional dan nonfungsional.

Lapisan keamanan lanjutan, yaitu middleware peran (KNF-03), pembatas percobaan login (KNF-04), dan dekode ID ter-hash pada URL (KNF-05), dirancang sebagai tambahan pada lapisan routes dan controller, tetapi belum diimplementasikan sehingga belum digambar pada diagram arsitektur.

Teknologi yang digunakan ditunjukkan pada Tabel 5.10.

**Tabel 5.10 Teknologi yang Digunakan**

| Lapisan | Teknologi |
| --- | --- |
| Bahasa dan framework | PHP 8.3 atau lebih baru, Laravel 13 |
| Tampilan | Blade, Tailwind CSS 4 (Vite), Font Awesome |
| Basis data | SQLite (bawaan) atau MySQL |
| QR | bacon/bacon-qr-code (membuat kode QR), html5-qrcode (memindai kode QR) |
| PDF | barryvdh/laravel-dompdf |
| Arsip | Google Drive API (google/apiclient) |
| Penjadwal | Laravel Scheduler (cron) |
| Pengujian | PHPUnit 12 |

## 5.3 Rancangan Antarmuka UI/UX/Prototype

Rancangan antarmuka dibuat dalam dua bentuk, yaitu panel web berbasis sidebar untuk admin dan tampilan mobile untuk petugas. Rancangan mengikuti design system yang disusun di Figma (frame 00-design-system) dengan warna utama biru navy #1D4E89 dan teal #19A7A0, font Inter, radius sudut 12, dan grid 8 px.

### 5.3.1 Struktur/Navigasi Sistem

[Gambar 5.3 Struktur Navigasi Admin — sisipkan gambar]

```text
Login
└── [Admin] Dasbor
    ├── Alat ── Detail Alat ── Form Terpasang ── Daftar Tugas Form
    │          └── (modal) Tambah/Ubah Alat, Kelola Kategori, Unduh QR
    ├── Form ── Tugas (poin uji)
    │          └── (modal) Tambah/Ubah Template + Gambar
    ├── Pengguna ── (modal) Tambah/Ubah Pengguna
    ├── Riwayat ── (modal) Detail Riwayat
    └── Logout
```

[Gambar 5.4 Struktur Navigasi Petugas — sisipkan gambar]

```text
Login
└── [Petugas] Beranda (riwayat saya: Hari ini / Semua 30 hari terakhir)
    ├── Scan QR ── [X-Ray] Pilih Bagian ── Form Pengecekan ── (popup) Catatan
    │           └── [lainnya] Form Pengecekan
    └── Logout
```

Setelah login, admin diarahkan ke Dasbor dan dapat berpindah melalui menu Dasbor, Alat, Form, Pengguna, dan Riwayat. Dari menu Alat, admin membuka Detail Alat, lalu Form Terpasang dan Daftar Tugas Form; modal digunakan untuk tambah/ubah alat, Kelola Kategori, dan unduh QR. Menu Form membuka halaman Tugas (poin uji), sedangkan menu Pengguna dan Riwayat memakai modal untuk tambah/ubah dan detail. Petugas diarahkan ke Beranda (riwayat saya dengan filter Hari ini/Semua, filter Semua dibatasi 30 hari terakhir) dan memiliki menu Scan. Setelah QR dipindai, alat X-Ray menampilkan halaman Pilih Bagian sebelum Form Pengecekan, sedangkan alat lain langsung membuka Form Pengecekan; catatan diisi melalui popup. Menu Keluar tersedia bagi kedua aktor.

### 5.3.2 Rancangan Halaman

Rancangan halaman utama untuk setiap fungsi ditunjukkan pada Tabel 5.11. Gambar rancangan setiap halaman (Gambar 5.5 sampai Gambar 5.18) disisipkan sesuai nomor pada tabel, dan setiap halaman terkait minimal satu kebutuhan fungsional. KF-07 tidak memiliki halaman karena dijalankan oleh Penjadwal Sistem tanpa antarmuka; hasilnya terlihat pada Dasbor dan Beranda.

**Tabel 5.11 Rancangan Halaman Sistem**

| Gambar | Halaman | Pengguna | Tujuan | Komponen dan fungsi | KF |
| --- | --- | --- | --- | --- | --- |
| 5.5 | Login | Admin, Petugas | Masuk sesuai peran | Input username, kata sandi, ingat saya, tombol Masuk; tombol Keluar pada menu | KF-01 |
| 5.6 | Dasbor | Admin | Melihat ringkasan kondisi | Donat status alat, grafik form per hari (7/30 hari), donat progres hari ini, daftar pengguna aktif | KF-12 |
| 5.7 | Daftar Alat | Admin | Mengelola alat | Pencarian, filter kategori dan status, tabel, tombol Tambah, menu aksi (detail, ubah, hapus), pagination, modal Kelola Kategori | KF-04, KF-03 |
| 5.8 | Detail Alat | Admin | Melihat informasi alat dan QR | Info alat, kode QR dengan tombol unduh JPG, daftar form terpasang | KF-04 |
| 5.9 | Form pada Alat | Admin | Memasang dan melepas form | Daftar form terpasang, pilihan template sekategori, tombol Pasang/Lepas, daftar poin uji (hanya baca) | KF-06 |
| 5.10 | Template Form | Admin | Mengelola template form | Tabel template, filter kategori, modal tambah/ubah dengan unggah gambar, modal Kelola Kategori | KF-05, KF-03 |
| 5.11 | Tugas Form | Admin | Mengelola poin uji | Daftar tugas, tambah/ubah/hapus poin uji | KF-05 |
| 5.12 | Pengguna | Admin | Mengelola akun | Pencarian, tabel, modal tambah/ubah, pengaturan status aktif | KF-02 |
| 5.13 | Riwayat | Admin | Menelusuri hasil pemeriksaan | Pencarian, filter kategori dan status, badge status, modal detail | KF-11 |
| 5.14 | Beranda Petugas | Petugas | Melihat riwayat sendiri | Filter Hari ini/Semua (30 hari terakhir), kartu riwayat, detail catatan, tombol Scan | KF-10 |
| 5.15 | Scan QR | Petugas | Membaca QR alat | Tampilan kamera, pesan galat bila alat tidak ditemukan | KF-08 |
| 5.16 | Pilih Bagian X-Ray | Petugas | Memilih form X-Ray | Kartu Atas-Bawah dan Samping dengan badge Selesai | KF-08 |
| 5.17 | Form Pengecekan | Petugas | Mengisi checklist | Gambar panduan (zoom), daftar poin dengan tombol Terpenuhi/Tidak, popup catatan, tombol Simpan | KF-08 |
| 5.18 | Dokumen PDF Hasil | Keluaran sistem | Arsip hasil di server dan Google Drive | Kode laporan, data alat, petugas, waktu, tabel jawaban, catatan, gambar panduan | KF-09 |

### 5.3.3 Prototype

Prototype antarmuka dirancang di Figma dan menjadi dasar implementasi halaman Blade. Tautan prototype: [isi: tautan Figma]. Tangkapan layar prototype dan aplikasi dapat dilihat pada Lampiran.

Alur interaksi petugas: Login, Beranda, Scan QR, (untuk alat X-Ray) Pilih Bagian, Form Pengecekan, menjawab poin uji, mengisi catatan, lalu Simpan. Setelah itu sistem kembali ke Pilih Bagian dengan badge Selesai atau ke Beranda sehingga riwayat bertambah.

Alur interaksi admin: Login, Dasbor, Alat, Tambah Alat, Simpan, Detail Alat, Pasang Form, Unduh QR, lalu Riwayat dan Detail Riwayat.
