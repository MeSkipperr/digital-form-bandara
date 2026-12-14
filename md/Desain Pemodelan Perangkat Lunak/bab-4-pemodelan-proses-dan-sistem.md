# BAB IV PEMODELAN PROSES DAN SISTEM

Bab ini menyajikan model proses dan sistem yang diturunkan dari kebutuhan fungsional pada BAB II. Setiap kebutuhan fungsional memiliki satu rantai model dengan nomor yang sama, yaitu KF-xx, UC-xx, use case description, AD-xx, SD-xx, dan class terkait (contoh: KF-08, UC-08, AD-08, SD-08, serta PetugasController, Alat, FormAlat, TemplateForm, Tugas, dan RiwayatPengecekan). Nama kebutuhan fungsional, nama use case, judul activity diagram, dan judul sequence diagram dibuat sama, dan aktor yang dipakai sama dengan BAB I, yaitu Admin, Petugas, Penjadwal Sistem, dan Google Drive. Keterlacakan seluruh model diringkas pada subbab 4.7.

## 4.1 System Flowchart/Flowmap

### 4.1.1 Flowmap Sistem Berjalan (As-Is)

[Gambar 4.1 Flowmap Sistem Berjalan — sisipkan diagram]

```mermaid
flowchart TB
  subgraph Petugas
    A([Mulai]) --> B[Ambil formulir kertas kosong]
    B --> C[Datangi alat dan lakukan uji]
    C --> D[Tulis ID alat, centang poin uji, tulis temuan, paraf]
    D --> E{Ada kerusakan?}
    E -- Ya --> F[Laporkan secara lisan / tulis di kertas]
    E -- Tidak --> G[Serahkan formulir]
    F --> G
  end
  subgraph Admin
    G --> H[Arsipkan formulir kertas]
    H --> I{Perlu laporan / cek riwayat alat?}
    I -- Ya --> J[Cari di tumpukan arsip & rekap manual]
    J --> K[Laporan dengan format tidak seragam]
    I -- Tidak --> L([Selesai])
    K --> L
  end
```

Pada sistem berjalan, petugas mengambil formulir kertas kosong, mendatangi alat dan melakukan uji, lalu menulis ID alat, mencentang poin uji, menulis temuan, dan memarafi formulir. Bila ada kerusakan, petugas melaporkannya secara lisan atau menuliskannya pada kertas, kemudian menyerahkan formulir kepada admin/atasan yang mengarsipkannya. Ketika diperlukan laporan atau riwayat alat, admin mencari pada tumpukan arsip dan merekapnya secara manual. Kelemahan alur ini adalah salah tulis ID alat atau poin uji, formulir yang tidak lengkap tidak langsung ditegur, alat yang tidak diperiksa tidak meninggalkan jejak, temuan kerusakan terlambat diketahui, penelusuran lambat dengan format laporan yang tidak seragam, serta arsip kertas yang dapat hilang.

### 4.1.2 Flowmap Sistem Usulan (To-Be)

[Gambar 4.2 Flowmap Sistem Usulan — sisipkan diagram]

```mermaid
flowchart TB
  subgraph Admin
    A1([Mulai]) --> A2["Kelola pengguna, kategori, template form & poin uji (KF-02, 03, 05)"]
    A2 --> A3["Tambah alat & pasang form sekategori (KF-04, 06)"]
    A3 --> A4["Unduh & cetak QR, tempel di alat (KF-04)"]
    A5["Pantau dasbor & riwayat (KF-11, 12)"] --> A6([Selesai])
  end
  subgraph Penjadwal["Penjadwal Sistem"]
    J1["00.00 WITA: jalankan riwayat-pengecekan:generate (KF-07)"]
  end
  subgraph Petugas
    P1["Login (KF-01)"] --> P2["Scan QR alat (KF-08)"]
    P4["Isi checklist Terpenuhi/Tidak + catatan (KF-08)"]
    P5["Lihat riwayat pemeriksaan sendiri (KF-10)"]
  end
  subgraph Sistem
    S1["Buat riwayat 'tertunda' untuk setiap form terpasang (KF-07)"]
    S2{Alat ditemukan & punya form?}
    S4{Semua poin dijawab?}
    S5["Simpan riwayat, perbarui status alat (KF-08)"]
    S6["Buat PDF hasil & simpan di server (KF-09)"]
    S7["Perbarui dasbor & riwayat (KF-11, 12)"]
  end
  subgraph Drive["Google Drive"]
    G1["Terima & simpan PDF hasil (KF-09)"]
  end
  A4 --> J1 --> S1 --> P1
  P2 --> S2
  S2 -- Tidak --> P2
  S2 -- Ya --> P4
  P4 --> S4
  S4 -- Tidak --> P4
  S4 -- Ya --> S5 --> S6 --> S7
  S6 --> G1
  S6 --> P5
  S7 --> A5
```

Pada sistem usulan, admin menyiapkan data pengguna, kategori, template form dan poin uji, menambahkan alat, memasang form yang sekategori, serta mengunduh dan mencetak QR untuk ditempel pada alat (KF-02 sampai KF-06). Penjadwal Sistem menjalankan perintah riwayat-pengecekan:generate pukul 00.00 WITA untuk membuat riwayat berstatus tertunda bagi setiap form terpasang (KF-07). Petugas login, memindai QR alat, dan mengisi checklist Terpenuhi/Tidak beserta catatan (KF-01, KF-08). Sistem memeriksa bahwa alat ditemukan dan memiliki form serta seluruh poin terjawab; setelah itu sistem menyimpan riwayat, memperbarui status alat, membuat PDF hasil, dan mengunggahnya ke Google Drive (KF-09). Petugas dapat melihat riwayat pemeriksaannya sendiri (KF-10), sedangkan admin memantau dasbor dan riwayat tanpa rekap manual (KF-11, KF-12). Dibandingkan sistem berjalan, identitas alat dibaca dari QR, semua poin wajib diisi, pemeriksaan yang belum dikerjakan terlihat sebagai tertunda, status alat diperbarui langsung, dan arsip berupa PDF di Google Drive.

### 4.1.3 Flowmap per Aktor

Flowmap sistem usulan pada subbab 4.1.2 menggambarkan seluruh aktor dalam satu diagram. Agar alur kerja setiap peran lebih mudah dibaca, subbab ini memecahnya menjadi satu flowmap untuk setiap aktor sesuai BAB I, yaitu Admin, Petugas, Penjadwal Sistem, dan Google Drive. Setiap flowmap memuat langkah yang dikerjakan aktor tersebut beserta keputusan dan tanggapan sistem yang menentukan jalannya alur, dan diberi acuan kebutuhan fungsional (KF-xx) agar tetap sejalan dengan use case pada subbab 4.2. Nomor gambar memakai akhiran huruf (4.2a sampai 4.2d) karena keempatnya merupakan rincian dari Gambar 4.2.

#### 4.1.3.1 Flowmap Admin

[Gambar 4.2a Flowmap Admin — sisipkan diagram]

```mermaid
flowchart TB
  A1([Mulai]) --> A2["Login sebagai Admin (KF-01)"]
  A2 --> A3{"Kredensial benar & akun aktif?"}
  A3 -- Tidak --> A4["Tampilkan pesan galat"] --> A2
  A3 -- Ya --> A5["Dasbor: status alat, progres hari ini, grafik 7/30 hari (KF-12)"]
  A5 --> A6{"Pilih menu"}

  A6 -- Pengguna --> B1["Tambah / ubah pengguna, atur status aktif, reset kata sandi (KF-02)"]
  B1 --> B2{"Validasi lolos?"}
  B2 -- Tidak --> B1
  B2 -- Ya --> A7["Simpan data & tampilkan pesan sukses"]

  A6 -- Kategori --> C1["Tambah / ubah / hapus kategori; bila masih dipakai, pilih kategori tujuan (KF-03)"]
  C1 --> C2{"Validasi lolos?"}
  C2 -- Tidak --> C1
  C2 -- Ya --> A7

  A6 -- Alat --> D1["Tambah / ubah / hapus alat (KF-04)"]
  D1 --> D2{"Validasi lolos?"}
  D2 -- Tidak --> D1
  D2 -- Ya --> D3["Pasang form sekategori pada alat (KF-06)"]
  D3 --> D4["Unduh & cetak QR, tempel di alat (KF-04)"]
  D4 --> A7

  A6 -- Form --> E1["Buat / ubah template form beserta gambar panduan (KF-05)"]
  E1 --> E2{"Validasi lolos?"}
  E2 -- Tidak --> E1
  E2 -- Ya --> E3["Tambah / ubah / hapus poin uji (KF-05)"]
  E3 --> A7

  A6 -- Riwayat --> F1["Cari & filter kategori / status (KF-11)"]
  F1 --> F2["Buka detail riwayat: kode, alat, petugas, waktu, catatan"]
  F2 --> A6

  A7 --> A6
  A6 -- Keluar --> A8["Logout, sesi dihapus (KF-01)"] --> A9([Selesai])
```

Admin adalah pengelola data master dan pemantau hasil. Setelah login, admin masuk ke Dasbor lalu memilih menu yang dibutuhkan. Pada menu Pengguna, Kategori, Alat, dan Form, setiap perubahan divalidasi oleh sistem; bila gagal admin memperbaiki isian, bila lolos data disimpan dan admin kembali ke pemilihan menu. Pada menu Alat, setelah alat tersimpan admin memasang form sekategori dan mengunduh QR untuk ditempel di alat, sehingga alat siap diperiksa petugas dan dimasukkan ke daftar pemeriksaan harian. Menu Riwayat dan Dasbor bersifat hanya baca. Admin tidak mengisi checklist pemeriksaan; pengisian adalah tugas petugas.

#### 4.1.3.2 Flowmap Petugas

[Gambar 4.2b Flowmap Petugas — sisipkan diagram]

```mermaid
flowchart TB
  P1([Mulai]) --> P2["Login sebagai Petugas (KF-01)"]
  P2 --> P3{"Kredensial benar & akun aktif?"}
  P3 -- Tidak --> P4["Tampilkan pesan galat"] --> P2
  P3 -- Ya --> P5["Beranda: riwayat pemeriksaan sendiri, filter Hari Ini / 30 Hari Terakhir (KF-10)"]
  P5 --> P6{"Pilih tindakan"}
  P6 -- "Lihat detail riwayat" --> P7["Buka detail & catatan pemeriksaan"] --> P5
  P6 -- Keluar --> P8["Logout (KF-01)"] --> P9([Selesai])
  P6 -- "Scan alat" --> S1["Arahkan kamera ke QR alat (KF-08)"]
  S1 --> S2{"Alat ditemukan?"}
  S2 -- Tidak --> S3["Pesan: alat tidak ditemukan"] --> S1
  S2 -- Ya --> S4{"Alat punya form terpasang?"}
  S4 -- Tidak --> S5["Pesan: alat belum punya form"] --> S1
  S4 -- Ya --> S7["Tampilkan form terpasang pada alat, lalu pilih form yang diperiksa (KF-08)"]
  S7 --> S9["Lihat gambar panduan & daftar poin uji"]
  S9 --> S10["Isi checklist: jawab setiap poin Terpenuhi / Tidak, tambah catatan bila perlu"]
  S10 --> S11{"Semua poin terjawab?"}
  S11 -- Tidak --> S10
  S11 -- Ya --> S12["Simpan: sistem menentukan status, memperbarui alat, & mengarsipkan PDF (KF-08, KF-09)"]
  S12 --> S13["Pesan sukses"]
  S13 --> S14{"Periksa form lain pada alat ini?"}
  S14 -- Ya --> S7
  S14 -- Tidak --> P5
```

Petugas adalah pelaksana pemeriksaan di lapangan. Setelah login, petugas melihat riwayat pemeriksaannya sendiri pada Beranda (KF-10), lalu memilih Scan untuk memeriksa alat. Sistem membaca ID alat dari QR dan menolak alat yang tidak ditemukan atau belum memiliki form, sehingga petugas kembali ke Scan. Bila alat memiliki form terpasang, sistem menampilkan form tersebut dan petugas memilih form yang akan diperiksa, lalu mengisi checklist. Petugas wajib menjawab seluruh poin uji dan dapat menambahkan catatan. Setelah disimpan, sistem menentukan status hasil, memperbarui status alat, dan membuat arsip PDF secara otomatis, sedangkan petugas hanya menerima pesan sukses. Bila alat masih memiliki form lain yang perlu diperiksa, petugas kembali memilih form; bila tidak, petugas kembali ke Beranda.

#### 4.1.3.3 Flowmap Penjadwal Sistem

[Gambar 4.2c Flowmap Penjadwal Sistem — sisipkan diagram]

```mermaid
flowchart TB
  J1(["Mulai: pukul 00.00 WITA"]) --> J2["Jalankan riwayat-pengecekan:generate (withoutOverlapping, onOneServer) (KF-07)"]
  J2 --> J3["Catat log: proses dimulai"]
  J3 --> J4["Ambil 500 form_alat terpasang berikutnya"]
  J4 --> J5{"Terjadi galat?"}
  J5 -- Ya --> J6["Catat galat ke log & laporkan"]
  J6 --> J7["Perintah selesai dengan status gagal"]
  J5 -- Tidak --> J8["Sisipkan satu riwayat berstatus tertunda untuk setiap form"]
  J8 --> J9{"Masih ada form yang belum diproses?"}
  J9 -- Ya --> J4
  J9 -- Tidak --> J10["Catat jumlah riwayat & durasi ke log"]
  J10 --> J11["Perintah selesai dengan status sukses"]
  J7 --> J12([Selesai])
  J11 --> J12
```

