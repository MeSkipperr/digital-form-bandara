# BAB V PERANCANGAN SISTEM

Bab ini menjelaskan rancangan sistem yang diturunkan dari kebutuhan pada BAB II dan pemodelan pada BAB IV, dengan alur Requirement, UML, Database, Arsitektur, UI/UX, dan Prototype. Seluruh rancangan menggambarkan sistem yang sama sehingga entitas, class, proses, dan halaman saling berkaitan.

## 5.1 Entity Relationship Diagram (ERD)

[Gambar 5.1 Entity Relationship Diagram: sisipkan hasil render diagram]

```mermaid
erDiagram
  kategori_alat ||--o{ alat : "mengelompokkan"
  kategori_alat ||--o{ template_form : "mengelompokkan"
  template_form ||--o{ tugas : "berisi"
  alat |o--o{ form_alat : "dipasangi"
  template_form |o--o{ form_alat : "dipakai"
  form_alat |o--o{ riwayat_pengecekan : "menghasilkan"
  pengguna |o--o{ riwayat_pengecekan : "mengisi"

  kategori_alat {
    bigint id PK
    varchar nama
  }

  alat {
    varchar id PK
    bigint id_kategori_alat FK
    enum status
    varchar model
    text deskripsi
    varchar lokasi
    timestamp dibuat_pada
  }

  template_form {
    bigint id PK
    bigint id_kategori_alat FK
    varchar path_gambar
    varchar nama
  }

  tugas {
    bigint id PK
    bigint id_template_form FK
    varchar nama
  }

  form_alat {
    bigint id PK
    varchar id_alat FK, UK
    bigint id_template_form FK, UK
  }

  pengguna {
    varchar id PK
    varchar nama
    enum peran
    varchar kata_sandi_hash
    boolean aktif
    timestamp dibuat_pada
  }

  riwayat_pengecekan {
    bigint id PK
    bigint id_form_alat FK
    varchar id_pengguna FK
    text catatan
    varchar url_drive
    enum status
    timestamp dicek_pada
    timestamp dibuat_pada
  }
```

ERD sistem cukup digambar dalam satu diagram karena seluruh data tersimpan pada satu basis data. Diagram ini memuat tujuh entitas, yaitu kategori_alat, alat, template_form, tugas, form_alat, pengguna, dan riwayat_pengecekan, dan berpadanan satu-satu dengan tujuh class entitas pada Gambar 4.32 BAB IV. Gambar 4.33 sampai Gambar 4.37 hanya memuat class controller, validasi, dan layanan per modul sehingga tidak menambah entitas dan tidak perlu ERD tersendiri.

Setiap entitas memiliki satu Primary Key (PK) bernama id: bertipe string untuk alat (isi kode QR) dan pengguna (username), serta bigint auto increment untuk lima entitas lainnya. Foreign Key (FK) ada pada tujuh kolom, yaitu alat.id_kategori_alat, template_form.id_kategori_alat, tugas.id_template_form, form_alat.id_alat, form_alat.id_template_form, riwayat_pengecekan.id_form_alat, dan riwayat_pengecekan.id_pengguna. Entitas form_alat adalah entitas asosiatif antara alat dan template_form sehingga hubungan keduanya M : N. Pasangan (id_alat, id_template_form) bersifat unik (UK) agar satu template tidak terpasang dua kali pada alat yang sama.

Notasi kardinalitas mengikuti crow's foot: garis ganda (||) berarti tepat satu, lingkaran dengan garis (|o) berarti nol atau satu, dan cabang tiga dengan lingkaran (o{) berarti nol atau banyak. Sisi |o dipakai pada FK yang boleh kosong sehingga cocok dengan multiplicity 0..1 pada Gambar 4.32. Hubungan antarentitas, kardinalitas, dan aturan hapus FK dijelaskan pada Tabel 5.8. Entitas riwayat_pengecekan memuat dua kolom penting selain hasil pemeriksaan: dibuat_pada, yang menandai hari riwayat dibuat sehingga jadwal "hari ini" dapat dihitung, dan url_drive, yang menyimpan tautan PDF hasil pemeriksaan di Google Drive.

**Tabel 5.8 Relasi dan Kardinalitas Antarentitas**

| Relasi (induk – anak) | Kolom FK | Kardinalitas | Aturan hapus | Arti |
| --- | --- | --- | --- | --- |
| kategori_alat – alat | alat.id_kategori_alat | 1 : N (wajib) | RESTRICT | Satu kategori memiliki banyak alat. Kategori yang masih dipakai tidak dapat dihapus |
| kategori_alat – template_form | template_form.id_kategori_alat | 1 : N (wajib) | RESTRICT | Satu kategori memiliki banyak template form |
| template_form – tugas | tugas.id_template_form | 1 : N (wajib) | RESTRICT | Satu template berisi banyak poin uji. Poin uji dihapus lebih dahulu oleh aplikasi saat template dihapus |
| alat – form_alat | form_alat.id_alat | 1 : N (opsional) | SET NULL | Satu alat dapat dipasangi banyak form, id_alat kosong bila form dilepas dari alat yang sudah memiliki riwayat |
| template_form – form_alat | form_alat.id_template_form | 1 : N (opsional) | SET NULL | Satu template dapat dipasang pada banyak alat |
| alat – template_form (melalui form_alat) | - | M : N | - | Satu alat dapat dipasangi beberapa form dan satu form dapat dipakai banyak alat |
| form_alat – riwayat_pengecekan | riwayat_pengecekan.id_form_alat | 1 : N (opsional) | SET NULL | Satu pemasangan form menghasilkan satu riwayat per hari. Riwayat tetap tersimpan bila form dihapus |
| pengguna – riwayat_pengecekan | riwayat_pengecekan.id_pengguna | 1 : N (opsional) | SET NULL | Satu petugas mengisi banyak riwayat. Riwayat tertunda belum memiliki pengisi |

Setiap entitas pada ERD berpadanan dengan satu class model dan satu tabel basis data dengan nama atribut dan kolom yang sama, seperti ditunjukkan pada Tabel 5.9.

**Tabel 5.9 Keterkaitan Entitas ERD, Class, dan Kebutuhan Fungsional**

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

Rancangan basis data menerjemahkan tujuh entitas pada ERD (Gambar 5.1) menjadi tujuh tabel, yang strukturnya ditunjukkan pada Tabel 5.1 sampai Tabel 5.7. Nama tabel dan nama field sama dengan nama entitas dan atribut pada ERD, atribut class pada Gambar 4.32, serta kolom pada migration. Kolom Key berisi PK (Primary Key), FK (Foreign Key) beserta tabel yang dirujuk, dan UK (Unique Key). Seluruh field dipakai oleh sistem. Keterangan setiap field menjelaskan fungsinya.

Beberapa keputusan perancangan berlaku untuk seluruh tabel:

1. ID alat dan ID pengguna bertipe string karena ID alat menjadi isi kode QR dan ID pengguna adalah username untuk login. Tabel lain memakai ID angka yang bertambah otomatis.
2. Relasi ke riwayat_pengecekan memakai aturan ON DELETE SET NULL agar riwayat pemeriksaan tidak hilang ketika alat, form, atau pengguna dihapus (KNF-08). Relasi dari alat, template_form, dan tugas ke induknya memakai RESTRICT sehingga induk yang masih dipakai tidak dapat dihapus.
3. Jawaban setiap poin uji tidak disimpan di basis data. Yang disimpan hanya status gabungan dan catatan, sedangkan rincian jawaban terdapat pada dokumen PDF hasil pemeriksaan (KF-09).

**Tabel 5.1 Struktur Tabel kategori_alat**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | Pengenal kategori. Dirujuk oleh alat dan template_form |
| nama | VARCHAR(100) | - | Nama jenis alat. Dipakai pada pilihan kategori dan filter daftar alat, template form, dan riwayat |

**Tabel 5.2 Struktur Tabel alat**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | VARCHAR(20) | PK | Kode alat yang diisi admin (huruf, angka, tanda - dan _). Menjadi isi kode QR yang dipindai petugas |
| id_kategori_alat | BIGINT UNSIGNED | FK → kategori_alat.id (RESTRICT) | Jenis alat. Menentukan template form yang boleh dipasang pada alat |
| status | ENUM('bagus','perlu_perbaikan') | - | Status kelayakan alat. Bernilai bagus saat alat dibuat, lalu diperbarui otomatis dari hasil pemeriksaan terakhir. Status ini ditampilkan pada daftar alat dan donat dasbor |
| model | VARCHAR(100) NULL | - | Model atau merek alat. Dapat dicari pada daftar alat dan riwayat |
| deskripsi | TEXT NULL | - | Keterangan tambahan tentang alat |
| lokasi | VARCHAR(100) NULL | - | Tempat alat dipasang di bandara. Dapat dicari pada daftar alat |
| dibuat_pada | TIMESTAMP NULL, default waktu saat ini | - | Waktu alat didaftarkan |

**Tabel 5.3 Struktur Tabel template_form**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | Pengenal template form |
| id_kategori_alat | BIGINT UNSIGNED | FK → kategori_alat.id (RESTRICT) | Kategori alat yang boleh memakai form. Hanya alat sekategori yang dapat dipasangi template ini |
| path_gambar | VARCHAR(255) NULL | - | Lokasi berkas gambar panduan pada storage. Ditampilkan pada Form Pengecekan dan dimuat ke dokumen PDF |
| nama | VARCHAR(100) | - | Nama form, mis. Form Pengecekan Harian. Tampil pada daftar form dan dokumen PDF |

**Tabel 5.4 Struktur Tabel tugas**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | Pengenal poin uji |
| id_template_form | BIGINT UNSIGNED | FK → template_form.id (RESTRICT) | Template form tempat poin uji berada. Poin uji dihapus lebih dahulu oleh aplikasi bila template dihapus |
| nama | VARCHAR(100) | - | Teks poin uji yang dijawab petugas dengan Terpenuhi atau Tidak pada Form Pengecekan |

**Tabel 5.5 Struktur Tabel form_alat**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | Pengenal pemasangan form pada alat. Dirujuk oleh riwayat_pengecekan |
| id_alat | VARCHAR(20) NULL | FK → alat.id (ON UPDATE CASCADE, ON DELETE SET NULL), UK bersama id_template_form | Alat yang dipasangi form. Dikosongkan bila alat dihapus atau form dilepas dari alat yang sudah memiliki riwayat terisi |
| id_template_form | BIGINT UNSIGNED NULL | FK → template_form.id (ON DELETE SET NULL), UK bersama id_alat | Template form yang dipasang. Pasangan (id_alat, id_template_form) unik agar satu template tidak terpasang dua kali pada alat yang sama |

