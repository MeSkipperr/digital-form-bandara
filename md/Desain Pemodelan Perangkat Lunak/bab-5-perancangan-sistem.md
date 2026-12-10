# BAB V — Perancangan Sistem (Analisis Konteks)

> BAB V menjawab: **"Bagaimana sistem yang sudah dimodelkan akan dirancang?"**
> Alur: `Requirement → UML → Database → Arsitektur → UI/UX → Prototype`. Semua harus menggambarkan sistem yang sama.

| Bagian | Pertanyaan |
| --- | --- |
| 5.1 ERD | Data apa saja yang dibutuhkan dan bagaimana hubungannya? |
| 5.1.1 Rancangan Basis Data | Bagaimana data disimpan dalam tabel? |
| 5.2 Arsitektur Sistem | Bagaimana komponen disusun dan berkomunikasi? |
| 5.3 UI/UX/Prototype | Bagaimana sistem ditampilkan dan digunakan? (boleh memakai hasil MK IMK) |
| 5.3.1 Struktur/Navigasi | Bagaimana pengguna berpindah antarhalaman? |
| 5.3.2 Rancangan Halaman | Seperti apa tampilan halaman utama? |
| 5.3.3 Prototype | Bagaimana pengguna berinteraksi dengan rancangan? |

Rubrik: Tugas — Rancangan database 10%, Arsitektur 10%, UI/UX & Prototype 10%; Kuis — Pemilihan arsitektur 15%,
Alasan arsitektur 10%.

---

## 5.1 Entity Relationship Diagram (ERD)

### Yang diminta format
Entitas, atribut, PK, FK, relationship, cardinality. **Konsisten dengan Class Diagram (4.6).**

### Konteks dari sistem ini
Sumber: `database/migrations/2026_11_11_00000{1..7}_*.php`. Ada 7 entitas. Catatan khusus:
- `alat.id` dan `pengguna.id` adalah **string** (ID alat = isi QR, ID pengguna = username).
- `form_alat` adalah entitas asosiatif Alat ↔ TemplateForm dengan unik (`id_alat`, `id_template_form`).
- FK ke riwayat memakai `ON DELETE SET NULL` agar riwayat tidak hilang.

### Draf (Mermaid)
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

Penjelasan relasi yang perlu ditulis:
| Relasi | Kardinalitas | Arti |
| --- | --- | --- |
| Kategori Alat – Alat | 1 : N | Satu kategori memiliki banyak alat |
| Kategori Alat – Template Form | 1 : N | Satu kategori memiliki banyak template form |
| Template Form – Tugas | 1 : N | Satu template berisi banyak poin uji |
| Alat – Template Form (via Form Alat) | M : N | Satu alat dapat dipasangi beberapa form (X-Ray: 2), satu form dipakai banyak alat |
| Form Alat – Riwayat Pengecekan | 1 : N | Satu pemasangan menghasilkan satu riwayat per hari |
| Pengguna – Riwayat Pengecekan | 1 : N (opsional) | Satu petugas mengisi banyak riwayat; riwayat `tertunda` belum punya pengisi |

Keterkaitan dengan Class Diagram (Gambar 4.28) dan KF — satu entitas ERD = satu class model = satu tabel, dengan nama
atribut/kolom yang sama:

| Entitas ERD / tabel | Class (`app/Models`) | Dipakai oleh KF |
| --- | --- | --- |
| `pengguna` | `Pengguna` | KF-01, KF-02, KF-08, KF-10, KF-12 |
| `kategori_alat` | `KategoriAlat` | KF-03, KF-04, KF-05, KF-11 |
| `alat` | `Alat` | KF-04, KF-06, KF-08, KF-11, KF-12 |
| `template_form` | `TemplateForm` | KF-05, KF-06, KF-08, KF-09 |
| `tugas` | `Tugas` | KF-05, KF-08 |
| `form_alat` | `FormAlat` | KF-04, KF-05, KF-06, KF-07, KF-08 |
| `riwayat_pengecekan` | `RiwayatPengecekan` | KF-07, KF-08, KF-09, KF-10, KF-11, KF-12 |

---

### 5.1.1 Rancangan Basis Data

#### Yang diminta format
Per tabel: nama tabel, field, tipe data, PK/FK, keterangan.

#### Draf isi