Penjadwal Sistem adalah aktor waktu yang bekerja tanpa campur tangan pengguna. Setiap pukul 00.00 WITA penjadwal menjalankan perintah riwayat-pengecekan:generate (KF-07) yang mengambil seluruh form terpasang secara bertahap, 500 baris per putaran, lalu membuat satu riwayat berstatus tertunda untuk setiap form. Daftar tertunda inilah yang menandai pemeriksaan hari itu belum dikerjakan dan terhitung pada Dasbor admin. Bila terjadi galat, penjadwal mencatatnya ke log, melaporkannya, dan mengakhiri perintah dengan status gagal; bila berhasil, jumlah riwayat dan durasi proses dicatat ke log.

#### 4.1.3.4 Flowmap Google Drive

[Gambar 4.2d Flowmap Google Drive — sisipkan diagram]

```mermaid
flowchart TB
  subgraph Sistem["Sistem (pemicu)"]
    G1(["Mulai: checklist tersimpan"]) --> G2["Buat PDF A4 hasil pemeriksaan & simpan salinan di server (KF-09)"]
    G2 --> G3["Kirim PDF melalui GoogleDriveService"]
  end
  subgraph Drive["Google Drive"]
    G4{"Kredensial valid & koneksi tersedia?"}
    G4 -- Ya --> G5["Simpan PDF di folder laporan"]
    G5 --> G6["Kembalikan tautan file"]
  end
  G3 --> G4
  G6 --> G7["Sistem menerima tautan; arsip PDF lengkap"]
  G4 -- Tidak --> G8["Unggah gagal: galat dicatat ke log; salinan lokal & data riwayat tetap tersimpan"]
  G7 --> G9([Selesai])
  G8 --> G9
```

Google Drive adalah sistem eksternal yang berperan sebagai tempat arsip dokumen. Google Drive tidak memulai alur sendiri, tetapi dipanggil oleh sistem setelah checklist petugas tersimpan (KF-09). Sistem membuat PDF hasil pemeriksaan, menyimpan salinannya di server, lalu mengunggahnya. Bila kredensial valid dan koneksi tersedia, Google Drive menyimpan file pada folder laporan dan mengembalikan tautannya. Bila unggahan gagal, galat hanya dicatat ke log dan tidak membatalkan hasil pemeriksaan karena data riwayat dan salinan PDF di server sudah tersimpan.

## 4.2 Use Case Diagram

[Gambar 4.3 Use Case Diagram — sisipkan diagram]

```mermaid
flowchart LR
  Admin["Aktor: Admin"]
  Petugas["Aktor: Petugas"]
  Penjadwal["Aktor: Penjadwal Sistem (aktor waktu)"]
  Drive["Aktor: Google Drive (sistem eksternal)"]

  subgraph SYS["Sistem Informasi Monitoring Peralatan Keamanan Penerbangan"]
    UC01(["UC-01 Login & Logout"])
    UC02(["UC-02 Mengelola Pengguna"])
    UC03(["UC-03 Mengelola Kategori Alat"])
    UC04(["UC-04 Mengelola Alat & Mengunduh QR"])
    UC05(["UC-05 Mengelola Template Form & Poin Uji"])
    UC06(["UC-06 Memasang Form ke Alat"])
    UC07(["UC-07 Membuat Daftar Pemeriksaan Harian"])
    UC08(["UC-08 Melakukan Pemeriksaan Alat"])
    UC08a(["UC-08a Memindai QR Alat"])
    UC09(["UC-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive)"])
    UC10(["UC-10 Melihat Riwayat Pemeriksaan Pribadi"])
    UC11(["UC-11 Melihat Riwayat Pengecekan"])
    UC12(["UC-12 Melihat Dasbor"])
  end

  Admin --- UC01
  Admin --- UC02
  Admin --- UC03
  Admin --- UC04
  Admin --- UC05
  Admin --- UC06
  Admin --- UC11
  Admin --- UC12
  Petugas --- UC01
  Petugas --- UC08
  Petugas --- UC10
  Penjadwal --- UC07
  UC09 --- Drive

  UC03 -.->|"extend"| UC04
  UC03 -.->|"extend"| UC05
  UC08 -.->|"include"| UC08a
  UC08 -.->|"include"| UC09

  classDef aktor fill:#E8F1FB,stroke:#1D4E89,stroke-width:2px
  class Admin,Petugas,Penjadwal,Drive aktor
```

Use case diagram memuat empat aktor, yaitu Admin, Petugas, Penjadwal Sistem (aktor waktu), dan Google Drive (sistem eksternal), serta use case di dalam batas sistem Sistem Informasi Monitoring Peralatan Keamanan Penerbangan. Garis lurus menunjukkan asosiasi aktor dengan use case, sedangkan garis putus-putus berpanah menunjukkan relasi include dan extend. UC-03 meng-extend UC-04 dan UC-05 karena kategori dapat dikelola langsung dari modal Kelola Kategori pada halaman Alat dan Form. UC-08 meng-include UC-08a (Memindai QR Alat) yang selalu terjadi dan UC-09 (Mengarsipkan Hasil Pemeriksaan) yang selalu dijalankan setelah checklist tersimpan. UC-08a adalah langkah dari KF-08 sehingga tidak memiliki kebutuhan dan diagram tersendiri. Hubungan use case dengan kebutuhan fungsional dan aktor ditunjukkan pada Tabel 4.1.

**Tabel 4.1 Hubungan Use Case, Kebutuhan Fungsional, dan Aktor**

| Use Case | Berasal dari | Aktor |
| --- | --- | --- |
| UC-01 Login & Logout | KF-01 | Admin, Petugas |
| UC-02 Mengelola Pengguna | KF-02 | Admin |
| UC-03 Mengelola Kategori Alat | KF-03 | Admin |
| UC-04 Mengelola Alat & Mengunduh QR | KF-04 | Admin |
| UC-05 Mengelola Template Form & Poin Uji | KF-05 | Admin |
| UC-06 Memasang Form ke Alat | KF-06 | Admin |
| UC-07 Membuat Daftar Pemeriksaan Harian | KF-07 | Penjadwal Sistem |
| UC-08 Melakukan Pemeriksaan Alat (+ UC-08a) | KF-08 | Petugas |
| UC-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) | KF-09 | Google Drive (sekunder), dipicu dari UC-08 |
| UC-10 Melihat Riwayat Pemeriksaan Pribadi | KF-10 | Petugas |
| UC-11 Melihat Riwayat Pengecekan | KF-11 | Admin |
| UC-12 Melihat Dasbor | KF-12 | Admin |

## 4.3 Use Case Description

Setiap use case dijabarkan dalam satu tabel use case description yang memuat nama use case, aktor, tujuan, precondition, input, alur utama, output, postcondition, dan alternative/exception. Nomor langkah pada alur utama sama dengan urutan pada activity diagram (4.4) dan pesan pada sequence diagram (4.5). Alur utama untuk kebutuhan pengelolaan data memakai skenario Tambah, sedangkan Ubah dan Hapus dijelaskan pada alternative/exception.

**Tabel 4.2 Use Case Description UC-01 Login & Logout**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-01 Login & Logout |
| Aktor | Admin, Petugas |
| Tujuan | Masuk ke sistem sesuai peran dan keluar dari sesi |
| Precondition | Akun sudah dibuat admin dan berstatus aktif |
| Input | Username (id), kata sandi (password), dan opsional ingat saya |
| Alur Utama | 1. Pengguna membuka halaman login. 2. Mengisi username dan kata sandi lalu menekan Masuk. 3. Sistem memvalidasi isian wajib. 4. Sistem mencari pengguna aktif dan mencocokkan kata sandi. 5. Sistem membuat sesi dan meregenerasinya. 6. Sistem mengarahkan admin ke Dasbor dan petugas ke Beranda. 7. Setelah selesai, pengguna menekan Keluar. 8. Sistem menghapus sesi, meregenerasi token, dan menampilkan halaman login. |
| Output | Halaman Dasbor atau Beranda Petugas; halaman login setelah keluar |
| Postcondition | Pengguna terautentikasi (atau sesi berakhir setelah logout) |
| Alternatif/Exception | 3a. Isian kosong → pesan "wajib diisi". 4a. Username salah, kata sandi salah, atau akun nonaktif → pesan galat seragam, kembali ke halaman login. |

**Tabel 4.3 Use Case Description UC-02 Mengelola Pengguna**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-02 Mengelola Pengguna |
| Aktor | Admin |
| Tujuan | Menyediakan akun untuk admin dan petugas serta mengatur status aktifnya |
| Precondition | Admin login |
| Input | Username, nama, peran, kata sandi (minimal 8 karakter), status aktif, kata kunci cari |
| Alur Utama | 1. Admin membuka menu Pengguna. 2. Sistem menampilkan daftar pengguna (cari, urut nama, pagination). 3. Admin memilih Tambah dan mengisi data. 4. Admin menekan Simpan. 5. Sistem memvalidasi (username unik, alpha_dash, maksimal 20 karakter, peran valid, kata sandi minimal 8 karakter). 6. Sistem meng-hash kata sandi dan menyimpan pengguna dengan status aktif. 7. Sistem menampilkan pesan sukses. |
| Output | Akun baru di daftar pengguna |
| Postcondition | Pengguna dapat login (bila aktif) |
| Alternatif/Exception | 3a. Ubah: admin memilih pengguna → mengubah nama/peran/status aktif atau mengisi kata sandi baru (reset) → Simpan; kata sandi di-hash hanya bila diisi. 3b. Pengguna yang sedang login mengubah username sendiri → sistem login ulang dengan username baru. 5a. Validasi gagal → pesan galat. Akun tidak dapat dihapus. |

**Tabel 4.4 Use Case Description UC-03 Mengelola Kategori Alat**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-03 Mengelola Kategori Alat |
| Aktor | Admin |
| Tujuan | Mengelompokkan alat dan template form (X-Ray, ETD, HHMD, WTMD) |
| Precondition | Admin login; modal Kelola Kategori dibuka dari halaman Alat atau Form |
| Input | Nama kategori; kategori tujuan saat hapus |
| Alur Utama | 1. Admin membuka Kelola Kategori. 2. Sistem menampilkan daftar kategori beserta jumlah alat dan form yang memakainya. 3. Admin memilih Tambah dan mengisi nama. 4. Sistem memvalidasi nama. 5. Sistem menyimpan kategori. 6. Sistem menampilkan kategori terbaru. |
| Output | Daftar kategori terbarui |
| Postcondition | Kategori dapat dipilih pada alat dan template form |
| Alternatif/Exception | 3a. Ubah: admin mengganti nama kategori → langkah 4–6. 3b. Hapus: bila kategori masih dipakai alat/form, admin wajib memilih kategori tujuan; sistem memindahkan semua alat dan template form ke kategori tujuan, lalu menghapus kategori dalam satu transaksi. 3c. Hapus tanpa kategori tujuan padahal masih dipakai → ditolak dengan pesan galat. 4a. Validasi gagal → pesan galat. |

**Tabel 4.5 Use Case Description UC-04 Mengelola Alat & Mengunduh QR**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-04 Mengelola Alat & Mengunduh QR |
| Aktor | Admin |
| Tujuan | Menyediakan data alat sebagai objek pemeriksaan dan kode QR untuk ditempel di alat |
| Precondition | Admin login; minimal satu kategori alat ada |
| Input | ID alat, kategori, model, lokasi, deskripsi; kata kunci dan filter kategori/status |
| Alur Utama | 1. Admin membuka menu Alat. 2. Sistem menampilkan daftar alat (cari, filter kategori/status, pagination). 3. Admin memilih Tambah dan mengisi data. 4. Admin menekan Simpan. 5. Sistem memvalidasi (ID unik, alpha_dash, maksimal 20 karakter, kategori ada). 6. Sistem menyimpan alat dengan status awal bagus. 7. Sistem membuka halaman detail alat dengan pesan sukses. |
| Output | Alat baru di daftar |
| Postcondition | Alat tersimpan dan dapat dipasangi form serta diunduh QR-nya |
| Alternatif/Exception | 3a. Ubah: admin memilih alat → ubah data → simpan. 3b. Hapus: konfirmasi → sistem melepas form terpasang (riwayat tertunda dihapus, riwayat terisi tetap ada sebagai arsip) lalu menghapus alat dalam satu transaksi. 3c. Unduh QR: admin membuka detail alat → sistem menampilkan QR dari ID alat → admin menekan Unduh → browser menyimpan file JPG. 5a. Validasi gagal → pesan galat. |

**Tabel 4.6 Use Case Description UC-05 Mengelola Template Form & Poin Uji**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-05 Mengelola Template Form & Poin Uji |
| Aktor | Admin |
| Tujuan | Menyusun isi checklist (form dan poin uji) tiap kategori alat tanpa mengubah kode |
| Precondition | Admin login; minimal satu kategori alat ada |
| Input | Nama form, kategori, gambar panduan (PNG/JPG maksimal 5 MB, opsional); nama poin uji |
| Alur Utama | 1. Admin membuka menu Form. 2. Sistem menampilkan daftar template (filter kategori, jumlah tugas dan alat). 3. Admin memilih Tambah, mengisi nama, kategori, dan gambar. 4. Sistem memvalidasi isian. 5. Sistem menyimpan gambar ke penyimpanan publik dan menyimpan template. 6. Sistem membuka halaman Tugas template tersebut. 7. Admin menambah poin uji (nama) dan menyimpan. 8. Sistem memvalidasi dan menyimpan poin uji di bawah template. |
| Output | Template form beserta poin ujinya |
| Postcondition | Template dapat dipasang ke alat sekategori (UC-06) |
| Alternatif/Exception | 3a. Ubah template: ganti nama/kategori, ganti atau hapus gambar. 7a. Ubah/hapus poin uji. 3b. Hapus template: sistem melepasnya dari semua alat, menghapus poin uji dan gambar yang tidak dipakai template lain dalam satu transaksi; riwayat terisi tetap ada. 4a/8a. Validasi gagal → pesan galat. |