**Tabel 5.6 Struktur Tabel pengguna**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | VARCHAR(20) | PK | Username untuk login |
| nama | VARCHAR(100) | - | Nama lengkap. Tampil pada daftar pengguna dan sebagai pengisi pada riwayat |
| peran | ENUM('admin','petugas') | - | Hak akses. Menentukan halaman yang dibuka setelah login (Dasbor untuk admin, Beranda untuk petugas) |
| kata_sandi_hash | VARCHAR(255) | - | Hash kata sandi (HMAC-SHA256 dan bcrypt). Kata sandi asli tidak pernah disimpan |
| aktif | BOOLEAN, default TRUE | - | Status akun. Akun nonaktif tidak dapat login |
| dibuat_pada | TIMESTAMP NULL, default waktu saat ini | - | Waktu akun dibuat |

**Tabel 5.7 Struktur Tabel riwayat_pengecekan**

| Field | Tipe Data | Key | Keterangan |
| --- | --- | --- | --- |
| id | BIGINT UNSIGNED AUTO_INCREMENT | PK | Pengenal riwayat. Bersama tanggal pemeriksaan membentuk kode tampil CHK-YYYYMMDD-NNN |
| id_form_alat | BIGINT UNSIGNED NULL | FK → form_alat.id (ON DELETE SET NULL) | Pemasangan form yang diperiksa, sehingga alat dan template dapat ditelusuri. Riwayat tetap ada bila form dihapus |
| id_pengguna | VARCHAR(20) NULL | FK → pengguna.id (ON UPDATE CASCADE, ON DELETE SET NULL) | Petugas yang mengisi pemeriksaan. Kosong selama riwayat masih tertunda |
| catatan | TEXT NULL | - | Catatan atau temuan petugas (maksimal 1000 karakter, wajib bila ada poin Tidak). Kosong bila tidak ada catatan |
| url_drive | VARCHAR(2048) NULL | - | Tautan PDF hasil pemeriksaan di Google Drive. Diisi PetugasController::simpanForm setelah unggah berhasil. Kosong bila unggah gagal atau belum dilakukan. Hanya tautan berskema http atau https yang ditampilkan sebagai tombol Buka Drive |
| status | ENUM('bagus','kurang_bagus','tertunda','terlewati'), default 'tertunda' | - | Hasil pemeriksaan. Dibuat tertunda oleh Penjadwal Sistem setiap hari, menjadi bagus atau kurang_bagus saat petugas menyimpan. Riwayat yang masih tertunda pada hari berikutnya ditandai terlewati oleh Penjadwal Sistem dan tidak dapat dikerjakan lagi |
| dicek_pada | TIMESTAMP NULL | - | Waktu petugas menyimpan pemeriksaan, kosong selama tertunda. Dipakai untuk mengurutkan riwayat dan menyaring Hari Ini atau 30 Hari Terakhir pada Beranda petugas |
| dibuat_pada | TIMESTAMP NULL, default waktu saat ini, berindeks | - | Waktu baris riwayat dibuat oleh Penjadwal Sistem. Dipakai untuk menentukan jadwal "hari ini": halaman petugas hanya memuat riwayat yang dibuat hari ini, dan riwayat tertunda yang dibuat sebelum hari berjalan ditandai terlewati. Baris lama mengambil nilai dicek_pada. Riwayat tertunda lama tanpa tanggal tetap kosong |

## 5.2 Desain Arsitektur Sistem

[Gambar 5.2 Arsitektur Sistem: sisipkan hasil render diagram]

```mermaid
flowchart TB
  subgraph Klien
    HP[HP Petugas<br/>browser + kamera]
    PC[PC Admin<br/>browser]
  end
  subgraph Server["Server Aplikasi (Laravel 13, PHP 8.3+)"]
    R[Routes]
    MW[Middleware<br/>auth, cek.aktif, CekPeran peran:admin / peran:petugas,<br/>throttle:5,1 pada POST /login]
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
  R --> MW --> C
  C --> V
  C --> M --> DB
  C --> SV
  SV --> FS
  SV -- Drive API --> GD
  SCH -- 00.00 WITA --> CMD --> M
  V -- HTML --> HP
  V -- HTML --> PC
```

Sistem menggunakan arsitektur monolitik berbasis web dengan pola Model–View–Controller (MVC) pada framework Laravel. Pengguna mengakses sistem melalui browser: petugas melalui HP dan admin melalui komputer. Permintaan diterima oleh routes, diperiksa middleware (autentikasi, status akun aktif, peran, dan pembatas percobaan login), lalu diteruskan ke controller yang menjalankan logika bisnis, mengakses data melalui model Eloquent ke basis data, lalu mengembalikan tampilan HTML dari view Blade. Layanan pendukung meliputi DomPDF untuk membuat dokumen hasil pemeriksaan, Google Drive API untuk mengarsipkan dokumen, pustaka QR untuk membuat kode QR alat, serta Laravel Scheduler untuk membuat daftar pemeriksaan harian pukul 00.00 WITA. Penjadwal Sistem dan Google Drive pada diagram arsitektur sama dengan aktor pada BAB I.

Alasan pemilihan arsitektur ini adalah sebagai berikut.

1. Pengguna sedikit (admin dan petugas internal) dan seluruh fitur berada pada satu domain, sehingga arsitektur monolitik lebih sederhana untuk dipasang dan dirawat dibandingkan microservice.
2. Sistem tidak membutuhkan aplikasi mobile terpisah karena halaman web responsif dan kamera pada browser sudah cukup untuk memindai kode QR.
3. Pola MVC pada Laravel memisahkan data, logika, dan tampilan sehingga pekerjaan modul admin dan petugas dapat dibagi dalam tim.
4. Fitur bawaan Laravel (autentikasi, validasi, transaksi basis data, scheduler, dan storage) langsung mendukung kebutuhan fungsional dan nonfungsional.

Lapisan keamanan lanjutan sudah diimplementasikan. Middleware CekPeran (alias peran) membatasi rute admin dan petugas berdasarkan peran (KNF-03), middleware throttle:5,1 membatasi percobaan login (KNF-04), dan ID alat serta ID form pada URL petugas berupa token terenkripsi (Crypt) yang didekripsi di PetugasController (KNF-05). Middleware peran dan pembatas login digambar sebagai lapisan Middleware pada diagram arsitektur, sedangkan dekripsi token dilakukan pada lapisan Controller.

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

Rancangan antarmuka dibuat dalam dua bentuk, yaitu panel web berbasis sidebar untuk admin dan tampilan mobile untuk petugas. Rancangan mengikuti design system yang disusun di Figma (frame 00-design-system) dengan warna utama biru navy #1D4E89 dan teal #19A7A0, font Inter, radius sudut 12, dan grid 8 px. Rancangan diturunkan dari kebutuhan fungsional (KF-01 sampai KF-12) pada BAB II, use case dan activity diagram pada BAB IV, serta tabel dan relasi pada Subbab 5.1, sehingga setiap halaman pada subbab ini dapat ditelusuri ke satu atau lebih kebutuhan fungsional.

### 5.3.1 Struktur/Navigasi Sistem

Struktur navigasi menunjukkan menu yang tersedia bagi setiap aktor dan cara pengguna berpindah dari satu halaman ke halaman lain. Struktur ini diturunkan dari use case diagram pada Gambar 4.5 dan Tabel 4.13, sehingga setiap halaman diberi label use case yang dilayaninya. Kotak bersudut menunjukkan halaman, panah tegas menunjukkan perpindahan ke halaman lain, sedangkan kotak bergaris putus-putus menunjukkan jendela atau popup yang muncul di atas halaman yang sama tanpa berpindah halaman. Belah ketupat menunjukkan pemeriksaan yang dilakukan sistem sebelum menentukan halaman tujuan. UC-07 Membuat Daftar Pemeriksaan Harian tidak memiliki halaman karena dijalankan oleh Penjadwal Sistem, tetapi hasilnya menentukan form yang dapat dibuka petugas setelah memindai QR.

[Gambar 5.19 Struktur Navigasi Admin: sisipkan gambar]

```mermaid
flowchart TD
  L["Login<br/>UC-01"]
  D["Dasbor<br/>UC-12"]
  A["Daftar Alat<br/>UC-04"]
  DA["Detail Alat<br/>UC-04 (Unduh QR)"]
  KF["Kelola Form pada Alat<br/>UC-06"]
  DT["Daftar Task pada Alat<br/>UC-06 (lihat tugas)"]
  F["Template Form<br/>UC-05"]
  TF["Tugas Form<br/>UC-05 (poin uji)"]
  P["Pengguna<br/>UC-02"]
  R["Riwayat Pengecekan<br/>UC-11"]

  L -->|"Masuk sebagai Admin"| D
  D -->|"Sidebar: Alat"| A
  D -->|"Sidebar: Form"| F
  D -->|"Sidebar: Pengguna"| P
  D -->|"Sidebar: Riwayat"| R
  D -->|"Keluar"| L

  A -->|"Detail"| DA
  DA -->|"Lihat Semua Form"| KF
  DA -->|"Detail form"| DT
  KF -->|"Lihat"| DT
  DT -->|"Kelola Task"| TF
  F -->|"Detail"| TF

  jA("jendela: Tambah, Ubah, Hapus Alat")
  jK1("jendela: Kelola Kategori<br/>UC-03 extend UC-04")
  jDA("jendela: Ubah Informasi Alat,<br/>Unduh / Cetak QR")
  jKF("jendela: Pasang Form, Lepas Form")
  jF("jendela: Tambah, Ubah, Hapus Template<br/>+ Gambar Panduan")
  jK2("jendela: Kelola Kategori<br/>UC-03 extend UC-05")
  jTF("jendela: Tambah, Ubah, Hapus Poin Uji")
  jP("jendela: Tambah, Ubah Pengguna")
  jR("jendela: Detail Riwayat Pengecekan")

  A -.- jA
  A -.- jK1
  DA -.- jDA
  KF -.- jKF
  F -.- jF
  F -.- jK2
  TF -.- jTF
  P -.- jP
  R -.- jR

  classDef halaman fill:#E8F1FB,stroke:#1D4E89,stroke-width:2px,color:#0B1F3A
  classDef jendela fill:#F4F5F7,stroke:#8A94A6,stroke-width:1px,stroke-dasharray:5 4,color:#333333
  class L,D,A,DA,KF,DT,F,TF,P,R halaman
  class jA,jK1,jDA,jKF,jF,jK2,jTF,jP,jR jendela
```