**Tabel `kategori_alat`**
| Field | Tipe | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AI | PK | ID kategori |
| nama | VARCHAR(100) | | Nama kategori (X-Ray, ETD, HHMD, WTMD) |

**Tabel `alat`**
| Field | Tipe | Key | Keterangan |
| --- | --- | --- | --- |
| id | VARCHAR(20) | PK | ID alat, juga isi kode QR (huruf/angka/-/_) |
| id_kategori_alat | BIGINT UNSIGNED | FK → kategori_alat.id | Kategori alat |
| status | ENUM('bagus','perlu_perbaikan') | | Status kelayakan, diperbarui dari hasil pemeriksaan |
| model | VARCHAR(100) NULL | | Model/merek alat |
| deskripsi | TEXT NULL | | Keterangan |
| lokasi | VARCHAR(100) NULL | | Lokasi penempatan |
| dibuat_pada | TIMESTAMP NULL | | Waktu dibuat |

**Tabel `template_form`**
| Field | Tipe | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AI | PK | ID template |
| id_kategori_alat | BIGINT UNSIGNED | FK → kategori_alat.id | Kategori yang boleh memakai form |
| path_gambar | VARCHAR(255) NULL | | Lokasi file gambar panduan |
| nama | VARCHAR(100) | | Nama form, mis. "X-Ray Atas-Bawah" |

**Tabel `tugas`**
| Field | Tipe | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AI | PK | ID poin uji |
| id_template_form | BIGINT UNSIGNED | FK → template_form.id | Template induk |
| nama | VARCHAR(100) | | Nama poin uji |

**Tabel `form_alat`**
| Field | Tipe | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AI | PK | ID pemasangan |
| id_alat | VARCHAR(20) NULL | FK → alat.id (ON UPDATE CASCADE, ON DELETE SET NULL) | Alat |
| id_template_form | BIGINT UNSIGNED NULL | FK → template_form.id (ON DELETE SET NULL) | Template |
| | | UNIQUE(id_alat, id_template_form) | Satu template hanya sekali per alat |

**Tabel `pengguna`**
| Field | Tipe | Key | Keterangan |
| --- | --- | --- | --- |
| id | VARCHAR(20) | PK | Username |
| nama | VARCHAR(100) | | Nama lengkap |
| peran | ENUM('admin','petugas') | | Hak akses |
| kata_sandi_hash | VARCHAR(255) | | Hash kata sandi (HMAC-SHA256 + bcrypt) |
| aktif | BOOLEAN default TRUE | | Akun dapat login atau tidak |
| dibuat_pada | TIMESTAMP NULL | | Waktu dibuat |

**Tabel `riwayat_pengecekan`**
| Field | Tipe | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AI | PK | ID riwayat (kode tampil: CHK-YYYYMMDD-NNN) |
| id_form_alat | BIGINT UNSIGNED NULL | FK → form_alat.id (ON DELETE SET NULL) | Form yang diperiksa |
| id_pengguna | VARCHAR(20) NULL | FK → pengguna.id (ON UPDATE CASCADE, ON DELETE SET NULL) | Petugas pengisi |
| catatan | TEXT NULL | | Catatan/temuan petugas |
| status | ENUM('bagus','kurang_bagus','tertunda','terlewati') default 'tertunda' | | Hasil pemeriksaan |
| dicek_pada | TIMESTAMP NULL | | Waktu diisi |

#### Catatan
- Jawaban per poin uji **tidak** disimpan di database (hanya status gabungan + catatan); detail per poin ada di PDF
  (KF-09). Jelaskan ini sebagai keputusan desain atau masukkan ke saran.
- Kolom `dibuat_pada` pada `alat` dan `pengguna` terisi otomatis oleh basis data (`useCurrent`).
- Tabel bawaan Laravel (`sessions`, `cache`, `jobs`, `users`) tidak perlu dimasukkan ke ERD kecuali diminta.

---

## 5.2 Desain Arsitektur Sistem

### Yang diminta format
Jenis arsitektur, komponen utama, hubungan antarkomponen, teknologi, alur komunikasi. Tidak perlu kompleks.

### Konteks dari sistem ini
- **Monolitik berbasis web dengan pola MVC (Laravel)**, *server-side rendering* memakai Blade. Tidak ada API/SPA terpisah.
- Komponen pendukung: Laravel Scheduler (job harian), DomPDF (PDF), Google Drive API (arsip), bacon-qr-code (QR),
  html5-qrcode (pemindai kamera di browser), penyimpanan file `storage/app/public`.