**Tabel 4.7 Use Case Description UC-06 Memasang Form ke Alat**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-06 Memasang Form ke Alat |
| Aktor | Admin |
| Tujuan | Menentukan form yang harus diperiksa pada setiap alat |
| Precondition | Admin login; alat dan template form sekategori sudah ada |
| Input | Alat; satu atau lebih template form |
| Alur Utama | 1. Admin membuka detail alat lalu Kelola Form. 2. Sistem menampilkan form terpasang dan template sekategori yang belum terpasang. 3. Admin memilih Tambah Form, mencentang template, lalu Simpan. 4. Sistem memastikan template sekategori dan belum terpasang pada alat itu. 5. Sistem menyimpan baris form_alat untuk tiap template. 6. Sistem menampilkan pesan sukses. |
| Output | Daftar form pada alat terbarui |
| Postcondition | Form masuk daftar pemeriksaan harian berikutnya (UC-07) dan dapat dipilih petugas |
| Alternatif/Exception | 3a. Lihat tugas: admin membuka form terpasang → sistem menampilkan poin uji (hanya baca). 3b. Lepas form: admin memilih form terpasang → Lepas → konfirmasi; sistem menghapus riwayat tertunda, lalu menghapus form_alat bila belum memiliki riwayat terisi atau mengosongkan id_alat-nya bila sudah (riwayat terisi tetap tersimpan). 4a. Beda kategori atau sudah terpasang → ditolak dengan pesan galat. |

**Tabel 4.8 Use Case Description UC-07 Membuat Daftar Pemeriksaan Harian**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-07 Membuat Daftar Pemeriksaan Harian |
| Aktor | Penjadwal Sistem (aktor waktu) |
| Tujuan | Membuat daftar pemeriksaan yang harus dikerjakan hari itu sehingga pemeriksaan yang terlewat terlihat |
| Precondition | Laravel Scheduler aktif (cron) |
| Input | Waktu 00.00 WITA |
| Alur Utama | 1. Penjadwal menjalankan riwayat-pengecekan:generate (withoutOverlapping, onOneServer). 2. Sistem mencatat log dimulai. 3. Sistem mengambil semua form_alat yang masih terpasang per 500 baris. 4. Sistem menyisipkan satu riwayat_pengecekan berstatus tertunda untuk setiap form. 5. Sistem mencatat jumlah dan durasi ke log dan menyelesaikan perintah dengan status sukses. |
| Output | Baris riwayat_pengecekan berstatus tertunda |
| Postcondition | Daftar pemeriksaan hari ini tersedia dan terhitung di Dasbor (UC-12) |
| Alternatif/Exception | 4a. Terjadi galat → dicatat ke log, dilaporkan, dan perintah mengembalikan status gagal. Di lingkungan lokal, jadwal berjalan tiap 10 detik untuk keperluan uji. |

**Tabel 4.9 Use Case Description UC-08 Melakukan Pemeriksaan Alat**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-08 Melakukan Pemeriksaan Alat (termasuk UC-08a Memindai QR Alat) |
| Aktor | Petugas |
| Tujuan | Mencatat hasil pemeriksaan satu form pada satu alat, dari pemindaian QR sampai status alat terbarui |
| Precondition | Petugas login; QR tertempel di alat; izin kamera diberikan; alat memiliki form terpasang |
| Input | Gambar QR, jawaban setiap poin uji (Terpenuhi/Tidak), catatan (opsional, maksimal 1000 karakter; wajib bila ada poin "Tidak") |
| Alur Utama | 1. Petugas membuka menu Scan. 2. (UC-08a) Kamera membaca QR, sistem mengambil ID alat (ID polos atau segmen terakhir URL) lalu mengirimkannya ke server. 3. Sistem memvalidasi format kode dan memastikan alat terdaftar. 4. Sistem mengenkripsi ID alat menjadi token, lalu mengarahkan Petugas ke URL pemeriksaan yang memuat token tersebut sehingga ID asli tidak tampil pada URL. 5. Sistem mendekripsi token, mencari alat beserta form terpasang, lalu membuka form pemeriksaan (ID form juga berupa token terenkripsi pada URL). 6. Sistem menampilkan nama alat, gambar panduan, dan daftar poin uji. 7. Petugas menjawab setiap poin, menambah catatan bila perlu, lalu menekan Simpan. 8. Sistem mendekripsi token form dan memvalidasi semua poin terjawab. 9. Sistem menentukan status hasil (kurang_bagus bila ada satu "Tidak", selain itu bagus). 10. Dalam satu transaksi, sistem memperbarui riwayat tertunda terbaru (atau membuat baru), mengisi petugas dan waktu, lalu memperbarui status alat (perlu_perbaikan bila ada satu "Tidak", selain itu bagus). 11. Sistem menjalankan UC-09 Mengarsipkan Hasil Pemeriksaan. 12. Sistem menampilkan pesan sukses dan kembali ke Beranda. |
| Output | Riwayat tersimpan, status alat terbarui, pesan sukses |
| Postcondition | Riwayat tidak lagi tertunda; muncul pada riwayat admin (UC-11), riwayat petugas (UC-10), dan dasbor (UC-12) |
| Alternatif/Exception | 3a. Format kode QR tidak valid → kembali ke Scan dengan pesan "Format kode QR alat tidak valid." 3b. Alat tidak terdaftar → kembali ke Scan dengan pesan. 5a. Token pada URL tidak valid atau telah dimodifikasi → kembali ke Scan dengan pesan "Tautan alat tidak valid atau telah dimodifikasi." 5b. Alat belum punya form → kembali ke Scan dengan pesan. 8a. Ada poin kosong → kembali ke form dengan pesan "Semua poin pengecekan wajib diisi." 8b. Ada poin "Tidak" tetapi catatan kosong → kembali ke form dengan pesan "Catatan wajib diisi karena terdapat item yang kurang bagus." 8c. Form yang sama sudah disimpan oleh Petugas yang sama dalam 15 detik terakhir → tidak disimpan ulang, kembali ke Beranda dengan pesan "Laporan pengecekan sebelumnya sudah tersimpan." |

**Tabel 4.10 Use Case Description UC-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive)**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) |
| Aktor | Google Drive (sekunder); dipicu otomatis dari UC-08 oleh Petugas |
| Tujuan | Mengganti arsip kertas dengan dokumen PDF yang tersimpan di server dan Google Drive |
| Precondition | Checklist sudah tersimpan (UC-08 langkah 9 berhasil); kredensial Google Drive terpasang |
| Input | Riwayat yang baru tersimpan, alat, template form, poin uji, jawaban, catatan, petugas |
| Alur Utama | 1. Sistem mengambil lokasi gambar panduan (bila ada). 2. Sistem membuat PDF A4 dari tampilan pdf-hasil-pengecekan (DomPDF) berisi kode laporan, data alat, petugas, waktu, tabel jawaban, dan catatan. 3. Sistem menamai file Y-m-d_H-i_{id_alat}_{kode}.pdf. 4. Sistem menyimpan salinan di storage/app/public/laporan-pdf. 5. Sistem mengunggah PDF ke folder Google Drive melalui GoogleDriveService. 6. Google Drive menyimpan file dan mengembalikan tautannya. |
| Output | File PDF di server dan di Google Drive |
| Postcondition | Hasil pemeriksaan terdokumentasi; data di basis data tidak terpengaruh oleh hasil unggah |
| Alternatif/Exception | 5a. Unggah gagal (kredensial salah, koneksi putus) → galat dicatat ke log; salinan lokal dan data riwayat tetap tersimpan. |

**Tabel 4.11 Use Case Description UC-10 Melihat Riwayat Pemeriksaan Pribadi**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-10 Melihat Riwayat Pemeriksaan Pribadi |
| Aktor | Petugas |
| Tujuan | Memastikan pemeriksaan yang dikerjakan sendiri sudah tercatat |
| Precondition | Petugas login |
| Input | Filter Hari Ini / 30 Hari Terakhir |
| Alur Utama | 1. Petugas membuka Beranda. 2. Sistem mengambil riwayat milik petugas yang login dengan status selain tertunda (filter bawaan: hari ini). 3. Sistem menampilkan kartu riwayat (alat, form, status, waktu), terbaru di atas. 4. Petugas membuka detail untuk melihat catatan. |
| Output | Daftar riwayat pribadi |
| Postcondition | - (hanya baca) |
| Alternatif/Exception | 1a. Petugas memilih filter 30 Hari Terakhir → sistem menampilkan riwayat miliknya sejak 30 hari ke belakang (riwayat yang lebih lama tidak ditampilkan). 2a. Belum ada riwayat → tampil keadaan kosong. |

**Tabel 4.12 Use Case Description UC-11 Melihat Riwayat Pengecekan**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-11 Melihat Riwayat Pengecekan |
| Aktor | Admin |
| Tujuan | Menelusuri hasil pemeriksaan semua alat dan petugas |
| Precondition | Admin login |
| Input | Kata kunci, kategori, status, halaman |
| Alur Utama | 1. Admin membuka menu Riwayat. 2. Sistem menampilkan riwayat terbaru (25 per halaman). 3. Admin mengetik kata kunci atau memilih filter kategori dan status. 4. Sistem menjalankan pencarian dan filter. 5. Sistem menampilkan tabel riwayat dengan badge status. 6. Admin membuka modal detail (kode CHK-YYYYMMDD-NNN, alat, form, petugas, waktu, status, catatan). |
| Output | Tabel riwayat dan modal detail |
| Postcondition | - (hanya baca; riwayat tidak dapat diubah atau dihapus dari antarmuka) |
| Alternatif/Exception | 4a. Tidak ada hasil → tampil keadaan kosong. Riwayat yang alat, form, atau petugasnya sudah dihapus tetap tampil dengan tanda "-". |

**Tabel 4.13 Use Case Description UC-12 Melihat Dasbor**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-12 Melihat Dasbor |
| Aktor | Admin |
| Tujuan | Melihat ringkasan kondisi alat dan progres pemeriksaan dalam satu tampilan |
| Precondition | Admin login |
| Input | Periode 7 atau 30 hari |
| Alur Utama | 1. Admin membuka Dasbor (periode bawaan 7 hari). 2. Sistem menghitung jumlah alat per status. 3. Sistem menghitung progres form hari ini (tertunda, bagus, kurang bagus). 4. Sistem menghitung jumlah form terisi per hari selama periode. 5. Sistem mengambil lima pengguna aktif. 6. Sistem menampilkan donat status alat, donat progres hari ini, grafik garis, dan daftar pengguna aktif. |
| Output | Kartu dan grafik ringkasan |
| Postcondition | - (hanya baca) |
| Alternatif/Exception | 1a. Admin memilih periode 30 hari → langkah 4 dihitung ulang untuk 30 hari. |

## 4.4 Activity Diagram

Setiap use case digambarkan dalam satu activity diagram (AD-01 sampai AD-12) dengan judul sama dengan nama kebutuhan fungsional. Diagram diturunkan dari use case description pada 4.3, sehingga urutan aktivitas, percabangan, dan pengecualiannya sama dengan Alur Utama dan Alternatif/Exception pada tabel use case yang bersangkutan.

Notasi mengikuti UML. Lingkaran hitam penuh adalah initial node dan hanya ada satu pada tiap diagram. Lingkaran bersusun (bullseye) adalah final node dan boleh lebih dari satu karena satu use case dapat berakhir normal atau berakhir karena pengecualian. Persegi bersudut bulat adalah aktivitas yang dinamai dengan kata kerja diikuti kata benda. Belah ketupat berisi pertanyaan adalah decision, dan setiap cabang keluarnya diberi guard dalam kurung siku. Belah ketupat kosong adalah merge, yaitu titik cabang-cabang bertemu kembali atau tempat alur berulang kembali. Anak panah adalah transisi, dan swimlane memisahkan aktivitas aktor dari aktivitas sistem. Tidak ada fork dan join karena seluruh langkah pada use case sistem ini berjalan berurutan, bukan paralel.

[Gambar 4.4 Activity Diagram Login & Logout — sisipkan diagram]

```mermaid
flowchart TB
    subgraph PGN["Pengguna"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka halaman login"])
        A2(["Isi username dan kata sandi lalu tekan Masuk"])
        A10(["Tekan Keluar"])
    end
    subgraph SIS["Sistem"]
        A3(["Validasi isian wajib"])
        D1{"Isian lengkap?"}
        A4(["Tampilkan pesan wajib diisi"])
        E1@{ shape: fr-circ, label: "end" }
        A5(["Cari pengguna aktif dan cocokkan kata sandi"])
        D2{"Kredensial valid?"}
        A6(["Tampilkan pesan galat seragam"])
        E2@{ shape: fr-circ, label: "end" }
        A7(["Buat sesi dan regenerasi sesi"])
        D3{"Peran pengguna?"}
        A8(["Arahkan admin ke Dasbor"])
        A9(["Arahkan petugas ke Beranda"])
        M1{ }
        A11(["Hapus sesi dan regenerasi token"])
        A12(["Tampilkan halaman login"])
        E3@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> A3 --> D1
    D1 -->|"[isian kosong]"| A4 --> E1
    D1 -->|"[isian lengkap]"| A5 --> D2
    D2 -->|"[username salah, kata sandi salah, atau akun nonaktif]"| A6 --> E2
    D2 -->|"[kredensial valid]"| A7 --> D3
    D3 -->|"[admin]"| A8 --> M1
    D3 -->|"[petugas]"| A9 --> M1
    M1 --> A10 --> A11 --> A12 --> E3
```