[Gambar 5.20 Struktur Navigasi Petugas: sisipkan gambar]

```mermaid
flowchart TD
  L["Login<br/>UC-01"]
  B["Beranda Petugas<br/>UC-10"]
  S["Scan QR<br/>UC-08a"]
  C{"Hasil pemeriksaan QR<br/>dan jadwal hari ini<br/>(hasil UC-07)"}
  PB["Pilih Bagian<br/>UC-08"]
  FP["Form Pengecekan<br/>UC-08"]
  AR[["Simpan dan arsipkan<br/>PDF + Google Drive<br/>UC-09"]]

  L -->|"Masuk sebagai Petugas"| B
  B -->|"Scan QR"| S
  B -->|"Keluar"| L
  S -->|"QR terbaca"| C
  C -->|"QR tidak valid, alat tidak terdaftar,<br/>belum ada jadwal, form sudah<br/>dikerjakan atau terlewati"| S
  C -->|"Satu form terjadwal"| FP
  C -->|"Lebih dari satu form terjadwal"| PB
  PB -->|"Isi Checklist"| FP
  FP -->|"Simpan Checklist, isi catatan, Kirim"| AR
  AR -->|"Alat dengan satu form"| B
  AR -->|"Alat dengan lebih dari satu form"| PB

  jB("jendela: Detail Riwayat<br/>filter Hari Ini / 30 Hari Terakhir")
  pC("popup: Catatan")

  B -.- jB
  FP -.- pC

  classDef halaman fill:#E8F1FB,stroke:#1D4E89,stroke-width:2px,color:#0B1F3A
  classDef jendela fill:#F4F5F7,stroke:#8A94A6,stroke-width:1px,stroke-dasharray:5 4,color:#333333
  classDef proses fill:#E6F6F5,stroke:#19A7A0,stroke-width:2px,color:#0B1F3A
  class L,B,S,PB,FP halaman
  class jB,pC jendela
  class C,AR proses
```

Setelah login (UC-01), admin diarahkan ke Dasbor (UC-12) dan berpindah halaman melalui sidebar yang berisi menu Dasbor, Alat, Form, Pengguna, dan Riwayat. Sidebar tampil di semua halaman admin, sehingga setiap menu dan tombol Keluar dapat dibuka dari halaman mana pun. Menu Alat membuka Daftar Alat (UC-04), lalu Detail Alat untuk mengubah informasi alat dan mengunduh kode QR. Dari Detail Alat, admin membuka Kelola Form pada Alat untuk memasang dan melepas form (UC-06), kemudian Daftar Task pada Alat untuk melihat poin uji form yang terpasang. Tombol Kelola Task pada halaman tersebut membuka halaman Tugas Form, yaitu halaman yang sama dengan yang dibuka melalui tombol Detail pada menu Form (UC-05). Jendela Kelola Kategori (UC-03) tersedia pada halaman Daftar Alat dan Template Form, sesuai relasi extend UC-03 terhadap UC-04 dan UC-05. Menu Pengguna (UC-02) memakai jendela untuk tambah dan ubah akun, sedangkan menu Riwayat (UC-11) memakai jendela untuk detail riwayat pengecekan.

Petugas diarahkan ke Beranda yang menampilkan riwayat pemeriksaan miliknya dengan filter Hari Ini dan 30 Hari Terakhir (UC-10). Pemeriksaan alat (UC-08) dimulai dari tombol Scan QR (UC-08a). Setelah QR terbaca, sistem memeriksa format kode, keberadaan alat, dan daftar pemeriksaan hari ini yang dibuat Penjadwal Sistem (UC-07). Bila alat tidak terdaftar, belum memiliki jadwal hari ini, atau form-nya sudah dikerjakan atau terlewati, petugas dikembalikan ke halaman Scan QR beserta pesan galat. Alat dengan satu form terjadwal langsung membuka Form Pengecekan, sedangkan alat dengan lebih dari satu form membuka halaman Pilih Bagian lebih dahulu. Catatan diisi melalui popup setelah semua poin uji dijawab. Setelah petugas menekan Kirim, sistem menyimpan checklist dan menjalankan UC-09 untuk membuat PDF dan mengunggahnya ke Google Drive tanpa halaman tersendiri. Petugas kemudian kembali ke Beranda, atau ke Pilih Bagian bila alat masih memiliki form lain hari ini. Tombol Keluar tersedia bagi kedua aktor.

Perbedaan menu berdasarkan aktor ditunjukkan pada Tabel 5.11.

**Tabel 5.11 Perbedaan Menu Berdasarkan Aktor**

| Menu / halaman | Admin | Petugas | Use case | Keterangan |
| --- | --- | --- | --- | --- |
| Login dan Keluar | Ya | Ya | UC-01 | Satu halaman login untuk kedua aktor. Halaman tujuan ditentukan oleh peran |
| Dasbor | Ya | - | UC-12 | Ringkasan status alat, form per hari, progres hari ini, dan pengguna aktif |
| Alat (daftar dan detail) | Ya | - | UC-04, UC-03 | Mengelola alat, kategori, dan kode QR |
| Form pada alat (kelola form dan daftar task) | Ya | - | UC-06 | Memasang dan melepas form serta melihat poin uji form terpasang |
| Form (template dan tugas) | Ya | - | UC-05, UC-03 | Mengelola template form, kategori, gambar panduan, dan poin uji |
| Pengguna | Ya | - | UC-02 | Mengelola akun admin dan petugas |
| Riwayat | Ya (seluruh riwayat) | - | UC-11 | Menelusuri hasil pemeriksaan semua petugas |
| Beranda | - | Ya (riwayat sendiri) | UC-10 | Riwayat pemeriksaan milik petugas yang login |
| Scan QR, Pilih Bagian, Form Pengecekan | - | Ya | UC-08, UC-08a, UC-09 | Alur pemeriksaan alat dan pengarsipan hasil |
| Tidak ada halaman | - | - | UC-07 | Dijalankan Penjadwal Sistem; hasilnya dipakai pada alur Scan QR |

Hubungan antarhalaman beserta rute yang dipakai ditunjukkan pada Tabel 5.12.

**Tabel 5.12 Hubungan Antarhalaman**

| Dari halaman | Aksi pengguna | Ke halaman | Rute | Use case |
| --- | --- | --- | --- | --- |
| Login | Menekan Masuk (admin) | Dasbor | admin.dasbor | UC-01, UC-12 |
| Login | Menekan Masuk (petugas) | Beranda Petugas | petugas.beranda | UC-01, UC-10 |
| Dasbor | Memilih menu Alat / tautan Alat › | Daftar Alat | admin.alat.index | UC-04 |
| Daftar Alat | Memilih Detail pada menu aksi | Detail Alat | admin.alat.show | UC-04 |
| Detail Alat | Menekan Lihat Semua Form | Kelola Form pada Alat | admin.alat.form.index | UC-06 |
| Detail Alat / Kelola Form pada Alat | Menekan Detail / Lihat | Daftar Task pada Alat | admin.alat.form.task | UC-06 |
| Daftar Task pada Alat | Menekan Kelola Task | Tugas Form | admin.form.tugas.index | UC-05 |
| Menu Form | Menekan Detail pada kartu form | Tugas Form | admin.form.tugas.index | UC-05 |
| Menu Pengguna | Menekan Tambah Pengguna / Ubah | Jendela form pengguna | admin.pengguna.store / update | UC-02 |
| Menu Riwayat | Menekan Detail | Jendela Detail Riwayat Pengecekan | admin.riwayat.index | UC-11 |
| Beranda Petugas | Menekan Scan QR | Scan QR | petugas.scan | UC-08a |
| Scan QR | Kode QR terbaca | Pilih Bagian (alat dengan lebih dari satu form hari ini) atau Form Pengecekan | petugas.scan.proses, petugas.cek, petugas.form | UC-08a, UC-08 |
| Pilih Bagian | Menekan Isi Checklist | Form Pengecekan | petugas.form | UC-08 |
| Form Pengecekan | Menekan Simpan Checklist, mengisi catatan, menekan Kirim | Beranda Petugas (atau Pilih Bagian bila alat punya lebih dari satu form hari ini) | petugas.simpan | UC-08, UC-09 |

### 5.3.2 Rancangan Halaman

Rancangan halaman utama untuk setiap fungsi ditunjukkan pada Tabel 5.13. Gambar setiap halaman (Gambar 5.3 sampai Gambar 5.18) berupa tangkapan layar tampilan sistem yang berjalan, disimpan pada folder ui-bab5.3.2 dengan nama berkas yang sama dengan judul gambar. Setiap halaman terkait minimal satu kebutuhan fungsional. KF-07 tidak memiliki halaman karena dijalankan oleh Penjadwal Sistem tanpa antarmuka. Hasilnya terlihat pada Dasbor dan Beranda. Istilah task pada antarmuka sama dengan tugas atau poin uji pada ERD (tabel tugas).

**Tabel 5.13 Rancangan Halaman Sistem**