- Komponen di diagram sama dengan class di Gambar 4.29: Controller (`LoginController`, `Admin\*Controller`,
  `PetugasController`), `GenerateRiwayatPengecekanHarian`, `GoogleDriveService`, dan Model di Gambar 4.28. Aktor
  Penjadwal Sistem dan Google Drive pada diagram ini sama dengan 1.3.

### Draf diagram (Gambar 5.2)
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

### Draf isi
> Sistem menggunakan arsitektur monolitik berbasis web dengan pola Model–View–Controller (MVC) pada framework Laravel.
> Pengguna mengakses sistem melalui browser: petugas melalui HP dan admin melalui komputer. Permintaan diterima oleh
> *routes* dan middleware autentikasi, diteruskan ke *controller* yang menjalankan logika bisnis, mengakses data melalui
> *model* Eloquent ke basis data, lalu mengembalikan tampilan HTML dari *view* Blade. Layanan pendukung meliputi DomPDF
> untuk membuat dokumen hasil pemeriksaan, Google Drive API untuk mengarsipkan dokumen, pustaka QR untuk membuat kode
> QR alat, serta Laravel Scheduler untuk membuat daftar pemeriksaan harian pukul 00.00 WITA.

Alasan pemilihan (untuk rubrik kuis):
1. Pengguna sedikit (admin dan petugas internal) dan semua fitur berada pada satu domain → monolit lebih sederhana
   dideploy dan dirawat daripada microservice.
2. Tidak butuh aplikasi mobile terpisah: halaman web responsif + kamera browser cukup untuk scan QR.
3. MVC Laravel memisahkan data, logika, dan tampilan sehingga tim dapat membagi pekerjaan modul admin dan petugas.
4. Fitur bawaan Laravel (autentikasi, validasi, transaksi, scheduler, storage) langsung memenuhi KF dan KNF.

Tabel teknologi:
| Lapisan | Teknologi |
| --- | --- |
| Bahasa & framework | PHP 8.3+, Laravel 13 |
| Tampilan | Blade, Tailwind CSS 4 (Vite), Font Awesome |
| Basis data | SQLite (default) / MySQL |
| QR | `bacon/bacon-qr-code` (buat), `html5-qrcode` (pindai) |
| PDF | `barryvdh/laravel-dompdf` |
| Arsip | Google Drive API (`google/apiclient`) |
| Penjadwal | Laravel Scheduler (cron) |
| Pengujian | PHPUnit 12 |

---

## 5.3 Rancangan Antarmuka UI/UX/Prototype

### Yang diminta format
Tampilan utama, navigasi, halaman per fungsi, prototype, penjelasan tiap halaman. Beri nomor gambar
(mis. *Gambar 5.5 Rancangan Halaman Login*). Boleh memakai hasil MK IMK.

### Konteks
- Design system ada di `md/design.md` (Figma "00-design-system": navy `#1D4E89` + teal `#19A7A0`, font Inter, radius 12, grid 8px).
- Admin = panel web dengan sidebar; Petugas = tampilan mobile.

### 5.3.1 Struktur/Navigasi Sistem (Gambar 5.3 Admin, Gambar 5.4 Petugas)

```text
Login
├── [Admin] Dasbor
│   ├── Alat ── Detail Alat ── Form Terpasang ── Daftar Tugas Form
│   │          └── (modal) Tambah/Ubah Alat, Kelola Kategori, Unduh QR
│   ├── Form ── Tugas (poin uji)
│   │          └── (modal) Tambah/Ubah Template + Gambar
│   ├── Pengguna ── (modal) Tambah/Ubah Pengguna
│   ├── Riwayat ── (modal) Detail Riwayat
│   └── Logout
└── [Petugas] Beranda (riwayat saya: Hari ini / Semua)
    ├── Scan QR ── [X-Ray] Pilih Bagian ── Form Pengecekan ── (popup) Catatan
    │           └── [lainnya] Form Pengecekan
    └── Logout
```

Perbedaan menu per aktor: Admin → Dasbor, Alat, Form, Pengguna, Riwayat. Petugas → Beranda, Scan.