AD-01 menunjukkan pengguna membuka halaman login, mengisi username dan kata sandi, lalu menekan Masuk. Sistem memvalidasi isian wajib; bila ada yang kosong, pesan wajib diisi ditampilkan dan alur berakhir. Bila lengkap, sistem mencari pengguna aktif dan mencocokkan kata sandi. Username salah, kata sandi salah, atau akun nonaktif menghasilkan pesan galat yang seragam. Bila kredensial valid, sistem membuat sesi dan meregenerasinya, lalu mengarahkan admin ke Dasbor dan petugas ke Beranda. Setelah selesai, pengguna menekan Keluar, sistem menghapus sesi, meregenerasi token, dan menampilkan halaman login.

[Gambar 4.5 Activity Diagram Mengelola Pengguna — sisipkan diagram]

```mermaid
flowchart TB
    subgraph ADM["Admin"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka menu Pengguna"])
        D1{"Aksi yang dipilih?"}
        A3(["Pilih Tambah lalu isi data pengguna"])
        A4(["Pilih pengguna lalu ubah data atau isi kata sandi baru"])
        M1{ }
        A5(["Tekan Simpan"])
    end
    subgraph SIS["Sistem"]
        A2(["Tampilkan daftar pengguna"])
        A6(["Validasi data pengguna"])
        D2{"Data valid?"}
        A7(["Tampilkan pesan galat"])
        E1@{ shape: fr-circ, label: "end" }
        D3{"Kata sandi diisi?"}
        A8(["Hash kata sandi"])
        M2{ }
        A9(["Simpan data pengguna"])
        D4{"Username akun sendiri diubah?"}
        A10(["Login ulang dengan username baru"])
        M3{ }
        A11(["Tampilkan pesan sukses"])
        E2@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> D1
    D1 -->|"[Tambah]"| A3 --> M1
    D1 -->|"[Ubah]"| A4 --> M1
    M1 --> A5 --> A6 --> D2
    D2 -->|"[data tidak valid]"| A7 --> E1
    D2 -->|"[data valid]"| D3
    D3 -->|"[kata sandi diisi]"| A8 --> M2
    D3 -->|"[kata sandi kosong]"| M2
    M2 --> A9 --> D4
    D4 -->|"[ya]"| A10 --> M3
    D4 -->|"[tidak]"| M3
    M3 --> A11 --> E2
```

AD-02 menunjukkan admin membuka menu Pengguna dan sistem menampilkan daftar pengguna (cari, urut nama, pagination). Admin memilih Tambah untuk mengisi data pengguna baru atau Ubah untuk mengganti nama, peran, status aktif, atau mengisi kata sandi baru, lalu menekan Simpan. Sistem memvalidasi data; bila tidak valid ditampilkan pesan galat. Bila valid, kata sandi di-hash hanya jika diisi, data disimpan, dan sistem melakukan login ulang bila pengguna yang sedang login mengubah username-nya sendiri. Alur diakhiri pesan sukses. Akun tidak dapat dihapus sehingga tidak ada cabang hapus.

[Gambar 4.6 Activity Diagram Mengelola Kategori Alat — sisipkan diagram]

```mermaid
flowchart TB
    subgraph ADM["Admin"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka Kelola Kategori"])
        D1{"Aksi yang dipilih?"}
        A3(["Pilih Tambah lalu isi nama kategori"])
        A4(["Pilih kategori lalu ganti nama"])
        A5(["Pilih kategori yang dihapus"])
        A6(["Pilih kategori tujuan"])
    end
    subgraph SIS["Sistem"]
        A2(["Tampilkan daftar kategori beserta jumlah pemakainya"])
        M1{ }
        A7(["Validasi nama kategori"])
        D2{"Nama valid?"}
        A8(["Tampilkan pesan galat"])
        E1@{ shape: fr-circ, label: "end" }
        A9(["Simpan kategori"])
        D3{"Kategori masih dipakai alat atau form?"}
        D4{"Kategori tujuan dipilih?"}
        A10(["Tolak penghapusan dengan pesan galat"])
        E2@{ shape: fr-circ, label: "end" }
        A11(["Pindahkan alat dan template form ke kategori tujuan"])
        M2{ }
        A12(["Hapus kategori"])
        M3{ }
        A13(["Tampilkan kategori terbaru"])
        E3@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> D1
    D1 -->|"[Tambah]"| A3 --> M1
    D1 -->|"[Ubah]"| A4 --> M1
    D1 -->|"[Hapus]"| A5 --> D3
    M1 --> A7 --> D2
    D2 -->|"[nama tidak valid]"| A8 --> E1
    D2 -->|"[nama valid]"| A9 --> M3
    D3 -->|"[masih dipakai]"| A6 --> D4
    D3 -->|"[tidak dipakai]"| M2
    D4 -->|"[kategori tujuan kosong]"| A10 --> E2
    D4 -->|"[kategori tujuan dipilih]"| A11 --> M2
    M2 --> A12 --> M3
    M3 --> A13 --> E3
```

AD-03 menunjukkan pengelolaan kategori dari modal Kelola Kategori. Sistem menampilkan daftar kategori beserta jumlah alat dan form yang memakainya. Pada Tambah dan Ubah, nama kategori divalidasi lalu disimpan; nama yang tidak valid menghasilkan pesan galat. Pada Hapus, bila kategori masih dipakai alat atau form, admin wajib memilih kategori tujuan; tanpa kategori tujuan penghapusan ditolak, sedangkan bila dipilih sistem memindahkan alat dan template form ke kategori tujuan sebelum kategori dihapus dalam satu transaksi. Kategori yang tidak dipakai langsung dihapus. Alur diakhiri dengan tampilan kategori terbaru.

[Gambar 4.7 Activity Diagram Mengelola Alat & Mengunduh QR — sisipkan diagram]

```mermaid
flowchart TB
    subgraph ADM["Admin"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka menu Alat"])
        D1{"Aksi yang dipilih?"}
        A3(["Pilih Tambah lalu isi data alat"])
        A4(["Pilih alat lalu ubah data alat"])
        M1{ }
        A5(["Tekan Simpan"])
        A6(["Pilih alat lalu konfirmasi hapus"])
        A7(["Buka detail alat"])
        A8(["Tekan Unduh"])
    end
    subgraph SIS["Sistem"]
        A2(["Tampilkan daftar alat"])
        A9(["Validasi data alat"])
        D2{"Data valid?"}
        A10(["Tampilkan pesan galat"])
        E1@{ shape: fr-circ, label: "end" }
        A11(["Simpan data alat"])
        A12(["Tampilkan detail alat dan pesan sukses"])
        E2@{ shape: fr-circ, label: "end" }
        A13(["Lepas form terpasang dan hapus riwayat tertunda"])
        A14(["Hapus alat"])
        E3@{ shape: fr-circ, label: "end" }
        A15(["Tampilkan QR dari ID alat"])
        A16(["Simpan QR sebagai file JPG"])
        E4@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> D1
    D1 -->|"[Tambah]"| A3 --> M1
    D1 -->|"[Ubah]"| A4 --> M1
    D1 -->|"[Hapus]"| A6 --> A13 --> A14 --> E3
    D1 -->|"[Unduh QR]"| A7 --> A15 --> A8 --> A16 --> E4
    M1 --> A5 --> A9 --> D2
    D2 -->|"[data tidak valid]"| A10 --> E1
    D2 -->|"[data valid]"| A11 --> A12 --> E2
```

AD-04 menunjukkan admin mengelola alat dari menu Alat. Pada Tambah dan Ubah, data divalidasi; bila valid, alat disimpan (alat baru berstatus awal bagus) lalu sistem membuka detail alat dengan pesan sukses. Pada Hapus, sistem melepas form terpasang beserta riwayat tertunda lalu menghapus alat dalam satu transaksi, sedangkan riwayat terisi tetap tersimpan sebagai arsip. Pada Unduh QR, admin membuka detail alat, sistem menampilkan QR dari ID alat, dan setelah admin menekan Unduh, file JPG disimpan oleh browser.

[Gambar 4.8 Activity Diagram Mengelola Template Form & Poin Uji — sisipkan diagram]

```mermaid
flowchart TB
    subgraph ADM["Admin"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka menu Form"])
        D1{"Aksi yang dipilih?"}
        A3(["Pilih Tambah lalu isi nama, kategori, dan gambar panduan"])
        A4(["Pilih template lalu ubah nama, kategori, atau gambar panduan"])
        A5(["Pilih template lalu konfirmasi hapus"])
        M1{ }
        A6(["Tekan Simpan"])
        M2{ }
        A11(["Tambah, ubah, atau hapus poin uji lalu tekan Simpan"])
        D4{"Masih mengelola poin uji?"}
    end
    subgraph SIS["Sistem"]
        A2(["Tampilkan daftar template"])
        A7(["Validasi isian template"])
        D2{"Isian valid?"}
        A8(["Tampilkan pesan galat"])
        E1@{ shape: fr-circ, label: "end" }
        A9(["Simpan gambar ke penyimpanan publik dan simpan template"])
        A10(["Buka halaman Tugas template"])
        A12(["Validasi poin uji"])
        D3{"Nama poin uji valid?"}
        A13(["Tampilkan pesan galat poin uji"])
        A14(["Simpan poin uji di bawah template"])
        M3{ }
        E2@{ shape: fr-circ, label: "end" }
        A15(["Lepas template dari semua alat"])
        A16(["Hapus poin uji dan template"])
        A17(["Hapus gambar yang tidak dipakai template lain"])
        E3@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> D1
    D1 -->|"[Tambah]"| A3 --> M1
    D1 -->|"[Ubah]"| A4 --> M1
    D1 -->|"[Hapus]"| A5 --> A15 --> A16 --> A17 --> E3
    M1 --> A6 --> A7 --> D2
    D2 -->|"[isian tidak valid]"| A8 --> E1
    D2 -->|"[isian valid]"| A9 --> A10 --> M2
    M2 --> A11 --> A12 --> D3
    D3 -->|"[nama poin tidak valid]"| A13 --> M3
    D3 -->|"[nama poin valid]"| A14 --> M3
    M3 --> D4
    D4 -->|"[ya]"| M2
    D4 -->|"[tidak]"| E2
```

AD-05 menunjukkan admin mengelola template form dari menu Form. Pada Tambah dan Ubah, isian divalidasi; bila valid, sistem menyimpan gambar panduan ke penyimpanan publik, menyimpan template, dan membuka halaman Tugas template. Di halaman itu admin menambah, mengubah, atau menghapus poin uji secara berulang. Setiap poin divalidasi, lalu disimpan atau ditolak dengan pesan galat, dan pengulangan berhenti saat admin tidak lagi mengelola poin uji. Pada Hapus, sistem melepas template dari semua alat, menghapus poin uji dan template, serta gambar yang tidak dipakai template lain dalam satu transaksi, sedangkan riwayat terisi tetap tersimpan.

[Gambar 4.9 Activity Diagram Memasang Form ke Alat — sisipkan diagram]

```mermaid
flowchart TB
    subgraph ADM["Admin"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka detail alat lalu pilih Kelola Form"])
        D1{"Aksi yang dipilih?"}
        A3(["Pilih Tambah Form, centang template, lalu tekan Simpan"])
        A8(["Pilih form terpasang untuk melihat tugas"])
        A10(["Pilih form terpasang lalu tekan Lepas dan konfirmasi"])
    end
    subgraph SIS["Sistem"]
        A2(["Tampilkan form terpasang dan template sekategori yang belum terpasang"])
        A4(["Periksa kategori dan status pemasangan template"])
        D2{"Template sekategori dan belum terpasang?"}
        A5(["Tampilkan pesan galat"])
        E1@{ shape: fr-circ, label: "end" }
        A6(["Simpan form_alat untuk tiap template"])
        A7(["Tampilkan pesan sukses"])
        E2@{ shape: fr-circ, label: "end" }
        A9(["Tampilkan poin uji hanya baca"])
        E3@{ shape: fr-circ, label: "end" }
        A11(["Hapus riwayat tertunda"])
        D3{"Form punya riwayat terisi?"}
        A12(["Hapus form_alat"])
        A13(["Kosongkan id_alat pada form_alat"])
        E4@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> D1
    D1 -->|"[Pasang]"| A3 --> A4 --> D2
    D1 -->|"[Lihat tugas]"| A8 --> A9 --> E3
    D1 -->|"[Lepas]"| A10 --> A11 --> D3
    D2 -->|"[beda kategori atau sudah terpasang]"| A5 --> E1
    D2 -->|"[sekategori dan belum terpasang]"| A6 --> A7 --> E2
    D3 -->|"[belum ada riwayat terisi]"| A12 --> E4
    D3 -->|"[sudah ada riwayat terisi]"| A13 --> E4
```

AD-06 menunjukkan admin mengelola form pada satu alat dari halaman Kelola Form. Pada Pasang, sistem menerima template hanya bila sekategori dengan alat dan belum terpasang; bila lolos, form_alat disimpan untuk tiap template dan pesan sukses ditampilkan, bila tidak ditampilkan pesan galat. Pada Lihat tugas, sistem menampilkan poin uji form terpasang secara hanya baca. Pada Lepas, sistem menghapus riwayat tertunda lalu menghapus form_alat bila belum memiliki riwayat terisi, atau mengosongkan id_alat-nya bila sudah, sehingga riwayat terisi tetap tersimpan.

[Gambar 4.10 Activity Diagram Membuat Daftar Pemeriksaan Harian — sisipkan diagram]