| Gambar | Halaman | Pengguna | Tujuan | Komponen dan fungsi | KF |
| --- | --- | --- | --- | --- | --- |
| 5.3 | Login | Admin, Petugas | Masuk sesuai peran | Input nama pengguna, kata sandi, tombol Masuk, pesan galat | KF-01 |
| 5.4 | Dasbor | Admin | Melihat ringkasan kondisi | Donat status alat, grafik form per hari, donat progres hari ini, daftar pengguna aktif | KF-12 |
| 5.5 | Daftar Alat | Admin | Mengelola alat | Pencarian, filter kategori dan status, tabel, tombol Tambah Alat, menu aksi (detail, ubah, hapus), pagination, modal Kelola Kategori | KF-04, KF-03 |
| 5.6 | Detail Alat | Admin | Melihat informasi alat dan QR | Info alat, kode QR dengan tombol Unduh / Cetak QR, daftar form terpasang | KF-04 |
| 5.7 | Kelola Form pada Alat | Admin | Memasang dan melepas form | Kartu form terpasang, kartu Tambah Form (template sekategori), tombol Lihat, tombol Lepas dengan konfirmasi | KF-06 |
| 5.8 | Daftar Task pada Alat | Admin | Melihat poin uji form yang terpasang | Nama form, daftar task (hanya baca), tombol Kelola Task | KF-06, KF-05 |
| 5.9 | Template Form | Admin | Mengelola template form | Filter kategori, kartu template dengan gambar panduan, tombol Detail, ubah, hapus, modal tambah/ubah dengan unggah gambar, modal Kelola Kategori | KF-05, KF-03 |
| 5.10 | Tugas Form | Admin | Mengelola poin uji | Daftar task, tombol Tambah Task, ubah, hapus | KF-05 |
| 5.11 | Pengguna | Admin | Mengelola akun | Pencarian, tabel, modal tambah/ubah, pengaturan peran dan status aktif | KF-02 |
| 5.12 | Riwayat | Admin | Menelusuri hasil pemeriksaan | Pencarian, filter kategori dan status, badge status, modal detail | KF-11 |
| 5.13 | Beranda Petugas | Petugas | Melihat riwayat sendiri | Filter Hari Ini / 30 Hari Terakhir, kartu riwayat, modal detail catatan, tombol Scan QR | KF-10 |
| 5.14 | Scan QR | Petugas | Membaca QR alat | Tampilan kamera, pesan galat bila alat tidak ditemukan | KF-08 |
| 5.15 | Pilih Bagian | Petugas | Memilih form pada alat yang memiliki lebih dari satu form terjadwal hari ini | Kartu setiap form, tombol Isi Checklist, penanda status (Selesai Bagus, Selesai Kurang Bagus, atau Terlewati) | KF-08 |
| 5.16 | Form Pengecekan | Petugas | Mengisi checklist | Gambar panduan, daftar poin dengan pilihan Terpenuhi/Tidak, popup catatan, tombol Simpan Checklist | KF-08 |
| 5.18 | Dokumen PDF Hasil | Keluaran sistem | Arsip hasil di server dan Google Drive | Kode laporan, data alat, petugas, waktu, tabel jawaban, catatan, gambar panduan | KF-09 |

Berkas program yang berkaitan dengan setiap halaman ditunjukkan pada Tabel 5.14. Seluruh halaman admin memakai layout resources/views/components/layouts/admin.blade.php dan komponen Blade pada resources/views/components. Seluruh model berada pada app/Models dan seluruh controller admin berada pada app/Http/Controllers/Admin. Penjelasan setiap halaman diberikan setelah tabel.

**Tabel 5.14 Berkas yang Berkaitan dengan Setiap Halaman**

| Gambar | Halaman | Rute (nama) | Controller | View Blade | Model dan Request |
| --- | --- | --- | --- | --- | --- |
| 5.3 | Login | / (login), POST /login (login.post), POST /logout (logout) | Auth/LoginController | auth/login.blade.php | Pengguna. Middleware CekPenggunaAktif, CekPeran, throttle:5,1 (POST /login) |
| 5.4 | Dasbor | /admin/dasbor (admin.dasbor) | Admin/DasborController | admin/dasbor.blade.php. Komponen donut-chart, line-chart, chart-legend | Alat, RiwayatPengecekan, Pengguna |
| 5.5 | Daftar Alat | /admin/alat (admin.alat.index, store, update, destroy). /admin/kategori-alat | Admin/AlatController, Admin/KategoriAlatController | admin/alat/index.blade.php. Partials form-alat, modal-kelola-kategori, daftar-kategori | Alat, KategoriAlat. StoreAlatRequest, UpdateAlatRequest, Store/Update/DestroyKategoriAlatRequest |
| 5.6 | Detail Alat | /admin/alat/{alat} (admin.alat.show) | Admin/AlatController@show | admin/alat/show.blade.php. Komponen qr-code | Alat, FormAlat |
| 5.7 | Kelola Form pada Alat | /admin/alat/{alat}/form (admin.alat.form.index, store, destroy) | Admin/FormAlatController | admin/alat/form.blade.php | FormAlat, TemplateForm. StoreFormAlatRequest |
| 5.8 | Daftar Task pada Alat | /admin/alat/{alat}/form/{formAlat} (admin.alat.form.task) | Admin/FormAlatController@show | admin/alat/task.blade.php | FormAlat, TemplateForm, Tugas |
| 5.9 | Template Form | /admin/form (admin.form.index, store, update, destroy) | Admin/TemplateFormController | admin/form/index.blade.php. Partials form-template, unggah-gambar | TemplateForm, KategoriAlat. StoreTemplateFormRequest, UpdateTemplateFormRequest |
| 5.10 | Tugas Form | /admin/form/{templateForm}/tugas (admin.form.tugas.index, store, update, destroy) | Admin/TugasController | admin/form/tugas.blade.php. Partial form-tugas | Tugas, TemplateForm. StoreTugasRequest, UpdateTugasRequest |
| 5.11 | Pengguna | /admin/pengguna (admin.pengguna.index, store, update) | Admin/PenggunaController | admin/pengguna/index.blade.php. Partial form-pengguna | Pengguna. StorePenggunaRequest, UpdatePenggunaRequest |
| 5.12 | Riwayat | /admin/riwayat (admin.riwayat.index) | Admin/RiwayatPengecekanController | admin/riwayat/index.blade.php | RiwayatPengecekan, FormAlat, Alat |
| 5.13 | Beranda Petugas | /petugas/beranda (petugas.beranda) | PetugasController@beranda | petugas/beranda.blade.php | RiwayatPengecekan |
| 5.14 | Scan QR | /petugas/scan (petugas.scan), POST /petugas/scan/proses (petugas.scan.proses) | PetugasController@scan, prosesScan | petugas/scan.blade.php | Alat |
| 5.15 | Pilih Bagian | /petugas/cek/{token} (petugas.cek) | PetugasController@cekAlat | petugas/pilih-bagian.blade.php | Alat, FormAlat, RiwayatPengecekan |
| 5.16 | Form Pengecekan | /petugas/form/{token} (petugas.form, petugas.simpan) | PetugasController@tampilForm, simpanForm | petugas/form-pengecekan.blade.php | FormAlat, TemplateForm, Tugas, RiwayatPengecekan |
| 5.18 | Dokumen PDF Hasil | Tanpa rute. Dibuat saat petugas.simpan | PetugasController@simpanForm, app/Services/GoogleDriveService | petugas/pdf-hasil-pengecekan.blade.php | RiwayatPengecekan, Alat, TemplateForm |

#### Halaman Login

![Gambar 5.3 Halaman Login](ui-bab5.3.2/Gambar-5.5-Halaman-Login.jpg)

**Gambar 5.3 Halaman Login**

Halaman Login digunakan oleh admin dan petugas untuk masuk ke sistem (KF-01). Pada layar lebar, halaman terbagi dua: kartu masuk di sisi kiri dan foto bandara di sisi kanan. Pada HP, foto menjadi spanduk di bagian atas. Komponen utamanya adalah judul MASUK, kolom Nama Pengguna, kolom Kata Sandi, tombol Masuk, dan kotak pesan galat yang muncul bila username atau kata sandi salah atau akun nonaktif. Tombol Masuk mengirim data ke LoginController dan mengarahkan admin ke Dasbor serta petugas ke Beranda. Halaman ini dapat diakses semua pengguna yang belum login. Berkas terkait: resources/views/auth/login.blade.php, app/Http/Controllers/Auth/LoginController.php, dan model Pengguna. Kolom ingat saya pada KF-01 tidak dimuat pada rancangan antarmuka yang berjalan.

#### Halaman Dasbor

![Gambar 5.4 Halaman Dasbor](ui-bab5.3.2/Gambar-5.6-Halaman-Dasbor-Admin.jpg)

**Gambar 5.4 Halaman Dasbor**

Halaman Dasbor digunakan oleh admin untuk melihat ringkasan kondisi pemeriksaan sekilas (KF-12). Komponen utamanya adalah empat kartu: Perbandingan Status Alat (donat berisi total alat, jumlah Baik, dan jumlah Perlu Perbaikan), Jumlah Form yang Diisi Setiap Hari (grafik garis 7 hari dengan tooltip jumlah form per tanggal), Form Hari Ini (donat progres Tertunda, Bagus, dan Kurang Bagus), serta Pengguna Aktif (daftar nama dan username pengguna dengan penanda Aktif). Tautan Alat ›, Riwayat ›, dan Pengguna › pada kepala kartu membuka halaman terkait. Sidebar di kiri memuat menu Dasbor, Alat, Form, Pengguna, dan Riwayat, serta profil admin dengan tombol keluar di bagian bawah. Berkas terkait: resources/views/admin/dasbor.blade.php, app/Http/Controllers/Admin/DasborController.php, komponen donut-chart, line-chart, dan chart-legend, serta model Alat, RiwayatPengecekan, dan Pengguna.

#### Halaman Daftar Alat

![Gambar 5.5 Halaman Daftar Alat](ui-bab5.3.2/Gambar-5.7-Halaman-Daftar-Alat-Admin.jpg)

**Gambar 5.5 Halaman Daftar Alat**

Halaman Daftar Alat digunakan oleh admin untuk melihat dan mengelola data alat serta kategorinya (KF-04 dan KF-03). Komponen utamanya adalah kolom pencarian (ID, model, atau lokasi), filter kategori dan status, tombol Kelola Kategori, tombol Tambah Alat, tabel alat dengan kolom ID, Model, Kategori, Status (Baik atau Perlu Perbaikan), Lokasi, dan Aksi, serta pagination berisi 25 alat per halaman. Tombol Tambah Alat membuka modal berisi ID Alat, Model, Kategori, dan Lokasi dengan tombol Batal dan Simpan. Menu aksi (tiga titik) pada setiap baris berisi Detail untuk membuka Detail Alat, Ubah untuk membuka modal ubah, dan Hapus untuk membuka konfirmasi hapus. Tombol Kelola Kategori membuka modal untuk menambah, mengubah, dan menghapus kategori. Berkas terkait: resources/views/admin/alat/index.blade.php dan partial form-alat, modal-kelola-kategori, daftar-kategori, input-kategori, serta opsi-kategori, AlatController, KategoriAlatController, StoreAlatRequest, UpdateAlatRequest, request kategori alat, serta model Alat dan KategoriAlat. Tampilan pada gambar diperpendek menjadi sepuluh baris agar pencarian, tabel, dan pagination terlihat dalam satu gambar.

#### Halaman Detail Alat