### 5.3.2 Rancangan Halaman
Untuk setiap halaman, tempel screenshot Figma/aplikasi dan isi tabel berikut.

| Gambar | Halaman | Pengguna | Tujuan | Komponen & fungsi tombol | KF |
| --- | --- | --- | --- | --- | --- |
| 5.5 | Login | Admin, Petugas | Masuk sesuai peran | Input username, kata sandi, ingat saya, tombol Masuk; tombol Keluar di menu | KF-01 |
| 5.6 | Dasbor | Admin | Ringkasan kondisi | Donat status alat, grafik form per hari (7/30 hari), donat progres hari ini, daftar pengguna aktif | KF-12 |
| 5.7 | Daftar Alat | Admin | Mengelola alat | Pencarian, filter kategori & status, tabel, tombol Tambah, menu aksi (detail, ubah, hapus), pagination, modal Kelola Kategori | KF-04, KF-03 |
| 5.8 | Detail Alat | Admin | Melihat info & QR | Info alat, QR + tombol unduh JPG, daftar form terpasang | KF-04 |
| 5.9 | Form pada Alat (dan daftar tugas form terpasang) | Admin | Memasang/melepas form | Daftar form terpasang, pilihan template sekategori, tombol Pasang/Lepas, daftar poin uji (hanya baca) | KF-06 |
| 5.10 | Template Form | Admin | Mengelola template | Tabel template, filter kategori, modal tambah/ubah + unggah gambar, modal Kelola Kategori | KF-05, KF-03 |
| 5.11 | Tugas Form | Admin | Mengelola poin uji | Daftar tugas, tambah/ubah/hapus | KF-05 |
| 5.12 | Pengguna | Admin | Mengelola akun | Pencarian, tabel, modal tambah/ubah, toggle aktif | KF-02 |
| 5.13 | Riwayat | Admin | Menelusuri hasil | Pencarian, filter kategori & status, badge status, modal detail | KF-11 |
| 5.14 | Beranda Petugas | Petugas | Melihat riwayat sendiri | Filter Hari ini/Semua, kartu riwayat, detail catatan, tombol Scan | KF-10 |
| 5.15 | Scan QR | Petugas | Membaca QR | Tampilan kamera, pesan galat bila alat tidak ditemukan | KF-08 |
| 5.16 | Pilih Form X-Ray | Petugas | Memilih form | Kartu Atas-Bawah & Samping dengan badge "Selesai" | KF-08 |
| 5.17 | Form Pengecekan | Petugas | Mengisi checklist | Gambar panduan (zoom), daftar poin dengan tombol Terpenuhi/Tidak, popup catatan, tombol Simpan | KF-08 |
| 5.18 | Dokumen PDF Hasil | (keluaran sistem) | Arsip hasil di server dan Google Drive | Kode laporan, data alat, petugas, waktu, tabel jawaban, catatan, gambar panduan | KF-09 |

Nomor gambar halaman dimulai dari 5.5 karena Gambar 5.1–5.4 dipakai ERD, arsitektur, dan dua struktur navigasi
(5.3 Admin, 5.4 Petugas). Setiap halaman terkait minimal satu KF, dan setiap KF punya halaman: KF-07 tidak punya halaman
karena dijalankan Penjadwal Sistem tanpa antarmuka (hasilnya terlihat di Dasbor dan Beranda).

### 5.3.3 Prototype
Isi minimal: link prototype (Figma), screenshot, alur navigasi, penjelasan interaksi.

Alur yang disarankan untuk didemokan:
```text
Petugas: Login → Beranda → Scan QR → (X-Ray) Pilih Bagian → Form Pengecekan → Jawab poin → Catatan → Simpan
        → kembali ke Pilih Bagian (badge "Selesai") / Beranda (riwayat bertambah)
Admin:  Login → Dasbor → Alat → Tambah Alat → Simpan → Detail Alat → Pasang Form → Unduh QR
        → Riwayat → Detail Riwayat
```

### Catatan
- Pastikan setiap halaman di tabel memiliki KF; halaman tanpa KF berarti ada KF yang lupa ditulis (atau halaman di luar lingkup).
- Jika prototype Figma berbeda dari aplikasi jadi, sebutkan versi mana yang dipakai dan perubahan apa yang terjadi
  (ini juga bukti tahap "Perbaikan" di BAB III).