```mermaid
flowchart TB
    subgraph JDW["Penjadwal Sistem"]
        S@{ shape: f-circ, label: "start" }
        A1(["Jalankan perintah riwayat-pengecekan:generate pukul 00.00 WITA"])
    end
    subgraph SIS["Sistem"]
        A2(["Catat log dimulai"])
        M1{ }
        A3(["Ambil form_alat terpasang per 500 baris"])
        A4(["Sisipkan riwayat tertunda untuk setiap form"])
        D1{"Terjadi galat?"}
        A5(["Catat galat ke log dan laporkan"])
        A6(["Kembalikan status gagal"])
        E1@{ shape: fr-circ, label: "end" }
        D2{"Masih ada batch?"}
        A7(["Catat jumlah dan durasi ke log"])
        A8(["Selesaikan perintah dengan status sukses"])
        E2@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> M1 --> A3 --> A4 --> D1
    D1 -->|"[terjadi galat]"| A5 --> A6 --> E1
    D1 -->|"[tidak ada galat]"| D2
    D2 -->|"[masih ada batch]"| M1
    D2 -->|"[semua batch selesai]"| A7 --> A8 --> E2
```

AD-07 menunjukkan Penjadwal Sistem menjalankan perintah riwayat-pengecekan:generate pukul 00.00 WITA (tanpa tumpang tindih dan hanya pada satu server). Sistem mencatat log dimulai, mengambil form_alat yang masih terpasang per 500 baris, dan menyisipkan satu riwayat berstatus tertunda untuk setiap form. Pengambilan dan penyisipan diulang selama masih ada batch. Bila terjadi galat, galat dicatat ke log, dilaporkan, dan perintah mengembalikan status gagal. Bila semua batch selesai, jumlah dan durasi dicatat ke log dan perintah selesai dengan status sukses.

[Gambar 4.11 Activity Diagram Melakukan Pemeriksaan Alat — sisipkan diagram]

```mermaid
flowchart TB
    subgraph PTG["Petugas"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka menu Scan"])
        A2(["Arahkan kamera ke QR alat"])
        M1{ }
        A16(["Jawab poin uji dengan Terpenuhi atau Tidak"])
        D5{"Masih ada poin uji lain?"}
        A17(["Isi catatan bila perlu"])
        A18(["Tekan Simpan"])
    end
    subgraph SIS["Sistem"]
        A3(["Baca QR dan ambil ID alat"])
        A4(["Validasi format kode"])
        D1{"Format kode valid?"}
        A5(["Tampilkan pesan format kode tidak valid"])
        E1@{ shape: fr-circ, label: "end" }
        A6(["Periksa alat terdaftar"])
        D2{"Alat terdaftar?"}
        A7(["Tampilkan pesan alat tidak terdaftar"])
        E2@{ shape: fr-circ, label: "end" }
        A8(["Enkripsi ID alat menjadi token dan arahkan ke URL pemeriksaan"])
        A9(["Dekripsi token lalu cari alat beserta form terpasang"])
        D3{"Token valid?"}
        A10(["Tampilkan pesan tautan tidak valid"])
        E3@{ shape: fr-circ, label: "end" }
        D4{"Alat punya form?"}
        A11(["Tampilkan pesan alat belum punya form"])
        E4@{ shape: fr-circ, label: "end" }
        A12(["Buka form pemeriksaan"])
        A13(["Tampilkan nama alat, gambar panduan, dan poin uji"])
        A19(["Dekripsi token form dan validasi poin terjawab"])
        D6{"Semua poin terjawab?"}
        A20(["Tampilkan pesan semua poin wajib diisi"])
        D7{"Catatan terisi bila ada poin Tidak?"}
        A21(["Tampilkan pesan catatan wajib diisi"])
        D8{"Form sudah disimpan dalam 15 detik terakhir?"}
        A22(["Tampilkan pesan laporan sudah tersimpan dan kembali ke Beranda"])
        E5@{ shape: fr-circ, label: "end" }
        D9{"Ada poin Tidak?"}
        A23(["Tetapkan status riwayat kurang_bagus dan status alat perlu_perbaikan"])
        A24(["Tetapkan status riwayat bagus dan status alat bagus"])
        M2{ }
        A25(["Perbarui riwayat tertunda atau buat riwayat baru, isi petugas dan waktu"])
        A26(["Perbarui status alat"])
        A27(["Arsipkan hasil pemeriksaan UC-09"])
        A28(["Tampilkan pesan sukses dan kembali ke Beranda"])
        E6@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> A3 --> A4 --> D1
    D1 -->|"[format tidak valid]"| A5 --> E1
    D1 -->|"[format valid]"| A6 --> D2
    D2 -->|"[alat tidak terdaftar]"| A7 --> E2
    D2 -->|"[alat terdaftar]"| A8 --> A9 --> D3
    D3 -->|"[token tidak valid atau dimodifikasi]"| A10 --> E3
    D3 -->|"[token valid]"| D4
    D4 -->|"[belum punya form]"| A11 --> E4
    D4 -->|"[punya form]"| A12 --> A13 --> M1
    M1 --> A16 --> D5
    D5 -->|"[masih ada]"| M1
    D5 -->|"[semua sudah dijawab]"| A17 --> A18 --> A19 --> D6
    D6 -->|"[ada poin kosong]"| A20 --> M1
    D6 -->|"[semua terjawab]"| D7
    D7 -->|"[ada poin Tidak, catatan kosong]"| A21 --> M1
    D7 -->|"[catatan sesuai]"| D8
    D8 -->|"[sudah disimpan oleh petugas yang sama]"| A22 --> E5
    D8 -->|"[belum disimpan]"| D9
    D9 -->|"[ada poin Tidak]"| A23 --> M2
    D9 -->|"[semua Terpenuhi]"| A24 --> M2
    M2 --> A25 --> A26 --> A27 --> A28 --> E6
```

AD-08 menunjukkan alur pemeriksaan oleh petugas, mulai dari menu Scan dan pemindaian QR (UC-08a). Sistem membaca QR, mengambil ID alat, lalu memvalidasi format kode dan memastikan alat terdaftar; format tidak valid atau alat tidak terdaftar mengembalikan petugas ke Scan dengan pesan. Sistem lalu mengenkripsi ID alat menjadi token pada URL, mendekripsinya kembali, dan mencari alat beserta form terpasang; token yang tidak valid atau alat tanpa form juga mengembalikan petugas ke Scan. Bila lolos, sistem membuka form dan menampilkan nama alat, gambar panduan, serta poin uji. Petugas menjawab setiap poin secara berulang, mengisi catatan bila perlu, lalu menekan Simpan.

Sistem memvalidasi hasilnya. Poin yang kosong atau catatan yang kosong padahal ada poin Tidak mengembalikan petugas ke form dengan pesan, sedangkan form yang sama yang sudah disimpan petugas yang sama dalam 15 detik terakhir tidak disimpan ulang dan petugas kembali ke Beranda. Bila lolos, sistem menentukan status hasil (kurang_bagus dan perlu_perbaikan bila ada satu Tidak, selain itu bagus), memperbarui riwayat dan status alat, menjalankan pengarsipan (UC-09), lalu menampilkan pesan sukses.

[Gambar 4.12 Activity Diagram Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) — sisipkan diagram]

```mermaid
flowchart TB
    subgraph SIS["Sistem"]
        S@{ shape: f-circ, label: "start" }
        A1(["Ambil lokasi gambar panduan"])
        A2(["Buat PDF A4 dari tampilan hasil pemeriksaan"])
        A3(["Tentukan nama file PDF"])
        A4(["Simpan salinan PDF di storage/app/public/laporan-pdf"])
        A5(["Unggah PDF lewat GoogleDriveService"])
        D1{"Kredensial valid dan koneksi tersedia?"}
        A6(["Terima tautan file"])
        E1@{ shape: fr-circ, label: "end" }
        A7(["Catat galat ke log"])
        E2@{ shape: fr-circ, label: "end" }
    end
    subgraph GDR["Google Drive"]
        G1(["Simpan file di folder laporan dan kembalikan tautan"])
    end

    S --> A1 --> A2 --> A3 --> A4 --> A5 --> D1
    D1 -->|"[unggah berhasil]"| G1 --> A6 --> E1
    D1 -->|"[unggah gagal]"| A7 --> E2
```

AD-09 dimulai otomatis dari UC-08 setelah checklist tersimpan. Sistem mengambil lokasi gambar panduan, membuat PDF A4 dari tampilan hasil pemeriksaan, menentukan nama file, menyimpan salinan di server, lalu mengunggah PDF lewat GoogleDriveService. Bila kredensial valid dan koneksi tersedia, Google Drive menyimpan file di folder laporan dan mengembalikan tautannya. Bila unggahan gagal, galat hanya dicatat ke log; salinan lokal dan data riwayat tetap tersimpan.

[Gambar 4.13 Activity Diagram Melihat Riwayat Pemeriksaan Pribadi — sisipkan diagram]

```mermaid
flowchart TB
    subgraph PTG["Petugas"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka Beranda"])
        D2{"Filter yang dipilih?"}
        A6(["Buka detail riwayat untuk melihat catatan"])
        E2@{ shape: fr-circ, label: "end" }
    end
    subgraph SIS["Sistem"]
        A2(["Ambil riwayat milik petugas berstatus selain tertunda"])
        D1{"Riwayat tersedia?"}
        A3(["Tampilkan keadaan kosong"])
        E1@{ shape: fr-circ, label: "end" }
        A4(["Tampilkan kartu riwayat hari ini, terbaru di atas"])
        A5(["Tampilkan riwayat 30 hari terakhir"])
        M1{ }
    end

    S --> A1 --> A2 --> D1
    D1 -->|"[belum ada riwayat]"| A3 --> E1
    D1 -->|"[ada riwayat]"| A4 --> D2
    D2 -->|"[30 Hari Terakhir]"| A5 --> M1
    D2 -->|"[Hari Ini]"| M1
    M1 --> A6 --> E2
```

AD-10 menunjukkan petugas membuka Beranda sehingga sistem mengambil riwayat milik petugas yang berstatus selain tertunda (filter bawaan hari ini). Bila belum ada riwayat, ditampilkan keadaan kosong. Bila ada, sistem menampilkan kartu riwayat dengan yang terbaru di atas. Petugas dapat tetap memakai filter Hari Ini atau memilih 30 Hari Terakhir, yang menampilkan riwayat miliknya sejak 30 hari ke belakang, lalu membuka detail untuk melihat catatan.

[Gambar 4.14 Activity Diagram Melihat Riwayat Pengecekan — sisipkan diagram]

```mermaid
flowchart TB
    subgraph ADM["Admin"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka menu Riwayat"])
        A3(["Ketik kata kunci atau pilih filter kategori dan status"])
        A6(["Buka modal detail"])
    end
    subgraph SIS["Sistem"]
        A2(["Tampilkan riwayat terbaru 25 per halaman"])
        A4(["Cari dan filter riwayat"])
        D1{"Hasil ditemukan?"}
        A5(["Tampilkan keadaan kosong"])
        E1@{ shape: fr-circ, label: "end" }
        A7(["Tampilkan tabel riwayat dengan badge status"])
        A8(["Tampilkan kode, alat, form, petugas, waktu, status, dan catatan (tanda #quot;-#quot; bila data sudah dihapus)"])
        E2@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> A3 --> A4 --> D1
    D1 -->|"[tidak ada hasil]"| A5 --> E1
    D1 -->|"[ada hasil]"| A7 --> A6 --> A8 --> E2
```

AD-11 menunjukkan admin membuka menu Riwayat dan sistem menampilkan riwayat terbaru (25 per halaman). Admin mengetik kata kunci atau memilih filter kategori dan status, lalu sistem mencari dan menyaring riwayat. Bila tidak ada hasil ditampilkan keadaan kosong. Bila ada, sistem menampilkan tabel riwayat dengan badge status, dan admin membuka modal detail untuk melihat kode, alat, form, petugas, waktu, status, dan catatan. Riwayat yang alat, form, atau petugasnya sudah dihapus tetap tampil dengan tanda "-".

[Gambar 4.15 Activity Diagram Melihat Dasbor — sisipkan diagram]

```mermaid
flowchart TB
    subgraph ADM["Admin"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka Dasbor"])
        D1{"Periode yang dipilih?"}
        A8(["Pilih periode 30 hari"])
    end
    subgraph SIS["Sistem"]
        A2(["Hitung jumlah alat per status"])
        A3(["Hitung progres form hari ini"])
        A4(["Hitung jumlah form terisi per hari periode 7 hari"])
        A5(["Ambil lima pengguna aktif"])
        A6(["Tampilkan donat status alat, donat progres hari ini, grafik garis, dan daftar pengguna aktif"])
        A9(["Hitung ulang jumlah form terisi per hari periode 30 hari"])
        A10(["Tampilkan grafik garis 30 hari"])
        E1@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> A3 --> A4 --> A5 --> A6 --> D1
    D1 -->|"[tetap 7 hari]"| E1
    D1 -->|"[30 hari]"| A8 --> A9 --> A10 --> E1
```

AD-12 menunjukkan admin membuka Dasbor dengan periode bawaan 7 hari. Sistem menghitung jumlah alat per status, progres form hari ini, dan jumlah form terisi per hari, mengambil lima pengguna aktif, lalu menampilkan donat status alat, donat progres hari ini, grafik garis, dan daftar pengguna aktif. Bila admin memilih periode 30 hari, sistem menghitung ulang jumlah form terisi per hari untuk 30 hari dan menampilkan grafik garis yang baru.

## 4.5 Sequence Diagram