![Gambar 5.6 Halaman Detail Alat](ui-bab5.3.2/Gambar-5.8-Halaman-Detail-Alat-Admin.jpg)

**Gambar 5.6 Halaman Detail Alat**

Halaman Detail Alat digunakan oleh admin untuk melihat informasi satu alat, kode QR-nya, dan form yang terpasang (KF-04). Komponen utamanya adalah tombol Kembali, kartu informasi alat (nama model, ID, lokasi, status, kategori), tombol Ubah Informasi yang membuka modal ubah alat, kartu kode QR dengan tombol Unduh / Cetak QR untuk dipasang pada alat, dan bagian Form Pemeriksaan berisi kartu form terpasang beserta tombol Detail. Tombol Lihat Semua Form membuka halaman Kelola Form pada Alat. Berkas terkait: resources/views/admin/alat/show.blade.php, AlatController@show, komponen qr-code, serta model Alat dan FormAlat.

#### Halaman Kelola Form pada Alat

![Gambar 5.7 Halaman Kelola Form pada Alat](ui-bab5.3.2/Gambar-5.9-Halaman-Kelola-Form-pada-Alat-Admin.jpg)

**Gambar 5.7 Halaman Kelola Form pada Alat**

Halaman Kelola Form pada Alat digunakan oleh admin untuk memasang dan melepas template form pada satu alat (KF-06). Komponen utamanya adalah identitas alat dan kategorinya, kartu form terpasang (gambar panduan, nama form, jumlah task), tombol Lihat untuk membuka Daftar Task pada Alat, tombol Lepas berikon tempat sampah dengan modal konfirmasi, dan kartu Tambah Form. Kartu Tambah Form membuka modal yang hanya menampilkan template sekategori dengan alat dan yang belum terpasang. Form yang dilepas tetap tersedia pada menu Form dan dapat dipasang lagi. Berkas terkait: resources/views/admin/alat/form.blade.php, FormAlatController (index, store, destroy), StoreFormAlatRequest, serta model FormAlat dan TemplateForm.

#### Halaman Daftar Task pada Alat

![Gambar 5.8 Halaman Daftar Task pada Alat](ui-bab5.3.2/Gambar-5.10-Halaman-Daftar-Task-pada-Alat-Admin.jpg)

**Gambar 5.8 Halaman Daftar Task pada Alat**

Halaman Daftar Task pada Alat digunakan oleh admin untuk melihat poin uji dari form yang terpasang pada alat tertentu (KF-06). Halaman hanya baca: komponen utamanya adalah nama form, identitas alat dan jumlah task, daftar task, serta catatan bahwa task dipakai bersama oleh semua alat yang memakai form tersebut. Tombol Kelola Task membuka halaman Tugas Form untuk menambah, mengubah, atau menghapus task (KF-05). Berkas terkait: resources/views/admin/alat/task.blade.php, FormAlatController@show, serta model FormAlat, TemplateForm, dan Tugas.

#### Halaman Template Form

![Gambar 5.9 Halaman Template Form](ui-bab5.3.2/Gambar-5.11-Halaman-Template-Form-Admin.jpg)

**Gambar 5.9 Halaman Template Form**

Halaman Template Form (judul Kelola Form pada antarmuka) digunakan oleh admin untuk mengelola template form pemeriksaan dan kategorinya (KF-05 dan KF-03). Komponen utamanya adalah filter kategori, tombol Kelola Kategori, kartu template yang memuat gambar panduan, nama form, dan kategori alat, serta kartu Tambah Form. Setiap kartu memiliki tombol Detail untuk membuka Tugas Form, tombol ubah (ikon pensil) dan tombol hapus (ikon tempat sampah). Modal tambah dan ubah berisi Nama Form, Kategori, dan unggah gambar panduan. Berkas terkait: resources/views/admin/form/index.blade.php dan partial form-template serta unggah-gambar, TemplateFormController, StoreTemplateFormRequest, UpdateTemplateFormRequest, serta model TemplateForm dan KategoriAlat.

#### Halaman Tugas Form

![Gambar 5.10 Halaman Tugas Form](ui-bab5.3.2/Gambar-5.12-Halaman-Tugas-Form-Admin.jpg)

**Gambar 5.10 Halaman Tugas Form**

Halaman Tugas Form (judul Kelola Tugas pada antarmuka) digunakan oleh admin untuk mengelola poin uji pada satu template form (KF-05). Komponen utamanya adalah tombol Kembali ke Kelola Form, nama template, daftar task, dan tombol Tambah Task. Tombol Ubah dan tombol hapus pada setiap baris membuka modal berisi kolom Nama Task dengan tombol Batal dan Simpan. Poin uji yang dibuat di sini akan dijawab Terpenuhi atau Tidak oleh petugas pada Form Pengecekan. Berkas terkait: resources/views/admin/form/tugas.blade.php dan partial form-tugas, TugasController, StoreTugasRequest, UpdateTugasRequest, serta model Tugas dan TemplateForm.

#### Halaman Pengguna

![Gambar 5.11 Halaman Pengguna](ui-bab5.3.2/Gambar-5.13-Halaman-Pengguna-Admin.jpg)

**Gambar 5.11 Halaman Pengguna**

Halaman Pengguna digunakan oleh admin untuk mengelola akun admin dan petugas (KF-02). Komponen utamanya adalah kolom pencarian (nama atau username), tombol Tambah Pengguna, tabel dengan kolom Pengguna (avatar dan nama), ID (username), Peran, Status Akun (Aktif atau Nonaktif), dan Aksi, serta pagination. Modal tambah dan ubah berisi Nama Lengkap, Username, Kata Sandi (menjadi Kata Sandi Baru saat ubah), Peran, dan Status Akun dengan tombol Batal dan Simpan Pengguna. Akun tidak dihapus. Akun yang tidak dipakai lagi dinonaktifkan sehingga tidak dapat login dan riwayatnya tetap tersimpan. Berkas terkait: resources/views/admin/pengguna/index.blade.php dan partial form-pengguna, PenggunaController, StorePenggunaRequest, UpdatePenggunaRequest, serta model Pengguna. Tampilan pada gambar diperpendek menjadi sepuluh baris.

#### Halaman Riwayat

![Gambar 5.12 Halaman Riwayat](ui-bab5.3.2/Gambar-5.14-Halaman-Riwayat-Admin.jpg)

**Gambar 5.12 Halaman Riwayat**

Halaman Riwayat (judul Riwayat Pengecekan pada antarmuka) digunakan oleh admin untuk menelusuri seluruh hasil pemeriksaan semua petugas (KF-11). Komponen utamanya adalah kolom pencarian (judul, alat, atau username), filter kategori dan status, tabel dengan kolom Waktu Pengecekan, Status (Bagus, Kurang Bagus, Tertunda, atau Terlewati, dengan riwayat tertunda ditampilkan lebih dahulu), Judul form, Alat (ID dan model), Catatan, Di Cek Oleh, dan Aksi, serta pagination. Tombol Detail membuka modal Detail Riwayat Pengecekan berisi waktu, status, data alat, catatan lengkap, dan tombol Buka Drive bila tautan url_drive tersedia. Berkas terkait: resources/views/admin/riwayat/index.blade.php, RiwayatPengecekanController, serta model RiwayatPengecekan, FormAlat, dan Alat. Tampilan pada gambar diperpendek menjadi sepuluh baris.

#### Halaman Beranda Petugas

![Gambar 5.13 Halaman Beranda Petugas](ui-bab5.3.2/Gambar-5.15-Halaman-Beranda-Petugas.png)

**Gambar 5.13 Halaman Beranda Petugas**

Halaman Beranda digunakan oleh petugas untuk melihat riwayat pemeriksaan miliknya dan memulai pemeriksaan baru (KF-10). Komponen utamanya adalah sapaan Selamat Datang beserta nama petugas dan tombol Keluar, panel Mulai Pengecekan Baru dengan tombol Scan QR (pada HP berupa tombol bulat di bilah bawah), serta kartu Riwayat dengan pilihan Hari Ini dan 30 Hari Terakhir. Setiap kartu riwayat memuat ID alat, penanda Selesai atau Perlu Perbaikan, lokasi, tanggal, dan nama pemeriksa, serta tombol Lihat yang membuka modal berisi form, lokasi, waktu cek, status, dan catatan. Pilihan 30 Hari Terakhir menampilkan 10 riwayat per halaman, dan pesan keberhasilan atau peringatan muncul setelah petugas menyimpan checklist. Berkas terkait: resources/views/petugas/beranda.blade.php, PetugasController@beranda, dan model RiwayatPengecekan. Gambar menampilkan keadaan kosong karena akun petugas contoh belum memiliki riwayat.

#### Halaman Scan QR

![Gambar 5.14 Halaman Scan QR](ui-bab5.3.2/Gambar-5.16-Halaman-Scan-QR-Petugas.png)

**Gambar 5.14 Halaman Scan QR**

Halaman Scan QR digunakan oleh petugas untuk membaca kode QR yang tertempel pada alat (KF-08). Komponen utamanya adalah kartu profil dengan tombol Keluar, tombol Kembali ke Riwayat, kotak kamera dengan sudut bidik dan garis pemindai, serta keterangan status kamera (Menyalakan kamera atau pesan bila izin kamera belum diberikan). Setelah kode terbaca, sistem mengambil ID alat, memeriksa format dan keberadaannya, lalu membuka halaman berikutnya. Bila kode tidak valid atau alat tidak terdaftar, halaman menampilkan pesan galat berwarna kuning. Berkas terkait: resources/views/petugas/scan.blade.php, PetugasController@scan dan prosesScan, serta model Alat. Pemindaian memakai pustaka html5-qrcode dan kamera perangkat harus diakses melalui HTTPS. Gambar diambil sebelum kamera aktif karena tangkapan layar dilakukan dari komputer.

#### Halaman Pilih Bagian

![Gambar 5.15 Halaman Pilih Bagian](ui-bab5.3.2/Gambar-5.17-Halaman-Pilih-Bagian-Petugas.png)

**Gambar 5.15 Halaman Pilih Bagian**