Setiap use case digambarkan dalam satu sequence diagram (SD-01 sampai SD-12) yang konsisten dengan activity diagram dan use case description. Lifeline memakai nama komponen nyata pada aplikasi (View Blade, Controller, FormRequest, Model, Service, dan Database), dan nama method memakai nama method pada kode di folder app/.

[Gambar 4.16 Sequence Diagram Login & Logout — sisipkan diagram]

```mermaid
sequenceDiagram
  actor U as Pengguna
  participant V as Halaman Login (Blade)
  participant C as LoginController
  participant M as Pengguna (Model)
  participant DB as Database
  U->>V: buka halaman login, isi username & kata sandi, klik Masuk
  V->>C: POST /login
  C->>C: validasi isian (id, password wajib)
  C->>M: where(id, aktif = true)->first()
  M->>DB: SELECT pengguna
  DB-->>M: data pengguna
  M-->>C: Pengguna / null
  C->>M: cocokKataSandi(kataSandi)
  M-->>C: true / false
  alt valid
    C->>C: Auth::login, session()->regenerate()
    C-->>U: redirect Dasbor (admin) / Beranda (petugas)
  else tidak valid
    C-->>V: kembali dengan pesan galat seragam
  end
  U->>V: klik Keluar
  V->>C: POST /logout
  C->>C: Auth::logout, session()->invalidate(), regenerateToken()
  C-->>U: redirect halaman login
```

SD-01 menggambarkan pengguna membuka halaman login dan mengirim username serta kata sandi ke LoginController. Controller memvalidasi isian, mencari pengguna aktif pada model Pengguna, lalu mencocokkan kata sandi dengan cocokKataSandi. Bila valid, sesi dibuat dan diregenerasi lalu pengguna diarahkan ke Dasbor (admin) atau Beranda (petugas); bila tidak valid, controller kembali ke halaman login dengan pesan galat seragam. Saat Keluar, controller menghapus sesi, meregenerasi token, dan mengarahkan ke halaman login.

[Gambar 4.17 Sequence Diagram Mengelola Pengguna — sisipkan diagram]

```mermaid
sequenceDiagram
  actor A as Admin
  participant V as Halaman Pengguna (Blade)
  participant C as PenggunaController
  participant RQ as StorePenggunaRequest / UpdatePenggunaRequest
  participant M as Pengguna (Model)
  participant DB as Database
  A->>V: buka menu Pengguna
  V->>C: GET /admin/pengguna (cari)
  C->>M: query cari nama/id, orderBy nama, paginate
  M->>DB: SELECT pengguna
  DB-->>M: data
  M-->>C: daftarPengguna
  C-->>A: tampil daftar pengguna
  alt Tambah
    A->>V: isi data, klik Simpan
    V->>C: POST /admin/pengguna
    C->>RQ: validasi (id unik, peran valid, kata sandi min 8)
    RQ-->>C: data valid / pesan galat
    C->>M: hashKataSandi(kata_sandi)
    C->>M: create(data + aktif)
    M->>DB: INSERT pengguna
  else Ubah
    A->>V: ubah data / status aktif / kata sandi baru
    V->>C: PUT /admin/pengguna/{pengguna}
    C->>RQ: validasi
    C->>M: hashKataSandi bila kata sandi diisi
    C->>M: update(data)
    M->>DB: UPDATE pengguna
  end
  C-->>A: kembali + pesan sukses
```

SD-02 menggambarkan admin membuka menu Pengguna sehingga PenggunaController mengambil daftar pengguna dari model Pengguna (pencarian, urut nama, pagination). Pada alur Tambah, StorePenggunaRequest memvalidasi data, kata sandi di-hash dengan hashKataSandi, lalu pengguna disimpan; pada alur Ubah, UpdatePenggunaRequest memvalidasi dan kata sandi di-hash hanya bila diisi. Controller kemudian kembali dengan pesan sukses.

[Gambar 4.18 Sequence Diagram Mengelola Kategori Alat — sisipkan diagram]

```mermaid
sequenceDiagram
  actor A as Admin
  participant V as Modal Kelola Kategori (Blade + app.js)
  participant C as KategoriAlatController
  participant RQ as Store/Update/DestroyKategoriAlatRequest
  participant K as KategoriAlat (Model)
  participant M as Alat dan TemplateForm (Model)
  participant DB as Database
  A->>V: buka Kelola Kategori
  alt Tambah / Ubah
    A->>V: isi nama, klik Simpan
    V->>C: POST /admin/kategori-alat atau PUT /admin/kategori-alat/{kategoriAlat}
    C->>RQ: validasi nama
    RQ-->>C: data valid / pesan galat
    C->>K: create(data) / update(data)
    K->>DB: INSERT / UPDATE kategori_alat
    C-->>V: JSON id & nama (atau kembali + pesan sukses)
  else Hapus
    A->>V: pilih kategori, (kategori tujuan), klik Hapus
    V->>C: DELETE /admin/kategori-alat/{kategoriAlat}
    C->>RQ: validasi pindah_ke (wajib bila masihDipakai)
    RQ->>K: masihDipakai()
    K-->>RQ: true / false
    RQ-->>C: pindah_ke valid / pesan galat
    C->>DB: BEGIN TRANSACTION
    opt pindah_ke terisi
      C->>M: update(id_kategori_alat = pindah_ke)
      M->>DB: UPDATE alat, template_form
    end
    C->>K: delete()
    K->>DB: DELETE kategori_alat
    C->>DB: COMMIT
    C-->>V: JSON id & pindah_ke (atau kembali + pesan sukses)
  end
```

SD-03 menggambarkan pengelolaan kategori dari modal Kelola Kategori. Alur Tambah/Ubah divalidasi oleh Store/UpdateKategoriAlatRequest lalu disimpan oleh KategoriAlat. Pada alur Hapus, DestroyKategoriAlatRequest memeriksa masihDipakai() untuk mewajibkan kategori tujuan; controller kemudian memindahkan alat dan template form ke kategori tujuan dan menghapus kategori dalam satu transaksi.

[Gambar 4.19 Sequence Diagram Mengelola Alat & Mengunduh QR — sisipkan diagram]

```mermaid
sequenceDiagram
  actor A as Admin
  participant V as Halaman Alat (Blade)
  participant C as AlatController
  participant RQ as StoreAlatRequest / UpdateAlatRequest
  participant M as Alat (Model)
  participant F as FormAlat (Model)
  participant Q as Komponen qr-code (BaconQrCode)
  participant DB as Database
  A->>V: buka menu Alat
  V->>C: GET /admin/alat (cari, kategori, status)
  C->>M: with(kategoriAlat), filter, orderBy id, paginate
  M->>DB: SELECT alat
  DB-->>M: data
  C-->>A: tampil daftar alat
  alt Tambah
    A->>V: isi data, klik Simpan
    V->>C: POST /admin/alat
    C->>RQ: validasi (id unik alpha_dash max 20, kategori ada)
    RQ-->>C: data valid / pesan galat
    C->>M: create(data + status bagus)
    M->>DB: INSERT alat
    C-->>A: redirect detail alat + pesan sukses
  else Ubah
    V->>C: PUT /admin/alat/{alat}
    C->>RQ: validasi
    C->>M: update(data)
    M->>DB: UPDATE alat
    C-->>A: kembali + pesan sukses
  else Hapus
    V->>C: DELETE /admin/alat/{alat}
    C->>DB: BEGIN TRANSACTION
    loop setiap form terpasang
      C->>F: lepasSebelumIndukDihapus()
      F->>DB: hapus riwayat tertunda (dan form_alat bila belum ada riwayat tercatat)
    end
    C->>M: delete()
    M->>DB: DELETE alat
    C->>DB: COMMIT
    C-->>A: redirect daftar alat + pesan sukses
  else Unduh QR
    V->>C: GET /admin/alat/{alat}
    C-->>V: view detail alat + form terpasang
    V->>Q: x-qr-code(value = id alat)
    Q-->>V: SVG QR
    A->>V: klik Unduh QR
    V-->>A: file JPG (SVG digambar ke canvas oleh app.js)
  end
```

SD-04 menggambarkan pengelolaan alat oleh AlatController. Daftar alat diambil dengan pencarian, filter kategori dan status, serta pagination. Tambah dan Ubah divalidasi oleh StoreAlatRequest/UpdateAlatRequest (alat baru berstatus bagus). Hapus melepas form terpasang melalui FormAlat::lepasSebelumIndukDihapus lalu menghapus alat dalam satu transaksi. Unduh QR menampilkan detail alat yang memuat komponen qr-code (BaconQrCode) berisi ID alat, kemudian gambar QR disimpan sebagai file JPG.

[Gambar 4.20 Sequence Diagram Mengelola Template Form & Poin Uji — sisipkan diagram]

```mermaid
sequenceDiagram
  actor A as Admin
  participant V as Halaman Form dan Tugas (Blade)
  participant C as TemplateFormController
  participant CT as TugasController
  participant RQ as Store/UpdateTemplateFormRequest, Store/UpdateTugasRequest
  participant T as TemplateForm (Model)
  participant G as Tugas (Model)
  participant F as FormAlat (Model)
  participant ST as Storage (disk public)
  participant DB as Database
  A->>V: buka menu Form
  V->>C: GET /admin/form (kategori)
  C->>T: with(kategoriAlat), withCount(tugas, formAlat), paginate
  T->>DB: SELECT template_form
  DB-->>T: data
  C-->>A: tampil daftar template
  alt Tambah template
    A->>V: isi nama, kategori, gambar, klik Simpan
    V->>C: POST /admin/form
    C->>RQ: validasi
    RQ-->>C: data valid / pesan galat
    C->>ST: file(gambar)->store(template-form)
    ST-->>C: path_gambar
    C->>T: create(nama, id_kategori_alat, path_gambar)
    T->>DB: INSERT template_form
    C-->>A: redirect halaman Tugas template
    A->>V: isi nama poin uji, klik Simpan
    V->>CT: POST /admin/form/{templateForm}/tugas
    CT->>RQ: validasi nama
    CT->>G: templateForm->tugas()->create(data)
    G->>DB: INSERT tugas
    CT-->>A: kembali + pesan sukses
  else Hapus template
    V->>C: DELETE /admin/form/{templateForm}
    C->>DB: BEGIN TRANSACTION
    loop setiap alat terpasang
      C->>F: lepasSebelumIndukDihapus()
    end
    C->>G: tugas()->delete()
    C->>T: delete()
    C->>DB: COMMIT
    C->>ST: hapusGambarTakTerpakai(path)
    C-->>A: redirect daftar form + pesan sukses
  end
```

SD-05 menggambarkan pengelolaan template form oleh TemplateFormController dan poin uji oleh TugasController. Saat Tambah, gambar panduan disimpan ke storage publik, template disimpan, lalu admin diarahkan ke halaman Tugas untuk menambah poin uji. Saat Hapus, template dilepas dari semua alat, poin uji dan template dihapus dalam satu transaksi, kemudian gambar yang tidak dipakai template lain dihapus. Ubah template serta ubah/hapus poin uji mengikuti pola yang sama.

[Gambar 4.21 Sequence Diagram Memasang Form ke Alat — sisipkan diagram]

```mermaid
sequenceDiagram
  actor A as Admin
  participant V as Halaman Form pada Alat (Blade)
  participant C as FormAlatController
  participant RQ as StoreFormAlatRequest
  participant M as Alat (Model)
  participant T as TemplateForm (Model)
  participant F as FormAlat (Model)
  participant DB as Database
  A->>V: buka detail alat, pilih Kelola Form
  V->>C: GET /admin/alat/{alat}/form
  C->>M: formAlat() withCount riwayat tercatat
  C->>T: where id_kategori_alat sama, whereNotIn terpasang
  M->>DB: SELECT form_alat
  T->>DB: SELECT template_form
  DB-->>C: form terpasang + template tersedia
  C-->>A: tampil daftar form pada alat
  alt Pasang
    A->>V: centang template, klik Simpan
    V->>C: POST /admin/alat/{alat}/form
    C->>RQ: validasi (sekategori, belum terpasang)
    RQ-->>C: data valid / pesan galat
    C->>M: formAlat()->createMany(id_template_form)
    M->>DB: INSERT form_alat
    C-->>A: redirect + pesan sukses
  else Lepas
    V->>C: DELETE /admin/alat/{alat}/form/{formAlat}
    C->>F: lepasDariAlat()
    F->>DB: BEGIN TRANSACTION, DELETE riwayat tertunda
    F->>DB: EXISTS riwayat tercatat
    DB-->>F: true / false
    alt sudah punya riwayat terisi
      F->>DB: UPDATE form_alat SET id_alat = NULL
    else belum punya riwayat terisi
      F->>DB: DELETE form_alat
    end
    F->>DB: COMMIT
    C-->>A: redirect + pesan sukses
  end
```

SD-06 menggambarkan FormAlatController menampilkan form terpasang beserta template sekategori yang belum terpasang. Pada alur Pasang, StoreFormAlatRequest memastikan template sekategori dan belum terpasang, lalu baris form_alat dibuat. Pada alur Lepas, controller memanggil lepasDariAlat() yang dalam satu transaksi menghapus riwayat tertunda, lalu menghapus form_alat bila belum ada riwayat terisi atau mengosongkan id_alat-nya bila sudah ada, sehingga riwayat terisi tetap tersimpan.

[Gambar 4.22 Sequence Diagram Membuat Daftar Pemeriksaan Harian — sisipkan diagram]

```mermaid
sequenceDiagram
  participant SCH as Penjadwal Sistem (Laravel Scheduler)
  participant CMD as GenerateRiwayatPengecekanHarian
  participant LOG as Log (channel riwayat_pengecekan)
  participant F as FormAlat (Model)
  participant R as RiwayatPengecekan (Model)
  participant DB as Database
  SCH->>CMD: 00.00 WITA: riwayat-pengecekan:generate (handle)
  CMD->>LOG: info("Generate riwayat_pengecekan dimulai")
  CMD->>F: terpasang()->select(id)->chunkById(500)
  loop setiap batch maksimal 500 form_alat
    F->>DB: SELECT id FROM form_alat (id_alat & id_template_form tidak null)
    DB-->>F: batch form_alat
    F-->>CMD: daftarFormAlat
    CMD->>R: insert(id_form_alat, status tertunda, id_pengguna null, dicek_pada null)
    R->>DB: INSERT riwayat_pengecekan
  end
  alt berhasil
    CMD->>LOG: info("selesai", jumlah, durasi_ms)
    CMD-->>SCH: SUCCESS
  else Throwable
    CMD->>LOG: error(pesan)
    CMD-->>SCH: FAILURE
  end
```

SD-07 menggambarkan Penjadwal Sistem menjalankan perintah riwayat-pengecekan:generate pukul 00.00 WITA. Command GenerateRiwayatPengecekanHarian mencatat log awal, mengambil form_alat terpasang per 500 baris, menyisipkan riwayat berstatus tertunda untuk setiap form, lalu mencatat jumlah dan durasi ke log dan mengembalikan SUCCESS. Bila terjadi galat, galat dicatat ke log dan command mengembalikan FAILURE.

[Gambar 4.23 Sequence Diagram Melakukan Pemeriksaan Alat — sisipkan diagram]

```mermaid
sequenceDiagram
  actor P as Petugas
  participant S as Halaman Scan (Blade + html5-qrcode)
  participant C as PetugasController
  participant A as Alat (Model)
  participant F as FormAlat (Model)
  participant R as RiwayatPengecekan (Model)
  participant DB as Database
  P->>S: buka menu Scan (GET /petugas/scan, scan())
  P->>S: arahkan kamera ke QR
  S->>S: ambil ID alat (ID polos / segmen terakhir URL)
  S->>C: POST /petugas/scan/proses (kode_alat)
  C->>C: validasi format kode
  C->>A: find(kode)
  A-->>C: alat / null
  C-->>S: redirect GET /petugas/cek/{token} (token = Crypt::encryptString(id alat))
  S->>C: GET /petugas/cek/{token} (cekAlat)
  C->>C: Crypt::decryptString(token)
  C->>A: with(kategoriAlat, formAlat.templateForm)->find(kode)
  A->>DB: SELECT alat, form_alat, template_form
  DB-->>A: data
  A-->>C: alat / null
  alt token tidak valid, alat tidak ada, atau belum punya form
    C-->>P: redirect Scan + pesan galat
  else alat ditemukan
    C-->>P: redirect ke form alat (token form terenkripsi)
    P->>C: GET /petugas/form/{token} (tampilForm)
    C->>F: masihTerpasang(), load alat.kategoriAlat, templateForm.tugas
    C-->>P: view form-pengecekan (gambar panduan + poin uji)
    P->>C: POST /petugas/form/{token} (jawaban, catatan)
    C->>C: validasi (semua poin wajib, catatan max 1000)
    alt validasi gagal
      C-->>P: kembali ke form + "Semua poin pengecekan wajib diisi."
    else valid
      C->>C: statusHasil = kurang_bagus bila ada satu "Tidak", selain itu bagus
      C->>DB: BEGIN TRANSACTION
      C->>R: cari riwayat tertunda terbaru (id_form_alat)
      R-->>C: riwayat / null
      C->>R: update / create(id_form_alat, id_pengguna, catatan, status, dicek_pada)
      R->>DB: UPDATE / INSERT riwayat_pengecekan
      C->>A: update(status bagus / perlu_perbaikan)
      A->>DB: UPDATE alat
      C->>DB: COMMIT
      Note over C: include UC-09 → SD-09 Mengarsipkan Hasil Pemeriksaan
      C-->>P: redirect Beranda + pesan sukses
    end
  end
```

SD-08 menggambarkan alur utama petugas. Setelah halaman Scan membaca QR, PetugasController memvalidasi format kode, memastikan alat terdaftar, lalu mengenkripsi ID alat menjadi token pada URL sehingga ID asli tidak tampil. Token didekripsi untuk mencari alat beserta form terpasangnya; bila token tidak valid, alat tidak ditemukan, atau alat belum memiliki form, petugas dikembalikan ke Scan dengan pesan. Bila ada, form alat dibuka dengan ID form yang juga berupa token terenkripsi. Saat Simpan, controller memvalidasi seluruh poin, menentukan status hasil, lalu dalam satu transaksi memperbarui atau membuat riwayat dan memperbarui status alat. Setelah transaksi selesai, UC-09 dijalankan dan petugas diarahkan kembali dengan pesan sukses.

[Gambar 4.24 Sequence Diagram Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) — sisipkan diagram]

```mermaid
sequenceDiagram
  participant C as PetugasController (simpanForm)
  participant ST as Storage (disk public)
  participant PDF as Pdf (DomPDF)
  participant G as GoogleDriveService
  participant GD as Google Drive
  participant LOG as Log
  C->>ST: cek file gambar panduan (path_gambar)
  ST-->>C: pathGambarLokal / null
  C->>PDF: Pdf::loadView(petugas.pdf-hasil-pengecekan, data)->setPaper(a4)
  PDF-->>C: output() konten PDF
  C->>C: nama file = Y-m-d_H-i_{id_alat}_{kode}.pdf
  C->>ST: put(laporan-pdf/{nama file}, konten)
  C->>G: uploadPdf(namaFile, kontenPdf)
  G->>GD: files.create (folder tujuan, multipart)
  alt unggah berhasil
    GD-->>G: id, webViewLink
    G-->>C: tautan file
  else Throwable
    GD--x G: galat
    C->>LOG: error("Gagal upload PDF ke Google Drive")
  end
```

SD-09 menggambarkan pengarsipan hasil pemeriksaan. PetugasController::simpanForm memeriksa gambar panduan, membuat PDF A4 melalui DomPDF, menyimpan salinan ke folder laporan-pdf, lalu mengunggahnya melalui GoogleDriveService ke Google Drive. Bila unggahan berhasil, tautan file diterima; bila gagal, galat dicatat ke log tanpa membatalkan data pemeriksaan.

[Gambar 4.25 Sequence Diagram Melihat Riwayat Pemeriksaan Pribadi — sisipkan diagram]

```mermaid
sequenceDiagram
  actor P as Petugas
  participant V as Halaman Beranda (Blade)
  participant C as PetugasController
  participant R as RiwayatPengecekan (Model)
  participant DB as Database
  P->>V: buka Beranda (filter bawaan hari_ini)
  V->>C: GET /petugas/beranda (filter)
  C->>R: with(formAlat.alat, formAlat.templateForm, pengguna)
  C->>R: where(id_pengguna = Auth::id(), status bukan tertunda)
  alt filter hari ini
    C->>R: whereDate(dicek_pada, hari ini)
  else filter 30 hari terakhir
    C->>R: where(dicek_pada >= 30 hari terakhir)
  end
  R->>DB: SELECT riwayat_pengecekan ORDER BY dicek_pada DESC, id DESC
  DB-->>R: data
  R-->>C: riwayatPengecekan
  C-->>V: view petugas.beranda
  V-->>P: kartu riwayat (detail catatan bisa dibuka)
```

SD-10 menggambarkan petugas membuka Beranda. PetugasController mengambil riwayat milik pengguna yang login dengan status selain tertunda, menerapkan batas tanggal (hari ini untuk filter Hari Ini, atau 30 hari ke belakang untuk filter 30 Hari Terakhir), mengurutkan dari yang terbaru, lalu menampilkan kartu riwayat.

[Gambar 4.26 Sequence Diagram Melihat Riwayat Pengecekan — sisipkan diagram]

```mermaid
sequenceDiagram
  actor A as Admin
  participant V as Halaman Riwayat (Blade)
  participant C as RiwayatPengecekanController
  participant R as RiwayatPengecekan (Model)
  participant K as KategoriAlat (Model)
  participant DB as Database
  A->>V: buka menu Riwayat, ketik kata kunci / pilih filter
  V->>C: GET /admin/riwayat (cari, kategori, status)
  C->>R: with(formAlat.alat, formAlat.templateForm)
  C->>R: filter cari (pengguna, form, alat), kategori, status
  R->>DB: SELECT riwayat_pengecekan ORDER BY dicek_pada DESC, id DESC (paginate 25)
  DB-->>R: data
  C->>K: orderBy(id)->pluck(nama, id)
  K->>DB: SELECT kategori_alat
  DB-->>K: daftar kategori
  C-->>V: view admin.riwayat.index
  V-->>A: tabel riwayat
  A->>V: klik baris
  V-->>A: modal detail (kode(), alat, form, petugas, waktu, status, catatan; data yang sudah dihapus tampil "-")
```

SD-11 menggambarkan admin membuka menu Riwayat. RiwayatPengecekanController menerapkan pencarian serta filter kategori dan status pada model RiwayatPengecekan dengan pagination 25 baris, mengambil daftar kategori untuk filter, lalu menampilkan tabel; detail riwayat dibuka melalui modal. Bila alat, form, atau petugas terkait sudah dihapus, relasinya bernilai kosong (nullOnDelete) sehingga halaman menampilkan tanda "-" pada kolom tersebut tanpa mengubah alur.

[Gambar 4.27 Sequence Diagram Melihat Dasbor — sisipkan diagram]

```mermaid
sequenceDiagram
  actor A as Admin
  participant V as Halaman Dasbor (Blade)
  participant C as DasborController
  participant AL as Alat (Model)
  participant R as RiwayatPengecekan (Model)
  participant P as Pengguna (Model)
  participant DB as Database
  A->>V: buka Dasbor (periode 7 / 30 hari)
  V->>C: GET /admin/dasbor (periode)
  C->>AL: statusAlat() groupBy status
  AL->>DB: SELECT status, count(*) FROM alat
  DB-->>C: jumlah per status
  C->>R: formHariIni() tertunda, bagus, kurang_bagus
  R->>DB: SELECT riwayat_pengecekan
  DB-->>C: jumlah per status
  C->>R: formPerHari(periode) bagus + kurang_bagus per tanggal
  R->>DB: SELECT dicek_pada
  DB-->>C: jumlah per tanggal
  C->>P: penggunaAktif() where aktif, limit 5
  P->>DB: SELECT pengguna
  DB-->>C: 5 pengguna aktif
  C-->>V: view admin.dasbor
  V-->>A: donat, grafik garis, daftar pengguna
```

SD-12 menggambarkan DasborController menghitung jumlah alat per status, progres form hari ini (tertunda, bagus, kurang_bagus), jumlah form terisi per hari selama periode 7 atau 30 hari, dan lima pengguna aktif, lalu menampilkan donat, grafik garis, dan daftar pengguna.

## 4.6 Class Diagram

Class diagram disusun dari kode pada folder app/ dalam tiga gambar agar mudah dibaca: Gambar 4.28 memuat class entitas (model), Gambar 4.29 memuat class kontrol, penjadwal, dan layanan, dan Gambar 4.30 memuat class validasi (FormRequest). Atribut class entitas memakai nama kolom tabel (termasuk kolom FK seperti id_kategori_alat) sehingga sama dengan ERD pada BAB V.

[Gambar 4.28 Class Diagram Entitas (Model) — sisipkan diagram]

```mermaid
classDiagram
  class Pengguna {
    +string id
    +string nama
    +string peran
    -string kata_sandi_hash
    +bool aktif
    +datetime dibuat_pada
    +hashKataSandi(kataSandi) string
    +cocokKataSandi(kataSandi) bool
    +inisial() string
    +warnaAvatar() string
    +riwayatPengecekan() HasMany
  }
  class KategoriAlat {
    +int id
    +string nama
    +alat() HasMany
    +templateForm() HasMany
    +masihDipakai() bool
  }
  class Alat {
    +string id
    +int id_kategori_alat
    +string status
    +string model
    +string deskripsi
    +string lokasi
    +datetime dibuat_pada
    +kategoriAlat() BelongsTo
    +formAlat() HasMany
    +riwayatPengecekan() HasManyThrough
  }
  class TemplateForm {
    +int id
    +int id_kategori_alat
    +string path_gambar
    +string nama
    +urlGambar() string
    +kategoriAlat() BelongsTo
    +tugas() HasMany
    +formAlat() HasMany
  }
  class Tugas {
    +int id
    +int id_template_form
    +string nama
    +templateForm() BelongsTo
  }
  class FormAlat {
    +int id
    +string id_alat
    +int id_template_form
    +alat() BelongsTo
    +templateForm() BelongsTo
    +riwayatPengecekan() HasMany
    +masihTerpasang() bool
    +punyaRiwayatTercatat() bool
    +lepasDariAlat() void
    +hapusBesertaRiwayatTertunda() void
    +lepasSebelumIndukDihapus() void
  }
  class RiwayatPengecekan {
    +int id
    +int id_form_alat
    +string id_pengguna
    +string catatan
    +string status
    +datetime dicek_pada
    +kode() string
    +formAlat() BelongsTo
    +pengguna() BelongsTo
  }

  KategoriAlat "1" --> "0..*" Alat : mengelompokkan
  KategoriAlat "1" --> "0..*" TemplateForm : mengelompokkan
  TemplateForm "1" *-- "0..*" Tugas : berisi
  Alat "0..1" --> "0..*" FormAlat : dipasangi
  TemplateForm "0..1" --> "0..*" FormAlat : dipakai
  FormAlat "0..1" --> "0..*" RiwayatPengecekan : menghasilkan
  Pengguna "0..1" --> "0..*" RiwayatPengecekan : mengisi
```