Halaman Pilih Bagian digunakan oleh petugas untuk memilih form yang diperiksa bila alat memiliki lebih dari satu form terjadwal hari ini (KF-08). Halaman ini muncul berdasarkan jumlah riwayat form hari ini pada PetugasController@cekAlat, bukan berdasarkan kategori alat. Komponen utamanya adalah judul kategori alat, teks Pilih Area Pemindaian, kartu untuk setiap form terjadwal hari ini berisi nama form dan tombol Isi Checklist, penanda status (Selesai Bagus atau Selesai Kurang Bagus bila sudah diisi, atau Terlewati bila sudah tidak dapat dikerjakan), serta tombol Kembali ke pemindai. Alat dengan satu form terjadwal hari ini tidak melewati halaman ini. Berkas terkait: resources/views/petugas/pilih-bagian.blade.php, PetugasController@cekAlat, serta model Alat, FormAlat, dan RiwayatPengecekan.

#### Halaman Form Pengecekan

![Gambar 5.16 Halaman Form Pengecekan](ui-bab5.3.2/Gambar-5.18-Halaman-Form-Pengecekan-Petugas.png)

**Gambar 5.16 Halaman Form Pengecekan**

![Gambar 5.17 Popup Catatan pada Halaman Form Pengecekan](ui-bab5.3.2/Gambar-5.18-Popup-Catatan-Form-Pengecekan-Petugas.png)

**Gambar 5.17 Popup Catatan pada Halaman Form Pengecekan**

Halaman Form Pengecekan digunakan oleh petugas untuk mengisi checklist pemeriksaan alat (KF-08). Komponen utamanya adalah kepala berisi nama form dan ID alat, gambar panduan, penanda kategori dan lokasi alat, daftar poin uji bernomor dengan pilihan Terpenuhi atau Tidak, tombol Kembali, dan tombol Simpan Checklist. Semua poin wajib dijawab. Bila ada jawaban Tidak, popup Catatan terisi otomatis daftar temuan dan catatan wajib diisi. Popup Catatan memiliki tombol Batalkan dan Kirim. Tombol Kirim menyimpan hasil, membuat dokumen PDF, dan mengunggahnya ke Google Drive, lalu petugas kembali ke Beranda (atau ke Pilih Bagian bila alat memiliki lebih dari satu form hari ini). Bila PDF gagal dibuat atau diunggah, petugas menerima pesan peringatan sedangkan hasil pemeriksaan tetap tersimpan. Berkas terkait: resources/views/petugas/form-pengecekan.blade.php, PetugasController@tampilForm dan simpanForm, serta model FormAlat, TemplateForm, Tugas, dan RiwayatPengecekan.

#### Dokumen PDF Hasil Pemeriksaan

![Gambar 5.18 Dokumen PDF Hasil Pemeriksaan](ui-bab5.3.2/Gambar-5.19-Dokumen-PDF-Hasil-Pemeriksaan.png)

**Gambar 5.18 Dokumen PDF Hasil Pemeriksaan**

Dokumen PDF Hasil Pemeriksaan adalah keluaran sistem, bukan halaman yang dibuka pengguna, sehingga tidak memiliki rute (KF-09). Dokumen berukuran A4 dibuat otomatis setelah petugas menyimpan checklist, berisi kode laporan, data alat, nama petugas, waktu pemeriksaan, status akhir, diagram acuan, tabel jawaban setiap poin uji, dan catatan. Dokumen disimpan pada storage/app/public/laporan-pdf dan diunggah ke Google Drive. Tautan hasil unggah disimpan pada kolom url_drive riwayat dan ditampilkan admin sebagai tombol Buka Drive pada detail riwayat. Berkas terkait: resources/views/petugas/pdf-hasil-pengecekan.blade.php, PetugasController@simpanForm, app/Services/GoogleDriveService.php, dan pustaka DomPDF.

### 5.3.3 Prototype

Prototype dibuat di Figma pada berkas Dashboard dan terdiri atas dua halaman kanvas, yaitu Admin-Mobile/Dekstop untuk panel admin dan Petugas-Mobile/Dekstop untuk tampilan petugas. Setiap frame mewakili satu keadaan layar: halaman utama, jendela yang terbuka di atas halaman, hasil filter, dan pesan galat. Frame tersebut disusun berurutan mengikuti alur penggunaan sehingga prototype menunjukkan cara pengguna berpindah dari satu layar ke layar berikutnya, bukan sekadar kumpulan gambar. Prototype adalah tahap terakhir dari alur perancangan Requirement (BAB II), UML (BAB IV), Database (Subbab 5.1), Arsitektur (Subbab 5.2), dan UI/UX (Subbab 5.3.1 dan 5.3.2). Karena itu, setiap frame memakai nama halaman, menu, dan istilah yang sama dengan kebutuhan fungsional KF-01 sampai KF-12, use case pada Tabel 4.13, activity diagram pada Gambar 4.6 sampai Gambar 4.17, sequence diagram pada Gambar 4.18 sampai Gambar 4.31, serta halaman pada Subbab 5.3.2.

#### 5.3.3.1 Tautan dan Dokumentasi Prototype

Prototype dapat dibuka melalui tautan Figma berikut. Mode desain menampilkan seluruh frame pada kanvas, sedangkan mode prototype (presentasi) menampilkan frame satu per satu seperti layar aplikasi. Tautan hanya dapat dibuka oleh akun yang sudah diberi akses lihat pada berkas Figma.

- Prototype admin (mode desain): https://www.figma.com/design/tFwYZuXtONAwXxFuBGQnAe/Dashboard?node-id=328-3913
- Prototype petugas (mode desain): https://www.figma.com/design/tFwYZuXtONAwXxFuBGQnAe/Dashboard?node-id=497-609
- Prototype admin (mode presentasi, mulai dari Login): https://www.figma.com/proto/tFwYZuXtONAwXxFuBGQnAe/Dashboard?node-id=793-14796
- Prototype petugas (mode presentasi, mulai dari Login): https://www.figma.com/proto/tFwYZuXtONAwXxFuBGQnAe/Dashboard?node-id=645-2923

![Gambar 5.21 Kanvas Prototype Admin pada Figma](prototype-bab5.3.3/Gambar-5.20-Kanvas-Prototype-Admin-Figma.jpg)

**Gambar 5.21 Kanvas Prototype Admin pada Figma**

![Gambar 5.22 Kanvas Prototype Petugas pada Figma](prototype-bab5.3.3/Gambar-5.21-Kanvas-Prototype-Petugas-Figma.jpg)

**Gambar 5.22 Kanvas Prototype Petugas pada Figma**

Gambar 5.21 menunjukkan kanvas admin yang berisi frame versi desktop dan mobile. Nama frame admin memakai pola NN-MM_Nama-Layar_Desktop atau _Mobile, dengan NN sebagai nomor menu dan MM sebagai urutan keadaan layar pada menu tersebut, misalnya 04-01_Alat-Tabel, 04-05_Modal-Tambah-Alat, dan 05-01_Detail-Alat. Gambar 5.22 menunjukkan kanvas petugas yang berisi frame mobile, frame desktop, dan wireframe awal untuk Login, Beranda, Scan QR, Pilih Bagian, Form Pengecekan setiap kategori alat, serta popup Catatan. Pembagian frame prototype ditunjukkan pada Tabel 5.15.

**Tabel 5.15 Dokumentasi Frame Prototype**

| Kanvas | Kelompok frame | Keadaan layar yang dibuat | Halaman acuan (5.3.2) | KF |
| --- | --- | --- | --- | --- |
| Admin | 01 Login | Login, Login-Error | Gambar 5.3 | KF-01 |
| Admin | 02 Dasbor | Dasbor | Gambar 5.4 | KF-12 |
| Admin | 03 Pengguna | Pengguna-Tabel, Menu-Aksi, Modal-Tambah-Pengguna, Modal-Ubah-Pengguna | Gambar 5.11 | KF-02 |
| Admin | 04 Alat | Alat-Tabel, Menu-Aksi, Filter-Status, Hasil-Filter, Modal-Tambah-Alat, Pilih-Kategori, Modal-Ubah-Alat, Modal-Hapus-Alat, Modal-Kelola-Kategori (tambah, ubah, hapus dan pindahkan) | Gambar 5.5 | KF-04, KF-03 |
| Admin | 05 Detail Alat | Detail-Alat, Detail-Alat-Modal-Ubah | Gambar 5.6 | KF-04 |
| Admin | 06 Form pada Alat | Alat-Kelola-Form, Modal-Tambah-Form-ke-Alat, Modal-Lepas-Form, Modal-Lepas-Form-Terkunci, Alat-Kelola-Task | Gambar 5.7, Gambar 5.8 | KF-06 |
| Admin | 07 Form | Form-Daftar, Modal-Tambah-Form, Modal-Ubah-Form, Modal-Hapus-Form | Gambar 5.9 | KF-05, KF-03 |
| Admin | 08 Tugas | Tugas-Daftar, Modal-Tambah-Task, Modal-Ubah-Task, Modal-Hapus-Task | Gambar 5.10 | KF-05 |
| Admin | 09 Riwayat | Riwayat-Tabel, Modal-Detail-Riwayat | Gambar 5.12 | KF-11 |
| Petugas | Login | mobile-login, login desktop, wireframe login | Gambar 5.3 | KF-01 |
| Petugas | Beranda | Beranda desktop (keadaan kosong), Beranda mobile (berisi riwayat), wireframe beranda | Gambar 5.13 | KF-10 |
| Petugas | Scan QR | Scan QR desktop dan mobile | Gambar 5.14 | KF-08 |
| Petugas | Pilih Bagian | Pilih Bagian versi mobile dan desktop | Gambar 5.15 | KF-08 |
| Petugas | Form Pengecekan | Satu frame mobile untuk setiap form pada setiap kategori alat, versi desktop | Gambar 5.16 | KF-08 |
| Petugas | Popup Catatan | Satu frame popup Catatan untuk setiap form pada setiap kategori alat | Gambar 5.17 | KF-08, KF-09 |

Kelompok frame admin dibuat dalam versi desktop dan mobile dengan isi yang sama. Data pada frame (nama alat, petugas, dan tanggal) adalah data contoh untuk keperluan tampilan.

#### 5.3.3.2 Alur Navigasi dan Interaksi

Dari seluruh frame pada Tabel 5.15, dipilih dua skenario utama yang mewakili setiap aktor manusia, yaitu skenario pemeriksaan alat oleh petugas dan skenario pengelolaan alat oleh admin. Skenario dipilih dari use case yang paling sering dijalankan dan yang menghasilkan data bagi use case lain: data alat dan form yang dibuat admin dipakai petugas saat memeriksa, dan hasil pemeriksaan petugas dibaca kembali oleh admin pada Riwayat dan Dasbor. Alur kedua skenario ditunjukkan pada Gambar 5.23 dan Gambar 5.24. Kotak bergaris tegas adalah halaman, kotak bergaris putus-putus adalah jendela atau popup yang muncul di atas halaman yang sama, kotak abu-abu adalah proses sistem yang tidak memiliki layar, dan belah ketupat adalah percabangan alur. Label pada panah adalah aksi pengguna yang memicu perpindahan layar.