Semua entitas adalah model Eloquent; Pengguna merupakan turunan Authenticatable agar dapat dipakai untuk login. FormAlat adalah kelas asosiasi antara Alat dan TemplateForm (banyak-ke-banyak) sekaligus induk daftar pemeriksaan harian (RiwayatPengecekan); pasangan (id_alat, id_template_form) bersifat unik. Multiplicity 0..1 pada sisi induk Alat, TemplateForm, FormAlat, dan Pengguna mengikuti FK yang boleh kosong (nullOnDelete), sehingga riwayat tetap ada walau alat, form, atau pengguna dihapus; hal ini sama dengan notasi |o--o{ pada ERD. Tugas merupakan komposisi dari TemplateForm karena kolom id_template_form tidak boleh kosong. Relasi riwayat dari Alat bersifat turunan melalui FormAlat (HasManyThrough) sehingga tidak digambar sebagai asosiasi tersendiri. Peran Admin dan Petugas tidak dibuat sebagai subclass; cukup atribut peran pada Pengguna.

Konstanta dan scope pada class entitas dijelaskan pada Tabel 4.14.

**Tabel 4.14 Konstanta dan Scope pada Class Entitas**

| Class | Konstanta / scope | Fungsi |
| --- | --- | --- |
| Alat | DAFTAR_STATUS (bagus, perlu_perbaikan) | Label dan warna badge status alat |
| Pengguna | DAFTAR_PERAN (admin, petugas) | Daftar peran yang sah |
| RiwayatPengecekan | DAFTAR_STATUS (bagus, kurang_bagus, tertunda, terlewati); scope tercatat | Status riwayat; tercatat berarti status selain tertunda |
| FormAlat | scope terpasang | Baris yang id_alat dan id_template_form-nya belum kosong |

[Gambar 4.29 Class Diagram Kontrol, Penjadwal, dan Layanan — sisipkan diagram]

```mermaid
classDiagram
  class Controller {
    <<abstract>>
    #int JUMLAH_PER_HALAMAN
  }
  class LoginController {
    +showLogin() View
    +login(request) RedirectResponse
    +logout(request) RedirectResponse
  }
  class PenggunaController {
    +index(request) View
    +store(request) RedirectResponse
    +update(request, pengguna) RedirectResponse
  }
  class KategoriAlatController {
    +store(request) JsonResponse
    +update(request, kategoriAlat) JsonResponse
    +destroy(request, kategoriAlat) JsonResponse
  }
  class AlatController {
    +index(request) View
    +show(alat) View
    +store(request) RedirectResponse
    +update(request, alat) RedirectResponse
    +destroy(alat) RedirectResponse
    #daftarKategori() Collection
  }
  class TemplateFormController {
    +index(request) View
    +store(request) RedirectResponse
    +update(request, templateForm) RedirectResponse
    +destroy(templateForm) RedirectResponse
    #hapusGambarTakTerpakai(path) void
  }
  class TugasController {
    +index(templateForm) View
    +store(request, templateForm) RedirectResponse
    +update(request, templateForm, tugas) RedirectResponse
    +destroy(templateForm, tugas) RedirectResponse
  }
  class FormAlatController {
    +index(alat) View
    +store(request, alat) RedirectResponse
    +show(alat, formAlat) View
    +destroy(alat, formAlat) RedirectResponse
  }
  class PetugasController {
    +beranda(request) View
    +scan() View
    +prosesScan(request) RedirectResponse
    +cekAlat(token) RedirectResponse
    +tampilForm(token) View
    +simpanForm(request, token, driveService) RedirectResponse
  }
  class RiwayatPengecekanController {
    +index(request) View
  }
  class DasborController {
    +__invoke(request) View
    #statusAlat() array
    #formHariIni() array
    #formPerHari(hari) array
    #penggunaAktif() Collection
  }
  class GenerateRiwayatPengecekanHarian {
    <<Command>>
    #int UKURAN_CHUNK
    +handle() int
  }
  class GoogleDriveService {
    +uploadPdf(namaFile, kontenPdf) string
  }
  class Pdf {
    <<DomPDF>>
    +loadView(view, data) Pdf
    +setPaper(ukuran, orientasi) Pdf
    +output() string
  }

  Controller <|-- LoginController
  Controller <|-- PenggunaController
  Controller <|-- KategoriAlatController
  Controller <|-- AlatController
  Controller <|-- TemplateFormController
  Controller <|-- TugasController
  Controller <|-- FormAlatController
  Controller <|-- PetugasController
  Controller <|-- RiwayatPengecekanController
  Controller <|-- DasborController

  LoginController ..> Pengguna
  PenggunaController ..> Pengguna
  KategoriAlatController ..> KategoriAlat
  AlatController ..> Alat
  AlatController ..> KategoriAlat
  AlatController ..> FormAlat
  TemplateFormController ..> TemplateForm
  TemplateFormController ..> KategoriAlat
  TemplateFormController ..> FormAlat
  TugasController ..> TemplateForm
  TugasController ..> Tugas
  FormAlatController ..> Alat
  FormAlatController ..> FormAlat
  FormAlatController ..> TemplateForm
  PetugasController ..> Alat
  PetugasController ..> FormAlat
  PetugasController ..> RiwayatPengecekan
  PetugasController ..> GoogleDriveService : mengunggah PDF
  PetugasController ..> Pdf : membuat PDF
  RiwayatPengecekanController ..> RiwayatPengecekan
  RiwayatPengecekanController ..> KategoriAlat
  DasborController ..> Alat
  DasborController ..> RiwayatPengecekan
  DasborController ..> Pengguna
  GenerateRiwayatPengecekanHarian ..> FormAlat
  GenerateRiwayatPengecekanHarian ..> RiwayatPengecekan
```

Semua controller adalah turunan Controller (generalization); konstanta JUMLAH_PER_HALAMAN bernilai 25 baris per halaman dan dipakai controller admin yang memakai pagination. Garis putus-putus pada diagram adalah relasi dependency: controller memakai model tanpa menyimpannya sebagai atribut. GenerateRiwayatPengecekanHarian adalah turunan Illuminate\Console\Command yang dipicu aktor Penjadwal Sistem (UC-07) melalui routes/console.php, bukan melalui HTTP. GoogleDriveService adalah satu-satunya class yang berhubungan dengan aktor Google Drive (UC-09), sedangkan Pdf adalah facade pustaka DomPDF (barryvdh/laravel-dompdf). Kode QR (UC-04) dibuat oleh komponen Blade qr-code dengan pustaka bacon/bacon-qr-code sehingga tidak menjadi class pada folder app/; pemindaian QR (UC-08a) dilakukan di browser oleh html5-qrcode lalu diteruskan ke PetugasController::prosesScan.

[Gambar 4.30 Class Diagram Validasi (FormRequest) — sisipkan diagram]

```mermaid
classDiagram
  class FormRequest {
    <<Laravel>>
    +rules() array
    +messages() array
  }
  class StorePenggunaRequest
  class UpdatePenggunaRequest
  class StoreKategoriAlatRequest
  class UpdateKategoriAlatRequest
  class DestroyKategoriAlatRequest
  class StoreAlatRequest
  class UpdateAlatRequest
  class StoreTemplateFormRequest
  class UpdateTemplateFormRequest
  class StoreTugasRequest
  class UpdateTugasRequest
  class StoreFormAlatRequest

  FormRequest <|-- StorePenggunaRequest
  FormRequest <|-- UpdatePenggunaRequest
  FormRequest <|-- StoreKategoriAlatRequest
  FormRequest <|-- UpdateKategoriAlatRequest
  FormRequest <|-- DestroyKategoriAlatRequest
  FormRequest <|-- StoreAlatRequest
  FormRequest <|-- UpdateAlatRequest
  FormRequest <|-- StoreTemplateFormRequest
  FormRequest <|-- UpdateTemplateFormRequest
  FormRequest <|-- StoreTugasRequest
  FormRequest <|-- UpdateTugasRequest
  FormRequest <|-- StoreFormAlatRequest

  PenggunaController ..> StorePenggunaRequest
  PenggunaController ..> UpdatePenggunaRequest
  KategoriAlatController ..> StoreKategoriAlatRequest
  KategoriAlatController ..> UpdateKategoriAlatRequest
  KategoriAlatController ..> DestroyKategoriAlatRequest
  AlatController ..> StoreAlatRequest
  AlatController ..> UpdateAlatRequest
  TemplateFormController ..> StoreTemplateFormRequest
  TemplateFormController ..> UpdateTemplateFormRequest
  TugasController ..> StoreTugasRequest
  TugasController ..> UpdateTugasRequest
  FormAlatController ..> StoreFormAlatRequest
```

Setiap class *Request mewarisi FormRequest dan hanya berisi aturan validasi (rules) serta pesan galat berbahasa Indonesia (messages). Validasi login dan checklist petugas ditulis langsung pada LoginController::login dan PetugasController::simpanForm.

## 4.7 Keterlacakan Antar-Model

Setiap baris pada Tabel 4.15 adalah satu rantai penuh dari kebutuhan fungsional sampai class terkait. Tidak ada kebutuhan fungsional tanpa use case dan tidak ada diagram yang berdiri sendiri tanpa kebutuhan fungsional.

Kebutuhan keamanan KNF-03, KNF-04, KNF-05, dan KNF-06 bagian (c) belum digambar pada use case, activity, sequence, maupun class diagram karena belum diimplementasikan. Bila nanti dibuat, model yang terdampak adalah UC-01, AD-01, dan SD-01 (batas percobaan login); seluruh activity dan sequence diagram admin dan petugas (pemeriksaan login dan peran); UC-08, AD-08, dan SD-08 (ID ter-hash dan pencegahan pengiriman ganda); serta Gambar 4.29 (middleware peran dan pembatas percobaan login).

**Tabel 4.15 Keterlacakan Antar-Model**

| KF | Use Case | Activity (Gambar) | Sequence (Gambar) | Class terlibat |
| --- | --- | --- | --- | --- |
| KF-01 Login & Logout | UC-01 | AD-01 (Gambar 4.4) | SD-01 (Gambar 4.16) | LoginController, Pengguna |
| KF-02 Mengelola Pengguna | UC-02 | AD-02 (Gambar 4.5) | SD-02 (Gambar 4.17) | PenggunaController, StorePenggunaRequest, UpdatePenggunaRequest, Pengguna |
| KF-03 Mengelola Kategori Alat | UC-03 | AD-03 (Gambar 4.6) | SD-03 (Gambar 4.18) | KategoriAlatController, Store/Update/DestroyKategoriAlatRequest, KategoriAlat, Alat, TemplateForm |
| KF-04 Mengelola Alat & Mengunduh QR | UC-04 | AD-04 (Gambar 4.7) | SD-04 (Gambar 4.19) | AlatController, StoreAlatRequest, UpdateAlatRequest, Alat, KategoriAlat, FormAlat, komponen qr-code |
| KF-05 Mengelola Template Form & Poin Uji | UC-05 | AD-05 (Gambar 4.8) | SD-05 (Gambar 4.20) | TemplateFormController, TugasController, Store/UpdateTemplateFormRequest, Store/UpdateTugasRequest, TemplateForm, Tugas, KategoriAlat, FormAlat |
| KF-06 Memasang Form ke Alat | UC-06 | AD-06 (Gambar 4.9) | SD-06 (Gambar 4.21) | FormAlatController, StoreFormAlatRequest, FormAlat, Alat, TemplateForm |
| KF-07 Membuat Daftar Pemeriksaan Harian | UC-07 | AD-07 (Gambar 4.10) | SD-07 (Gambar 4.22) | GenerateRiwayatPengecekanHarian, FormAlat, RiwayatPengecekan |
| KF-08 Melakukan Pemeriksaan Alat | UC-08 (+ UC-08a) | AD-08 (Gambar 4.11) | SD-08 (Gambar 4.23) | PetugasController, Alat, KategoriAlat, FormAlat, TemplateForm, Tugas, RiwayatPengecekan, Pengguna |
| KF-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) | UC-09 | AD-09 (Gambar 4.12) | SD-09 (Gambar 4.24) | PetugasController::simpanForm, Pdf (DomPDF), GoogleDriveService, RiwayatPengecekan, TemplateForm |
| KF-10 Melihat Riwayat Pemeriksaan Pribadi | UC-10 | AD-10 (Gambar 4.13) | SD-10 (Gambar 4.25) | PetugasController::beranda, RiwayatPengecekan, FormAlat, Alat, TemplateForm, Pengguna |
| KF-11 Melihat Riwayat Pengecekan | UC-11 | AD-11 (Gambar 4.14) | SD-11 (Gambar 4.26) | RiwayatPengecekanController, RiwayatPengecekan, FormAlat, Alat, TemplateForm, KategoriAlat |
| KF-12 Melihat Dasbor | UC-12 | AD-12 (Gambar 4.15) | SD-12 (Gambar 4.27) | DasborController, Alat, RiwayatPengecekan, Pengguna |

Keterlacakan aktor terhadap use case ditunjukkan pada Tabel 4.16. Nama use case, nama activity diagram, dan judul sequence diagram sama persis dengan nama kebutuhan fungsional, sedangkan atribut class sama dengan kolom ERD pada BAB V.

**Tabel 4.16 Keterlacakan Aktor terhadap Use Case**

| Aktor | Use case yang diikuti |
| --- | --- |
| Admin | UC-01, UC-02, UC-03, UC-04, UC-05, UC-06, UC-11, UC-12 |
| Petugas | UC-01, UC-08 (UC-08a), UC-10 |
| Penjadwal Sistem | UC-07 |
| Google Drive | UC-09 |