![Gambar 5.23 Alur Interaksi Prototype Petugas](prototype-bab5.3.3/Gambar-5.22-Alur-Interaksi-Prototype-Petugas.png)

**Gambar 5.23 Alur Interaksi Prototype Petugas**

Alur petugas dimulai dari Login, lalu Beranda, Scan QR, dan percabangan berdasarkan jumlah form terjadwal hari ini pada alat. Alat yang memiliki lebih dari satu form terjadwal hari ini membuka Pilih Bagian terlebih dahulu, sedangkan alat dengan satu form langsung membuka Form Pengecekan. Setelah semua poin uji dijawab, tombol Simpan Checklist membuka popup Catatan. Tombol Kirim menjalankan proses penyimpanan, pembaruan status alat, pembuatan PDF, dan unggah ke Google Drive, lalu petugas kembali ke Beranda dengan riwayat yang bertambah. Untuk alat dengan lebih dari satu form hari ini, petugas kembali ke Pilih Bagian agar dapat mengisi bagian yang belum selesai. Alur ini sama dengan activity diagram Melakukan Pemeriksaan Alat (Gambar 4.13) dan Mengarsipkan Hasil Pemeriksaan (Gambar 4.14).

![Gambar 5.24 Alur Interaksi Prototype Admin](prototype-bab5.3.3/Gambar-5.23-Alur-Interaksi-Prototype-Admin.png)

**Gambar 5.24 Alur Interaksi Prototype Admin**

Alur admin dimulai dari Login dan Dasbor, lalu menu Alat untuk menambah alat baru. Tombol Simpan pada jendela Tambah Alat menyimpan data dan membuka Detail Alat yang memuat kode QR untuk diunduh atau dicetak. Dari Detail Alat, admin membuka Kelola Form pada Alat dan memasang form pemeriksaan melalui jendela Tambah Form. Admin kemudian membuka menu Riwayat untuk melihat hasil pemeriksaan dan detailnya. Pola daftar, jendela tambah, simpan, lalu daftar terbarui juga dipakai pada menu Pengguna, Kelola Kategori, Form, dan Tugas yang frame-nya tercantum pada Tabel 5.15. Skenario yang dipakai pada kedua alur ditunjukkan pada Tabel 5.16.

**Tabel 5.16 Skenario Alur Prototype**

| Skenario | Aktor | Urutan layar | Use case | Activity diagram | Sequence diagram |
| --- | --- | --- | --- | --- | --- |
| Pemeriksaan alat | Petugas | Login → Beranda → Scan QR → Pilih Bagian (alat dengan lebih dari satu form hari ini) → Form Pengecekan → Popup Catatan → Beranda atau Pilih Bagian | UC-01, UC-10, UC-08 (+UC-08a), UC-09 | Gambar 4.6, 4.15, 4.13, 4.14 | Gambar 4.18, 4.29, 4.25 sampai 4.27, 4.28 |
| Pengelolaan alat dan pemantauan hasil | Admin | Login → Dasbor → Daftar Alat → Jendela Tambah Alat → Detail Alat → Kelola Form pada Alat → Jendela Tambah Form → Riwayat → Jendela Detail Riwayat | UC-01, UC-12, UC-04, UC-06, UC-11 | Gambar 4.6, 4.17, 4.9, 4.11, 4.16 | Gambar 4.18, 4.31, 4.21, 4.23, 4.30 |

#### 5.3.3.3 Interaksi Prototype Alur Petugas

Tangkapan layar berikut diambil dari frame prototype petugas sesuai urutan pada Gambar 5.23. Login ditampilkan dalam versi mobile karena petugas memakai HP saat memeriksa alat di lapangan, sedangkan halaman lain ditampilkan dalam versi desktop agar komponennya terbaca jelas.

![Gambar 5.25 Prototype Login Petugas](prototype-bab5.3.3/Gambar-5.24-Prototype-Login-Petugas.png)

**Gambar 5.25 Prototype Login Petugas**

Petugas mengisi Nama Pengguna dan Kata Sandi, lalu menekan MASUK. Sistem memeriksa akun aktif dan perannya, lalu membuka Beranda Petugas. Bila data salah, frame Login-Error menampilkan pesan galat (UC-01).

![Gambar 5.26 Prototype Beranda Petugas](prototype-bab5.3.3/Gambar-5.25-Prototype-Beranda-Petugas.png)

**Gambar 5.26 Prototype Beranda Petugas**

Beranda menampilkan sapaan, tombol Keluar, panel Mulai Pengecekan Baru dengan tombol Scan QR, dan daftar Riwayat dengan pilihan Hari Ini dan 30 Hari Terakhir. Pada awal hari, riwayat masih kosong. Petugas menekan Scan QR untuk memulai pemeriksaan (UC-10, UC-08).

![Gambar 5.27 Prototype Scan QR](prototype-bab5.3.3/Gambar-5.26-Prototype-Scan-QR.png)

**Gambar 5.27 Prototype Scan QR**

Halaman Scan QR menampilkan kotak bidik kamera dengan penanda Kamera Aktif. Petugas mengarahkan kamera ke kode QR pada alat. Bila kode valid dan alat terdaftar, sistem membuka layar berikutnya sesuai jumlah form terjadwal hari ini pada alat. Bila tidak, halaman menampilkan pesan galat dan petugas tetap berada di Scan QR (UC-08a).

![Gambar 5.28 Prototype Pilih Bagian](prototype-bab5.3.3/Gambar-5.27-Prototype-Pilih-Bagian.png)

**Gambar 5.28 Prototype Pilih Bagian**

Layar ini muncul bila alat memiliki lebih dari satu form terjadwal hari ini. Petugas memilih salah satu form dengan menekan Isi Checklist. Tombol Kembali membawa petugas ke Scan QR.

![Gambar 5.29 Prototype Form Pengecekan](prototype-bab5.3.3/Gambar-5.28-Prototype-Form-Pengecekan.png)

**Gambar 5.29 Prototype Form Pengecekan**

Form Pengecekan menampilkan Peta Acuan Pengujian (Test Diagram) dan daftar poin uji. Petugas memilih Terpenuhi atau Tidak pada setiap poin, lalu menekan Simpan Checklist. Bila masih ada poin yang belum dijawab, sistem menolak dan menampilkan pesan bahwa semua poin wajib diisi (UC-08).

![Gambar 5.30 Prototype Popup Catatan](prototype-bab5.3.3/Gambar-5.29-Prototype-Popup-Catatan.png)

**Gambar 5.30 Prototype Popup Catatan**

Popup Catatan muncul di atas Form Pengecekan setelah Simpan Checklist ditekan. Petugas mengisi catatan, yang wajib diisi bila ada poin bernilai Tidak, lalu menekan Kirim. Tombol Batalkan menutup popup tanpa menyimpan. Setelah Kirim, sistem menyimpan riwayat, memperbarui status alat, membuat PDF, dan mengunggahnya ke Google Drive (UC-08, UC-09).

![Gambar 5.31 Prototype Beranda Petugas setelah Pemeriksaan](prototype-bab5.3.3/Gambar-5.30-Prototype-Beranda-Riwayat-Bertambah.png)

**Gambar 5.31 Prototype Beranda Petugas setelah Pemeriksaan**

Setelah pemeriksaan tersimpan, petugas kembali ke Beranda dan hasilnya muncul sebagai kartu riwayat berisi ID alat, lokasi, tanggal, pemeriksa, penanda Selesai, dan tombol Lihat. Gambar ini memakai frame mobile, dengan tombol Scan QR berbentuk tombol bulat pada bilah bawah (UC-10). Ringkasan langkah interaksi alur petugas ditunjukkan pada Tabel 5.17.

**Tabel 5.17 Proses Interaksi Prototype Alur Petugas**

| Langkah | Aksi pengguna | Respons sistem / prototype | Gambar | Referensi |
| --- | --- | --- | --- | --- |
| 1 | Mengisi nama pengguna dan kata sandi, menekan MASUK | Akun diperiksa. Petugas diarahkan ke Beranda | 5.25, 5.26 | KF-01, UC-01, Gambar 4.6, Gambar 4.18 |
| 2 | Memilih Hari Ini atau 30 Hari Terakhir, menekan Lihat | Daftar riwayat milik petugas berubah sesuai filter. Jendela detail menampilkan catatan | 5.26 | KF-10, UC-10, Gambar 4.15, Gambar 4.29 |
| 3 | Menekan Scan QR | Halaman pemindai dengan kamera aktif terbuka | 5.27 | KF-08, UC-08a, Gambar 4.13, Gambar 4.25 sampai 4.27 |
| 4 | Memindai kode QR pada alat | Kode valid: alat dengan lebih dari satu form hari ini membuka Pilih Bagian, alat dengan satu form membuka Form Pengecekan. Kode tidak valid atau alat belum berjadwal hari ini: pesan galat | 5.27, 5.28, 5.29 | KF-08, UC-08a, Gambar 4.13 |
| 5 | Menekan Isi Checklist pada salah satu bagian | Form Pengecekan bagian tersebut terbuka | 5.28, 5.29 | KF-08, UC-08 |
| 6 | Memilih Terpenuhi atau Tidak pada setiap poin, menekan Simpan Checklist | Semua poin terjawab: popup Catatan terbuka. Ada poin kosong: pesan galat | 5.29, 5.30 | KF-08, UC-08, Gambar 4.13 |
| 7 | Mengisi catatan, menekan Kirim | Riwayat dan status alat tersimpan, PDF dibuat dan diunggah ke Google Drive, petugas kembali ke Beranda (alat dengan lebih dari satu form hari ini: ke Pilih Bagian) dengan pesan berhasil | 5.30, 5.31 | KF-08, KF-09, UC-08, UC-09, Gambar 4.13, Gambar 4.14, Gambar 4.25 sampai 4.27, Gambar 4.28 |
| 8 | Membaca riwayat di Beranda | Kartu riwayat baru muncul paling atas | 5.31 | KF-10, UC-10 |

#### 5.3.3.4 Interaksi Prototype Alur Admin

Tangkapan layar berikut diambil dari frame prototype admin versi desktop sesuai urutan pada Gambar 5.24.

![Gambar 5.32 Prototype Login Admin](prototype-bab5.3.3/Gambar-5.31-Prototype-Login-Admin.png)

**Gambar 5.32 Prototype Login Admin**

Admin memakai halaman Login yang sama dengan petugas. Pada layar desktop, kartu masuk berada di kiri dan foto bandara di kanan. Setelah MASUK ditekan, akun berperan admin diarahkan ke Dasbor (UC-01).

![Gambar 5.33 Prototype Dasbor](prototype-bab5.3.3/Gambar-5.32-Prototype-Dasbor.png)

**Gambar 5.33 Prototype Dasbor**

Dasbor menampilkan Perbandingan Status Alat, Jumlah Form yang Diisi Setiap Hari, Form Hari Ini, dan Pengguna Aktif. Sidebar berisi menu Dasbor, Alat, Form, Pengguna, dan Riwayat. Admin memilih menu Alat untuk mengelola data alat (UC-12).

![Gambar 5.34 Prototype Daftar Alat](prototype-bab5.3.3/Gambar-5.33-Prototype-Daftar-Alat.png)

**Gambar 5.34 Prototype Daftar Alat**

Daftar Alat menampilkan tabel alat dengan kolom ID, Model, Kategori, Status, Lokasi, dan Aksi, serta pencarian, filter kategori, filter status, tombol Kelola Kategori, dan tombol Tambah Alat. Admin menekan Tambah Alat (UC-04).

![Gambar 5.35 Prototype Jendela Tambah Alat](prototype-bab5.3.3/Gambar-5.34-Prototype-Jendela-Tambah-Alat.png)

**Gambar 5.35 Prototype Jendela Tambah Alat**

Jendela Tambah Alat terbuka di atas Daftar Alat. Admin mengisi ID Alat, Model, Kategori, dan Lokasi, lalu menekan Simpan. Tombol Batal menutup jendela tanpa menyimpan. Bila data tidak valid, misalnya ID sudah dipakai, pesan galat tampil di jendela (UC-04 langkah 3 sampai 5).

![Gambar 5.36 Prototype Detail Alat](prototype-bab5.3.3/Gambar-5.35-Prototype-Detail-Alat.png)

**Gambar 5.36 Prototype Detail Alat**

Setelah data tersimpan, sistem membuka Detail Alat dengan pesan berhasil, sesuai langkah 7 pada UC-04. Halaman memuat informasi alat, tombol Ubah Informasi, kode QR dengan tombol Unduh / Cetak QR, dan bagian Form Pemeriksaan. Admin mengunduh QR untuk ditempel pada alat, lalu menekan Lihat Semua Form.

![Gambar 5.37 Prototype Kelola Form pada Alat](prototype-bab5.3.3/Gambar-5.36-Prototype-Kelola-Form-pada-Alat.png)

**Gambar 5.37 Prototype Kelola Form pada Alat**

Kelola Form pada Alat menampilkan form yang terpasang pada alat beserta jumlah task, tombol Lihat, tombol Lepas berikon tempat sampah, dan kartu Tambah Form. Admin menekan Tambah Form (UC-06).

![Gambar 5.38 Prototype Jendela Tambah Form](prototype-bab5.3.3/Gambar-5.37-Prototype-Jendela-Tambah-Form.png)

**Gambar 5.38 Prototype Jendela Tambah Form**

Jendela Tambah Form hanya menampilkan template yang sekategori dengan alat dan belum terpasang. Admin mencentang form, lalu menekan Simpan. Form yang dipilih muncul sebagai kartu pada Kelola Form pada Alat dan masuk ke daftar pemeriksaan harian berikutnya (UC-06, UC-07).

![Gambar 5.39 Prototype Riwayat Pengecekan](prototype-bab5.3.3/Gambar-5.38-Prototype-Riwayat.png)

**Gambar 5.39 Prototype Riwayat Pengecekan**

Admin membuka menu Riwayat untuk menelusuri hasil pemeriksaan semua petugas. Halaman menyediakan pencarian, filter kategori dan status, serta tabel berisi waktu pengecekan, status, judul form, alat, catatan, dan pemeriksa. Admin menekan Detail pada salah satu baris (UC-11).

![Gambar 5.40 Prototype Jendela Detail Riwayat Pengecekan](prototype-bab5.3.3/Gambar-5.39-Prototype-Jendela-Detail-Riwayat.png)

**Gambar 5.40 Prototype Jendela Detail Riwayat Pengecekan**

Jendela Detail Riwayat Pengecekan menampilkan kode CHK, waktu, status, judul form, alat, catatan, pemeriksa, dan gambar form. Tombol Tutup mengembalikan admin ke tabel Riwayat, sedangkan Lihat Detail Alat membuka Detail Alat yang bersangkutan. Ringkasan langkah interaksi alur admin ditunjukkan pada Tabel 5.18.

**Tabel 5.18 Proses Interaksi Prototype Alur Admin**

| Langkah | Aksi pengguna | Respons sistem / prototype | Gambar | Referensi |
| --- | --- | --- | --- | --- |
| 1 | Mengisi nama pengguna dan kata sandi admin, menekan MASUK | Akun diperiksa. Admin diarahkan ke Dasbor | 5.32, 5.33 | KF-01, UC-01, Gambar 4.6, Gambar 4.18 |
| 2 | Membaca kartu ringkasan pada Dasbor | Status alat, jumlah form per hari, progres hari ini, dan pengguna aktif tampil | 5.33 | KF-12, UC-12, Gambar 4.17, Gambar 4.31 |
| 3 | Memilih menu Alat | Daftar Alat terbuka | 5.34 | KF-04, UC-04, Gambar 4.9, Gambar 4.21 |
| 4 | Menekan Tambah Alat, mengisi ID Alat, Model, Kategori, dan Lokasi | Jendela Tambah Alat terbuka di atas Daftar Alat | 5.35 | KF-04, UC-04, Gambar 4.9 |
| 5 | Menekan Simpan | Data valid: alat tersimpan dan Detail Alat terbuka dengan pesan berhasil. Data tidak valid: pesan galat di jendela | 5.35, 5.36 | KF-04, UC-04, Gambar 4.9, Gambar 4.21 |
| 6 | Menekan Unduh / Cetak QR | Berkas kode QR (JPG) diunduh untuk ditempel pada alat | 5.36 | KF-04, UC-04 |
| 7 | Menekan Lihat Semua Form, lalu Tambah Form | Kelola Form pada Alat terbuka. Jendela menampilkan template sekategori yang belum terpasang | 5.37, 5.38 | KF-06, UC-06, Gambar 4.11, Gambar 4.23 |
| 8 | Mencentang form, menekan Simpan | Form terpasang dan tampil pada daftar form alat | 5.38, 5.37 | KF-06, UC-06, Gambar 4.11 |
| 9 | Memilih menu Riwayat, menekan Detail | Tabel riwayat dan jendela Detail Riwayat Pengecekan tampil | 5.39, 5.40 | KF-11, UC-11, Gambar 4.16, Gambar 4.30 |
| 10 | Menekan tombol keluar pada profil sidebar | Sesi berakhir dan halaman Login tampil | 5.32 | KF-01, UC-01, Gambar 4.6 |

#### 5.3.3.5 Konsistensi Prototype dengan Rancangan Sebelumnya

Prototype diperiksa terhadap rancangan sebelumnya agar semua bagian menggambarkan sistem yang sama. Hasil pemeriksaan ditunjukkan pada Tabel 5.19.

**Tabel 5.19 Konsistensi Prototype dengan Kebutuhan, UML, dan Sistem**

| Aspek | Rancangan acuan | Penerapan pada prototype |
| --- | --- | --- |
| Kebutuhan fungsional | KF-01 sampai KF-12 (Tabel 2.1) | Setiap kelompok frame pada Tabel 5.15 terkait minimal satu KF. KF-07 tidak memiliki frame karena dijalankan Penjadwal Sistem tanpa layar. Hasilnya tampil pada Dasbor dan Riwayat |
| Aktor dan use case | Admin dan Petugas pada Use Case Diagram (Gambar 4.5) dan Tabel 4.13 | Kanvas dipisah menjadi Admin dan Petugas. Menu admin hanya muncul pada kanvas admin, dan alur pemeriksaan hanya muncul pada kanvas petugas |
| Activity diagram | Urutan aktivitas pada Gambar 4.6 sampai Gambar 4.17 | Urutan frame pada Gambar 5.23 dan Gambar 5.24 sama dengan urutan aktivitas, termasuk percabangan Pilih Bagian untuk alat dengan lebih dari satu form hari ini, catatan wajib bila ada poin Tidak, dan pembukaan Detail Alat setelah alat disimpan |
| Sequence diagram | Pesan antara aktor, controller, dan model pada Gambar 4.18 sampai Gambar 4.31 | Setiap aksi pengguna pada Tabel 5.17 dan Tabel 5.18 sesuai dengan pesan pertama pada sequence diagram yang dirujuk |
| Basis data | Tabel alat, kategori_alat, template_form, tugas, form_alat, riwayat_pengecekan, pengguna (Subbab 5.1) | Kolom pada tabel dan jendela prototype (ID Alat, Model, Kategori, Lokasi, Status, Catatan, Di Cek Oleh) memakai data dari tabel tersebut |
| Arsitektur | Monolitik MVC Laravel dengan view Blade (Subbab 5.2) | Setiap frame menjadi satu view Blade atau jendela di dalam view yang sama, dengan rute pada Tabel 5.12 |
| Navigasi dan halaman | Struktur navigasi (Gambar 5.19, Gambar 5.20) dan halaman (Gambar 5.3 sampai Gambar 5.18) | Nama menu, judul halaman, tombol, dan alur perpindahan sama dengan sistem yang berjalan |

Status Terlewati pada frame Riwayat (Gambar 5.39) sesuai dengan sistem yang berjalan: Penjadwal Sistem menandai riwayat tertunda hari sebelumnya sebagai terlewati. Prototype juga memuat unsur yang berbeda dari sistem yang berjalan. Petunjuk "Catatan (Opsional)" pada popup Catatan berlaku bila semua poin Terpenuhi, karena sistem mewajibkan catatan bila ada poin bernilai Tidak sesuai UC-08. Dengan demikian, prototype, rancangan halaman, dan sistem yang dikembangkan menggambarkan sistem yang sama.
