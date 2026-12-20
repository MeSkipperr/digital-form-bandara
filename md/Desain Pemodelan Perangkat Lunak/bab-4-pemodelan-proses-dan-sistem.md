# BAB IV PEMODELAN PROSES DAN SISTEM

Bab ini menyajikan model proses dan sistem yang diturunkan dari kebutuhan fungsional pada BAB II. Setiap kebutuhan fungsional memiliki satu rantai model dengan nomor yang sama, yaitu KF-xx, UC-xx, use case description, AD-xx, SD-xx, dan class terkait (contoh: KF-08, UC-08, AD-08, SD-08, serta PetugasController, Alat, FormAlat, TemplateForm, Tugas, dan RiwayatPengecekan). Nama kebutuhan fungsional, nama use case, judul activity diagram, dan judul sequence diagram dibuat sama, dan aktor yang dipakai sama dengan BAB I, yaitu Admin, Petugas, Penjadwal Sistem, dan Google Drive. Keterlacakan seluruh model diringkas pada subbab 4.7.

## 4.1 System Flowchart/Flowmap

### 4.1.1 Flowmap Sistem Berjalan (As-Is)

[Gambar 4.0a Flowmap Sistem Berjalan: sisipkan diagram]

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

[Gambar 4.0b Flowmap Sistem Usulan: sisipkan diagram]

```mermaid
flowchart TB
  subgraph Admin
    A1([Mulai]) --> A2["Kelola pengguna, kategori, template form & poin uji (KF-02, 03, 05)"]
    A2 --> A3["Tambah alat & pasang form sekategori (KF-04, 06)"]
    A3 --> A4["Unduh & cetak QR, tempel di alat (KF-04)"]
    A5["Pantau dasbor & riwayat (KF-11, 12)"] --> A6([Selesai])
  end
  subgraph Penjadwal["Penjadwal Sistem"]
    J1["00.00 WITA: tandai tertunda kemarin jadi terlewati, jalankan riwayat-pengecekan:generate (KF-07)"]
  end
  subgraph Petugas
    P1["Login (KF-01)"] --> P2["Scan QR alat (KF-08)"]
    P4["Isi checklist Terpenuhi/Tidak + catatan (KF-08)"]
    P5["Lihat riwayat pemeriksaan sendiri (KF-10)"]
  end
  subgraph Sistem
    S1["Buat riwayat 'tertunda' untuk setiap form terpasang (KF-07)"]
    S2{Alat ditemukan & punya jadwal hari ini?}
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

Pada sistem usulan, admin menyiapkan data pengguna, kategori, template form dan poin uji, menambahkan alat, memasang form yang sekategori, serta mengunduh dan mencetak QR untuk ditempel pada alat (KF-02 sampai KF-06). Penjadwal Sistem menjalankan perintah riwayat-pengecekan:generate pukul 00.00 WITA untuk menandai riwayat tertunda hari sebelumnya sebagai terlewati, lalu membuat riwayat berstatus tertunda bagi setiap form terpasang (KF-07). Petugas login, memindai QR alat, dan mengisi checklist Terpenuhi/Tidak beserta catatan (KF-01, KF-08). Sistem memeriksa bahwa alat ditemukan dan memiliki jadwal pemeriksaan hari ini serta seluruh poin terjawab. Setelah itu sistem menyimpan riwayat, memperbarui status alat, membuat PDF hasil, dan mengunggahnya ke Google Drive (KF-09). Petugas dapat melihat riwayat pemeriksaannya sendiri (KF-10), sedangkan admin memantau dasbor dan riwayat tanpa rekap manual (KF-11, KF-12). Dibandingkan sistem berjalan, identitas alat dibaca dari QR, semua poin wajib diisi, pemeriksaan yang belum dikerjakan terlihat sebagai tertunda dan yang terlewat ditandai terlewati, status alat diperbarui langsung, dan arsip berupa PDF di Google Drive.

### 4.1.3 Flowmap per Aktor

Flowmap sistem usulan pada subbab 4.1.2 menggambarkan seluruh aktor dalam satu diagram. Agar alur kerja setiap peran lebih mudah dibaca, subbab ini memecahnya menjadi satu flowmap untuk setiap aktor sesuai BAB I, yaitu Admin, Petugas, Penjadwal Sistem, dan Google Drive. Setiap flowmap memuat langkah yang dikerjakan aktor tersebut beserta keputusan dan tanggapan sistem yang menentukan jalannya alur, dan diberi acuan kebutuhan fungsional (KF-xx) agar tetap sejalan dengan use case pada subbab 4.2. Keempat flowmap ini diberi Gambar 4.1 sampai Gambar 4.4. Flowmap sistem berjalan dan sistem usulan pada subbab 4.1.1 dan 4.1.2 diberi nomor Gambar 4.0a dan 4.0b agar urutan nomor flowmap per aktor tidak bergeser.

#### 4.1.3.1 Flowmap Admin

[Gambar 4.1 Flowmap Admin: sisipkan diagram]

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

Admin adalah pengelola data master dan pemantau hasil. Setelah login, admin masuk ke Dasbor lalu memilih menu yang dibutuhkan. Pada menu Pengguna, Kategori, Alat, dan Form, setiap perubahan divalidasi oleh sistem. Bila gagal admin memperbaiki isian, bila lolos data disimpan dan admin kembali ke pemilihan menu. Pada menu Alat, setelah alat tersimpan admin memasang form sekategori dan mengunduh QR untuk ditempel di alat, sehingga alat siap diperiksa petugas dan dimasukkan ke daftar pemeriksaan harian. Menu Riwayat dan Dasbor bersifat hanya baca. Admin tidak mengisi checklist pemeriksaan. Pengisian adalah tugas petugas.

#### 4.1.3.2 Flowmap Petugas

[Gambar 4.2 Flowmap Petugas: sisipkan diagram]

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
  S2 -- Tidak --> S3["Pesan: alat tidak terdaftar"] --> S1
  S2 -- Ya --> S4{"Alat punya jadwal / form pengecekan hari ini?"}
  S4 -- Tidak --> S5["Pesan: alat belum memiliki jadwal / form pengecekan hari ini"] --> S1
  S4 -- Ya --> S6{"Lebih dari 1 form terjadwal hari ini?"}
  S6 -- Ya --> S7["Halaman Pilih Bagian: pilih form yang diperiksa (KF-08)"]
  S6 -- Tidak --> S8{"Status form hari ini?"}
  S7 --> S8
  S8 -- "Sudah dikerjakan / terlewati" --> S9["Pesan: form sudah dikerjakan atau sudah terlewati"] --> S1
  S8 -- Tertunda --> S10["Lihat gambar panduan & daftar poin uji"]
  S10 --> S11["Isi checklist: jawab setiap poin Terpenuhi / Tidak, tambah catatan bila perlu"]
  S11 --> S12{"Semua poin terjawab?"}
  S12 -- Tidak --> S11
  S12 -- Ya --> S13["Simpan: sistem menentukan status, memperbarui alat, & mengarsipkan PDF (KF-08, KF-09)"]
  S13 --> S14["Pesan sukses (atau peringatan bila PDF / unggah gagal)"]
  S14 --> S15{"Alat punya lebih dari 1 form hari ini?"}
  S15 -- Ya --> S7
  S15 -- Tidak --> P5
```

Petugas adalah pelaksana pemeriksaan di lapangan. Setelah login, petugas melihat riwayat pemeriksaannya sendiri pada Beranda (KF-10), lalu memilih Scan untuk memeriksa alat. Sistem membaca ID alat dari QR dan menolak alat yang tidak terdaftar atau belum memiliki jadwal pengecekan hari ini, sehingga petugas kembali ke Scan. Bila alat memiliki lebih dari satu form terjadwal hari ini, sistem menampilkan halaman Pilih Bagian dan petugas memilih form yang akan diperiksa. Form yang sudah dikerjakan atau sudah terlewati ditolak dengan pesan. Untuk form yang masih tertunda, petugas mengisi checklist, wajib menjawab seluruh poin uji, dan dapat menambahkan catatan. Setelah disimpan, sistem menentukan status hasil, memperbarui status alat, dan membuat arsip PDF secara otomatis, sedangkan petugas hanya menerima pesan sukses atau peringatan. Bila alat memiliki lebih dari satu form hari ini, petugas kembali ke Pilih Bagian. Bila tidak, petugas kembali ke Beranda.

#### 4.1.3.3 Flowmap Penjadwal Sistem

[Gambar 4.3 Flowmap Penjadwal Sistem: sisipkan diagram]

```mermaid
flowchart TB
  J1(["Mulai: pukul 00.00 WITA"]) --> J2["Jalankan riwayat-pengecekan:generate (withoutOverlapping, onOneServer) (KF-07)"]
  J2 --> J3["Catat log: proses dimulai"]
  J3 --> J3a["Tandai riwayat tertunda hari sebelumnya sebagai terlewati"]
  J3a --> J4["Ambil 500 form_alat terpasang berikutnya"]
  J4 --> J5{"Terjadi galat?"}
  J5 -- Ya --> J6["Catat galat ke log & laporkan"]
  J6 --> J7["Perintah selesai dengan status gagal"]
  J5 -- Tidak --> J8["Sisipkan satu riwayat berstatus tertunda untuk setiap form"]
  J8 --> J9{"Masih ada form yang belum diproses?"}
  J9 -- Ya --> J4
  J9 -- Tidak --> J10["Catat jumlah riwayat, jumlah terlewati & durasi ke log"]
  J10 --> J11["Perintah selesai dengan status sukses"]
  J7 --> J12([Selesai])
  J11 --> J12
```

Penjadwal Sistem adalah aktor waktu yang bekerja tanpa campur tangan pengguna. Setiap pukul 00.00 WITA penjadwal menjalankan perintah riwayat-pengecekan:generate (KF-07). Perintah ini lebih dahulu menandai seluruh riwayat berstatus tertunda yang dibuat sebelum hari berjalan sebagai terlewati, lalu mengambil seluruh form terpasang secara bertahap, 500 baris per putaran, dan membuat satu riwayat berstatus tertunda untuk setiap form. Daftar tertunda inilah yang menandai pemeriksaan hari itu belum dikerjakan dan terhitung pada Dasbor admin. Bila terjadi galat, penjadwal mencatatnya ke log, melaporkannya, dan mengakhiri perintah dengan status gagal. Bila berhasil, jumlah riwayat yang dibuat, jumlah yang ditandai terlewati, dan durasi proses dicatat ke log.

#### 4.1.3.4 Flowmap Google Drive

[Gambar 4.4 Flowmap Google Drive: sisipkan diagram]

```mermaid
flowchart TB
  subgraph Sistem["Sistem (pemicu)"]
    G1(["Mulai: checklist tersimpan"]) --> G2["Buat PDF A4 hasil pemeriksaan & simpan salinan di server (KF-09)"]
    G2 --> G2a{"PDF berhasil dibuat?"}
    G2a -- Ya --> G3["Kirim PDF melalui GoogleDriveService"]
  end
  subgraph Drive["Google Drive"]
    G4{"Kredensial valid & koneksi tersedia?"}
    G4 -- Ya --> G5["Simpan PDF di folder laporan"]
    G5 --> G6["Kembalikan tautan file"]
  end
  G3 --> G4
  G6 --> G7["Sistem menerima tautan & menyimpannya ke kolom url_drive; arsip PDF lengkap"]
  G2a -- Tidak --> G10["PDF gagal dibuat: galat dicatat ke log & petugas menerima peringatan; data riwayat tetap tersimpan"]
  G4 -- Tidak --> G8["Unggah gagal: galat dicatat ke log; salinan lokal & data riwayat tetap tersimpan"]
  G7 --> G9([Selesai])
  G8 --> G9
  G10 --> G9
```

Google Drive adalah sistem eksternal yang berperan sebagai tempat arsip dokumen. Google Drive tidak memulai alur sendiri, tetapi dipanggil oleh sistem setelah checklist petugas tersimpan (KF-09). Sistem membuat PDF hasil pemeriksaan dan menyimpan salinannya di server. Bila PDF gagal dibuat, galat dicatat ke log, petugas menerima pesan peringatan, dan data riwayat tetap tersimpan. Bila PDF berhasil dibuat, sistem mengunggahnya. Bila kredensial valid dan koneksi tersedia, Google Drive menyimpan file pada folder laporan dan mengembalikan tautannya, lalu sistem menyimpan tautan itu pada kolom url_drive riwayat. Bila unggahan gagal, galat hanya dicatat ke log dan tidak membatalkan hasil pemeriksaan karena data riwayat dan salinan PDF di server sudah tersimpan.

## 4.2 Use Case Diagram

[Gambar 4.5 Use Case Diagram: sisipkan diagram]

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

Use case diagram memuat empat aktor, yaitu Admin, Petugas, Penjadwal Sistem (aktor waktu), dan Google Drive (sistem eksternal), serta use case di dalam batas sistem Sistem Informasi Monitoring Peralatan Keamanan Penerbangan. Garis lurus menunjukkan asosiasi aktor dengan use case, sedangkan garis putus-putus berpanah menunjukkan relasi include dan extend. UC-03 meng-extend UC-04 dan UC-05 karena kategori dapat dikelola langsung dari modal Kelola Kategori pada halaman Alat dan Form. UC-08 meng-include UC-08a (Memindai QR Alat) yang selalu terjadi dan UC-09 (Mengarsipkan Hasil Pemeriksaan) yang selalu dijalankan setelah checklist tersimpan. UC-08a adalah langkah dari KF-08 sehingga tidak memiliki kebutuhan dan diagram tersendiri. Hubungan use case dengan kebutuhan fungsional dan aktor ditunjukkan pada Tabel 4.13.

**Tabel 4.13 Hubungan Use Case, Kebutuhan Fungsional, dan Aktor**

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

**Tabel 4.1 Use Case Description UC-01 Login & Logout**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-01 Login & Logout |
| Aktor | Admin, Petugas |
| Tujuan | Masuk ke sistem sesuai peran dan keluar dari sesi |
| Precondition | Akun sudah dibuat admin dan berstatus aktif |
| Input | Username (id), kata sandi (password), dan opsional ingat saya |
| Alur Utama | 1. Pengguna membuka halaman login. 2. Mengisi username dan kata sandi lalu menekan Masuk. 3. Sistem memeriksa batas percobaan login (throttle 5 permintaan per menit per IP) dan memvalidasi isian wajib. 4. Sistem mencari pengguna aktif dan mencocokkan kata sandi. 5. Sistem membuat sesi dan meregenerasinya. 6. Sistem mengarahkan admin ke Dasbor dan petugas ke Beranda. Pada setiap permintaan berikutnya middleware CekPeran memastikan peran pengguna sesuai rute yang dibuka. 7. Setelah selesai, pengguna menekan Keluar. 8. Sistem menghapus sesi, meregenerasi token, dan menampilkan halaman login. |
| Output | Halaman Dasbor atau Beranda Petugas. Halaman login setelah keluar |
| Postcondition | Pengguna terautentikasi (atau sesi berakhir setelah logout) |
| Alternatif/Exception | 3a. Isian kosong → pesan "wajib diisi". 3b. Lebih dari 5 permintaan login per menit dari IP yang sama → ditolak HTTP 429. 3c. Lebih dari 5 percobaan gagal per 60 detik untuk username dan IP yang sama → pesan "Terlalu banyak percobaan login. Coba lagi dalam {detik} detik." 4a. Username salah, kata sandi salah, atau akun nonaktif → pesan galat seragam, kembali ke halaman login. 6a. Pengguna yang belum login membuka halaman admin atau petugas → diarahkan ke halaman login. 6b. Pengguna login membuka halaman milik peran lain → ditolak HTTP 403 dengan pesan "Anda tidak memiliki hak akses ke halaman ini." |

**Tabel 4.2 Use Case Description UC-02 Mengelola Pengguna**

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
| Alternatif/Exception | 3a. Ubah: admin memilih pengguna → mengubah nama/peran/status aktif atau mengisi kata sandi baru (reset) → Simpan. Kata sandi di-hash hanya bila diisi. 3b. Pengguna yang sedang login mengubah username sendiri → sistem login ulang dengan username baru. 5a. Validasi gagal → pesan galat. Akun tidak dapat dihapus. |

**Tabel 4.3 Use Case Description UC-03 Mengelola Kategori Alat**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-03 Mengelola Kategori Alat |
| Aktor | Admin |
| Tujuan | Mengelompokkan alat dan template form berdasarkan jenis alat |
| Precondition | Admin login. Modal Kelola Kategori dibuka dari halaman Alat atau Form |
| Input | Nama kategori dan kategori tujuan saat hapus |
| Alur Utama | 1. Admin membuka Kelola Kategori. 2. Sistem menampilkan daftar kategori beserta jumlah alat dan form yang memakainya. 3. Admin memilih Tambah dan mengisi nama. 4. Sistem memvalidasi nama. 5. Sistem menyimpan kategori. 6. Sistem menampilkan kategori terbaru. |
| Output | Daftar kategori terbarui |
| Postcondition | Kategori dapat dipilih pada alat dan template form |
| Alternatif/Exception | 3a. Ubah: admin mengganti nama kategori → langkah 4–6. 3b. Hapus: bila kategori masih dipakai alat/form, admin wajib memilih kategori tujuan. Sistem memindahkan semua alat dan template form ke kategori tujuan, lalu menghapus kategori dalam satu transaksi. 3c. Hapus tanpa kategori tujuan padahal masih dipakai → ditolak dengan pesan galat. 4a. Validasi gagal → pesan galat. |

**Tabel 4.4 Use Case Description UC-04 Mengelola Alat & Mengunduh QR**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-04 Mengelola Alat & Mengunduh QR |
| Aktor | Admin |
| Tujuan | Menyediakan data alat sebagai objek pemeriksaan dan kode QR untuk ditempel di alat |
| Precondition | Admin login. Minimal satu kategori alat ada |
| Input | ID alat, kategori, model, lokasi, deskripsi, serta kata kunci dan filter kategori/status |
| Alur Utama | 1. Admin membuka menu Alat. 2. Sistem menampilkan daftar alat (cari, filter kategori/status, pagination). 3. Admin memilih Tambah dan mengisi data. 4. Admin menekan Simpan. 5. Sistem memvalidasi (ID unik, alpha_dash, maksimal 20 karakter, kategori ada). 6. Sistem menyimpan alat dengan status awal bagus. 7. Sistem membuka halaman detail alat dengan pesan sukses. |
| Output | Alat baru di daftar |
| Postcondition | Alat tersimpan dan dapat dipasangi form serta diunduh QR-nya |
| Alternatif/Exception | 3a. Ubah: admin memilih alat → ubah data → simpan. 3b. Hapus: konfirmasi → sistem melepas form terpasang (riwayat tertunda dihapus, riwayat terisi tetap ada sebagai arsip) lalu menghapus alat dalam satu transaksi. 3c. Unduh QR: admin membuka detail alat → sistem menampilkan QR dari ID alat → admin menekan Unduh → browser menyimpan file JPG. 5a. Validasi gagal → pesan galat. |

**Tabel 4.5 Use Case Description UC-05 Mengelola Template Form & Poin Uji**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-05 Mengelola Template Form & Poin Uji |
| Aktor | Admin |
| Tujuan | Menyusun isi checklist (form dan poin uji) tiap kategori alat tanpa mengubah kode |
| Precondition | Admin login. Minimal satu kategori alat ada |
| Input | Nama form, kategori, gambar panduan (PNG/JPG maksimal 5 MB, opsional), serta nama poin uji |
| Alur Utama | 1. Admin membuka menu Form. 2. Sistem menampilkan daftar template (filter kategori, jumlah tugas dan alat). 3. Admin memilih Tambah, mengisi nama, kategori, dan gambar. 4. Sistem memvalidasi isian. 5. Sistem menyimpan gambar ke penyimpanan publik dan menyimpan template. 6. Sistem membuka halaman Tugas template tersebut. 7. Admin menambah poin uji (nama) dan menyimpan. 8. Sistem memvalidasi dan menyimpan poin uji di bawah template. |
| Output | Template form beserta poin ujinya |
| Postcondition | Template dapat dipasang ke alat sekategori (UC-06) |
| Alternatif/Exception | 3a. Ubah template: ganti nama/kategori, ganti atau hapus gambar. 7a. Ubah/hapus poin uji. 3b. Hapus template: sistem melepasnya dari semua alat, menghapus poin uji dan gambar yang tidak dipakai template lain dalam satu transaksi. Riwayat terisi tetap ada. 4a/8a. Validasi gagal → pesan galat. |

**Tabel 4.6 Use Case Description UC-06 Memasang Form ke Alat**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-06 Memasang Form ke Alat |
| Aktor | Admin |
| Tujuan | Menentukan form yang harus diperiksa pada setiap alat |
| Precondition | Admin login. Alat dan template form sekategori sudah ada |
| Input | Alat dan satu atau lebih template form |
| Alur Utama | 1. Admin membuka detail alat lalu Kelola Form. 2. Sistem menampilkan form terpasang dan template sekategori yang belum terpasang. 3. Admin memilih Tambah Form, mencentang template, lalu Simpan. 4. Sistem memastikan template sekategori dan belum terpasang pada alat itu. 5. Sistem menyimpan baris form_alat untuk tiap template. 6. Sistem menampilkan pesan sukses. |
| Output | Daftar form pada alat terbarui |
| Postcondition | Form masuk daftar pemeriksaan harian berikutnya (UC-07) dan dapat dipilih petugas |
| Alternatif/Exception | 3a. Lihat tugas: admin membuka form terpasang → sistem menampilkan poin uji (hanya baca). 3b. Lepas form: admin memilih form terpasang → Lepas → konfirmasi. Sistem menghapus riwayat tertunda, lalu menghapus form_alat bila belum memiliki riwayat terisi atau mengosongkan id_alat-nya bila sudah (riwayat terisi tetap tersimpan). 4a. Beda kategori atau sudah terpasang → ditolak dengan pesan galat. |

**Tabel 4.7 Use Case Description UC-07 Membuat Daftar Pemeriksaan Harian**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-07 Membuat Daftar Pemeriksaan Harian |
| Aktor | Penjadwal Sistem (aktor waktu) |
| Tujuan | Membuat daftar pemeriksaan yang harus dikerjakan hari itu sehingga pemeriksaan yang terlewat terlihat |
| Precondition | Laravel Scheduler aktif (cron) |
| Input | Waktu 00.00 WITA |
| Alur Utama | 1. Penjadwal menjalankan riwayat-pengecekan:generate (withoutOverlapping, onOneServer). 2. Sistem mencatat log dimulai. 3. Sistem menandai semua riwayat berstatus tertunda yang dibuat sebelum awal hari berjalan (WITA), atau yang belum memiliki dibuat_pada, sebagai terlewati. 4. Sistem mengambil semua form_alat yang masih terpasang per 500 baris. 5. Sistem menyisipkan satu riwayat_pengecekan berstatus tertunda, dengan dibuat_pada hari ini, untuk setiap form. 6. Sistem mencatat jumlah riwayat yang dibuat, jumlah yang ditandai terlewati, dan durasi ke log dan menyelesaikan perintah dengan status sukses. |
| Output | Baris riwayat_pengecekan berstatus tertunda untuk hari berjalan. Riwayat tertunda hari sebelumnya berstatus terlewati |
| Postcondition | Daftar pemeriksaan hari ini (dibuat_pada hari ini) tersedia dan terhitung di Dasbor (UC-12). Pemeriksaan hari sebelumnya yang tidak dikerjakan tercatat terlewati |
| Alternatif/Exception | 3a/5a. Terjadi galat → dicatat ke log, dilaporkan, dan perintah mengembalikan status gagal. Di lingkungan lokal, jadwal berjalan tiap 10 detik untuk keperluan uji dan setiap proses menganggap semua riwayat tertunda sebelumnya sebagai hari yang sudah lewat. |

**Tabel 4.8 Use Case Description UC-08 Melakukan Pemeriksaan Alat**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-08 Melakukan Pemeriksaan Alat (termasuk UC-08a Memindai QR Alat) |
| Aktor | Petugas |
| Tujuan | Mencatat hasil pemeriksaan satu form pada satu alat, dari pemindaian QR sampai status alat terbarui |
| Precondition | Petugas login. QR tertempel di alat. Izin kamera diberikan. Alat memiliki form terjadwal hari ini (riwayat tertunda dari UC-07) |
| Input | Gambar QR, jawaban setiap poin uji (Terpenuhi/Tidak), catatan (opsional, maksimal 1000 karakter, wajib bila ada poin "Tidak") |
| Alur Utama | 1. Petugas membuka menu Scan. 2. (UC-08a) Kamera membaca QR, sistem mengambil ID alat (ID polos atau segmen terakhir URL) lalu mengirimkannya ke server. 3. Sistem memvalidasi format kode dan memastikan alat terdaftar. 4. Sistem mengenkripsi ID alat menjadi token, lalu mengarahkan Petugas ke URL pemeriksaan yang memuat token tersebut sehingga ID asli tidak tampil pada URL. 5. Sistem mendekripsi token, mencari alat, lalu mengambil form yang terjadwal hari ini dari riwayat_pengecekan (dibuat_pada hari ini). Bila hanya ada satu form dan masih tertunda, sistem membuka form pemeriksaan (ID form juga berupa token terenkripsi pada URL). 6. Sistem menampilkan nama alat, gambar panduan, dan daftar poin uji. 7. Petugas menjawab setiap poin, menambah catatan bila perlu, lalu menekan Simpan. 8. Sistem mendekripsi token form, memastikan riwayat form itu hari ini masih tertunda, dan memvalidasi semua poin terjawab. 9. Sistem menentukan status hasil (kurang_bagus bila ada satu "Tidak", selain itu bagus). 10. Dalam satu transaksi, sistem memperbarui riwayat tertunda hari ini (mengisi petugas, catatan, status, dan waktu cek), lalu memperbarui status alat. Alat dengan satu form: perlu_perbaikan bila ada satu "Tidak", selain itu bagus. Alat dengan lebih dari satu form hari ini: perlu_perbaikan bila ada form kurang_bagus hari ini, bagus hanya bila semua form aktif hari ini bagus, selain itu status tidak berubah. 11. Sistem menjalankan UC-09 Mengarsipkan Hasil Pemeriksaan. 12. Sistem menampilkan pesan sukses "Checklist {alat atau form} tersimpan & PDF terunggah ke Drive!" dan kembali ke halaman Pilih Bagian bila alat punya lebih dari satu form hari ini, selain itu ke Beranda. |
| Output | Riwayat tersimpan, status alat terbarui, pesan sukses |
| Postcondition | Riwayat tidak lagi tertunda. Muncul pada riwayat admin (UC-11), riwayat petugas (UC-10), dan dasbor (UC-12) |
| Alternatif/Exception | 3a. Format kode QR tidak valid → kembali ke Scan dengan pesan "Format kode QR alat tidak valid." 3b. Alat tidak terdaftar → kembali ke Scan dengan pesan "Alat dengan kode "{kode}" tidak terdaftar." 5a. Token pada URL tidak valid atau telah dimodifikasi → kembali ke Scan dengan pesan "Tautan alat tidak valid atau telah dimodifikasi." (untuk token form: "Tautan form tidak valid atau telah dimodifikasi."). 5b. Alat belum punya jadwal hari ini → kembali ke Scan dengan pesan "Alat '{kode}' belum memiliki jadwal/form pengecekan hari ini." (bila tautan form dibuka langsung: "Form {nama form} belum memiliki jadwal pengecekan hari ini."). 5c. Alat punya lebih dari satu form terjadwal hari ini → sistem menampilkan halaman Pilih Bagian berisi kartu setiap form beserta statusnya, petugas memilih form yang masih tertunda, lalu alur berlanjut ke langkah 6. 5d. Form sudah dikerjakan → kembali ke Scan (atau Pilih Bagian bila alat punya lebih dari satu form) dengan pesan "Form alat '{kode}' sudah dikerjakan dengan hasil {status}." (atau "Form {nama form} sudah dikerjakan dengan hasil {status}."). 5e. Form sudah terlewati → kembali dengan peringatan "Form alat '{kode}' sudah terlewati dan tidak dapat dikerjakan." (atau "Form {nama form} sudah terlewati dan tidak dapat dikerjakan."). 8a. Tidak ada riwayat tertunda hari ini untuk form itu (sudah dikerjakan atau tidak dalam status tertunda) → kembali ke Pilih Bagian bila alat punya lebih dari satu form, selain itu ke Beranda, dengan peringatan "Form {nama form} sudah dikerjakan atau tidak dalam status tertunda." 8b. Ada poin kosong → kembali ke form dengan pesan "Semua poin pengecekan wajib diisi." (atau "Semua poin pengecekan wajib diisi lengkap."). 8c. Ada poin "Tidak" tetapi catatan kosong → kembali ke form dengan pesan "Catatan wajib diisi karena terdapat pilihan yang tidak terpenuhi." 8d. Form yang sama sudah disimpan oleh Petugas yang sama dalam 15 detik terakhir → tidak disimpan ulang, kembali ke Beranda dengan pesan "Laporan pengecekan sebelumnya sudah tersimpan." |

**Tabel 4.9 Use Case Description UC-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive)**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) |
| Aktor | Google Drive (sekunder), dipicu otomatis dari UC-08 oleh Petugas |
| Tujuan | Mengganti arsip kertas dengan dokumen PDF yang tersimpan di server dan Google Drive |
| Precondition | Checklist sudah tersimpan (UC-08 langkah 10 berhasil). Kredensial Google Drive terpasang |
| Input | Riwayat yang baru tersimpan, alat, template form, poin uji, jawaban, catatan, petugas |
| Alur Utama | 1. Sistem mengambil lokasi gambar panduan (bila ada). 2. Sistem membuat PDF A4 dari tampilan pdf-hasil-pengecekan (DomPDF) berisi kode laporan, data alat, petugas, waktu, tabel jawaban, dan catatan. 3. Sistem menamai file Y-m-d_H-i_{id_alat}_{kode}.pdf. 4. Sistem menyimpan salinan di storage/app/public/laporan-pdf. 5. Sistem mengunggah PDF ke folder Google Drive melalui GoogleDriveService. 6. Google Drive menyimpan file dan mengembalikan tautannya. 7. Sistem menyimpan tautan itu pada kolom url_drive riwayat (PetugasController::simpanForm). |
| Output | File PDF di server dan di Google Drive. Tautan tersimpan pada url_drive |
| Postcondition | Hasil pemeriksaan terdokumentasi dan tautannya tersimpan pada url_drive. Data pemeriksaan di basis data tidak terpengaruh oleh hasil pembuatan PDF atau unggah |
| Alternatif/Exception | 2a. PDF gagal dibuat atau disimpan → galat dicatat ke log, langkah 5 sampai 7 dilewati, dan petugas menerima peringatan "Checklist {alat atau form} tersimpan di sistem, tetapi file PDF gagal dibuat. Hubungi admin." Data riwayat tetap tersimpan. 5a. Unggah gagal (kredensial salah, koneksi putus) → galat dicatat ke log. Salinan lokal dan data riwayat tetap tersimpan, url_drive tetap kosong, dan petugas menerima peringatan "Checklist {alat atau form} tersimpan & PDF lokal dibuat, tetapi gagal diunggah ke Google Drive." |

**Tabel 4.10 Use Case Description UC-10 Melihat Riwayat Pemeriksaan Pribadi**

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

**Tabel 4.11 Use Case Description UC-11 Melihat Riwayat Pengecekan**

| Item | Isi |
| --- | --- |
| Nama Use Case | UC-11 Melihat Riwayat Pengecekan |
| Aktor | Admin |
| Tujuan | Menelusuri hasil pemeriksaan semua alat dan petugas |
| Precondition | Admin login |
| Input | Kata kunci, kategori, status, halaman |
| Alur Utama | 1. Admin membuka menu Riwayat. 2. Sistem menampilkan riwayat dengan status tertunda lebih dahulu, kemudian yang terbaru (25 per halaman). 3. Admin mengetik kata kunci atau memilih filter kategori dan status. 4. Sistem menjalankan pencarian dan filter. 5. Sistem menampilkan tabel riwayat dengan badge status. 6. Admin membuka modal detail (kode CHK-YYYYMMDD-NNN, alat, form, petugas, waktu, status, catatan, dan tombol Buka Drive bila tautan url_drive tersedia). |
| Output | Tabel riwayat dan modal detail |
| Postcondition | - (hanya baca, riwayat tidak dapat diubah atau dihapus dari antarmuka) |
| Alternatif/Exception | 4a. Tidak ada hasil → tampil keadaan kosong. Riwayat yang alat, form, atau petugasnya sudah dihapus tetap tampil dengan tanda "-". |

**Tabel 4.12 Use Case Description UC-12 Melihat Dasbor**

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

[Gambar 4.6 Activity Diagram Login & Logout: sisipkan diagram]

```mermaid
flowchart TB
    subgraph PGN["Pengguna"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka halaman login"])
        A2(["Isi username dan kata sandi lalu tekan Masuk"])
        A14(["Buka halaman admin atau petugas"])
        A10(["Tekan Keluar"])
    end
    subgraph SIS["Sistem"]
        T1{"Batas percobaan login terlampaui?"}
        T2(["Tolak percobaan dan minta menunggu"])
        E0@{ shape: fr-circ, label: "end" }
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
        D4{"Peran sesuai halaman yang dibuka?"}
        A13(["Tolak akses dengan HTTP 403"])
        E4@{ shape: fr-circ, label: "end" }
        A11(["Hapus sesi dan regenerasi token"])
        A12(["Tampilkan halaman login"])
        E3@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> T1
    T1 -->|"[terlampaui]"| T2 --> E0
    T1 -->|"[belum terlampaui]"| A3 --> D1
    D1 -->|"[isian kosong]"| A4 --> E1
    D1 -->|"[isian lengkap]"| A5 --> D2
    D2 -->|"[username salah, kata sandi salah, atau akun nonaktif]"| A6 --> E2
    D2 -->|"[kredensial valid]"| A7 --> D3
    D3 -->|"[admin]"| A8 --> M1
    D3 -->|"[petugas]"| A9 --> M1
    M1 --> A14 --> D4
    D4 -->|"[peran tidak sesuai]"| A13 --> E4
    D4 -->|"[peran sesuai]"| A10 --> A11 --> A12 --> E3
```

AD-01 menunjukkan pengguna membuka halaman login, mengisi username dan kata sandi, lalu menekan Masuk. Sistem lebih dahulu memeriksa batas percobaan login (maksimal 5 permintaan per menit per alamat IP, dan 5 percobaan gagal per 60 detik untuk username dan IP yang sama). Bila terlampaui, percobaan ditolak dan pengguna diminta menunggu. Bila belum terlampaui, sistem memvalidasi isian wajib. Bila ada yang kosong, pesan wajib diisi ditampilkan dan alur berakhir. Bila lengkap, sistem mencari pengguna aktif dan mencocokkan kata sandi. Username salah, kata sandi salah, atau akun nonaktif menghasilkan pesan galat yang seragam. Bila kredensial valid, sistem membuat sesi dan meregenerasinya, lalu mengarahkan admin ke Dasbor dan petugas ke Beranda. Ketika pengguna membuka halaman admin atau petugas, middleware CekPeran memeriksa peran: peran yang tidak sesuai ditolak dengan HTTP 403, sedangkan pengguna yang belum login diarahkan ke halaman login. Setelah selesai, pengguna menekan Keluar, sistem menghapus sesi, meregenerasi token, dan menampilkan halaman login.

[Gambar 4.7 Activity Diagram Mengelola Pengguna: sisipkan diagram]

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

AD-02 menunjukkan admin membuka menu Pengguna dan sistem menampilkan daftar pengguna (cari, urut nama, pagination). Admin memilih Tambah untuk mengisi data pengguna baru atau Ubah untuk mengganti nama, peran, status aktif, atau mengisi kata sandi baru, lalu menekan Simpan. Sistem memvalidasi data. Bila tidak valid ditampilkan pesan galat. Bila valid, kata sandi di-hash hanya jika diisi, data disimpan, dan sistem melakukan login ulang bila pengguna yang sedang login mengubah username-nya sendiri. Alur diakhiri pesan sukses. Akun tidak dapat dihapus sehingga tidak ada cabang hapus.

[Gambar 4.8 Activity Diagram Mengelola Kategori Alat: sisipkan diagram]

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

AD-03 menunjukkan pengelolaan kategori dari modal Kelola Kategori. Sistem menampilkan daftar kategori beserta jumlah alat dan form yang memakainya. Pada Tambah dan Ubah, nama kategori divalidasi lalu disimpan. Nama yang tidak valid menghasilkan pesan galat. Pada Hapus, bila kategori masih dipakai alat atau form, admin wajib memilih kategori tujuan. Tanpa kategori tujuan penghapusan ditolak, sedangkan bila dipilih sistem memindahkan alat dan template form ke kategori tujuan sebelum kategori dihapus dalam satu transaksi. Kategori yang tidak dipakai langsung dihapus. Alur diakhiri dengan tampilan kategori terbaru.

[Gambar 4.9 Activity Diagram Mengelola Alat & Mengunduh QR: sisipkan diagram]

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

AD-04 menunjukkan admin mengelola alat dari menu Alat. Pada Tambah dan Ubah, data divalidasi. Bila valid, alat disimpan (alat baru berstatus awal bagus) lalu sistem membuka detail alat dengan pesan sukses. Pada Hapus, sistem melepas form terpasang beserta riwayat tertunda lalu menghapus alat dalam satu transaksi, sedangkan riwayat terisi tetap tersimpan sebagai arsip. Pada Unduh QR, admin membuka detail alat, sistem menampilkan QR dari ID alat, dan setelah admin menekan Unduh, file JPG disimpan oleh browser.

[Gambar 4.10 Activity Diagram Mengelola Template Form & Poin Uji: sisipkan diagram]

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

AD-05 menunjukkan admin mengelola template form dari menu Form. Pada Tambah dan Ubah, isian divalidasi. Bila valid, sistem menyimpan gambar panduan ke penyimpanan publik, menyimpan template, dan membuka halaman Tugas template. Di halaman itu admin menambah, mengubah, atau menghapus poin uji secara berulang. Setiap poin divalidasi, lalu disimpan atau ditolak dengan pesan galat, dan pengulangan berhenti saat admin tidak lagi mengelola poin uji. Pada Hapus, sistem melepas template dari semua alat, menghapus poin uji dan template, serta gambar yang tidak dipakai template lain dalam satu transaksi, sedangkan riwayat terisi tetap tersimpan.

[Gambar 4.11 Activity Diagram Memasang Form ke Alat: sisipkan diagram]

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

AD-06 menunjukkan admin mengelola form pada satu alat dari halaman Kelola Form. Pada Pasang, sistem menerima template hanya bila sekategori dengan alat dan belum terpasang. Bila lolos, form_alat disimpan untuk tiap template dan pesan sukses ditampilkan, bila tidak ditampilkan pesan galat. Pada Lihat tugas, sistem menampilkan poin uji form terpasang secara hanya baca. Pada Lepas, sistem menghapus riwayat tertunda lalu menghapus form_alat bila belum memiliki riwayat terisi, atau mengosongkan id_alat-nya bila sudah, sehingga riwayat terisi tetap tersimpan.

[Gambar 4.12 Activity Diagram Membuat Daftar Pemeriksaan Harian: sisipkan diagram]

```mermaid
flowchart TB
    subgraph JDW["Penjadwal Sistem"]
        S@{ shape: f-circ, label: "start" }
        A1(["Jalankan perintah riwayat-pengecekan:generate pukul 00.00 WITA"])
    end
    subgraph SIS["Sistem"]
        A2(["Catat log dimulai"])
        A2a(["Tandai riwayat tertunda hari sebelumnya sebagai terlewati"])
        M1{ }
        A3(["Ambil form_alat terpasang per 500 baris"])
        A4(["Sisipkan riwayat tertunda untuk setiap form"])
        D1{"Terjadi galat?"}
        A5(["Catat galat ke log dan laporkan"])
        A6(["Kembalikan status gagal"])
        E1@{ shape: fr-circ, label: "end" }
        D2{"Masih ada batch?"}
        A7(["Catat jumlah dibuat, jumlah terlewati, dan durasi ke log"])
        A8(["Selesaikan perintah dengan status sukses"])
        E2@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> A2a --> M1 --> A3 --> A4 --> D1
    D1 -->|"[terjadi galat]"| A5 --> A6 --> E1
    D1 -->|"[tidak ada galat]"| D2
    D2 -->|"[masih ada batch]"| M1
    D2 -->|"[semua batch selesai]"| A7 --> A8 --> E2
```

AD-07 menunjukkan Penjadwal Sistem menjalankan perintah riwayat-pengecekan:generate pukul 00.00 WITA (tanpa tumpang tindih dan hanya pada satu server). Sistem mencatat log dimulai, menandai riwayat berstatus tertunda dari hari sebelumnya sebagai terlewati, mengambil form_alat yang masih terpasang per 500 baris, dan menyisipkan satu riwayat berstatus tertunda untuk setiap form. Pengambilan dan penyisipan diulang selama masih ada batch. Bila terjadi galat, galat dicatat ke log, dilaporkan, dan perintah mengembalikan status gagal. Bila semua batch selesai, jumlah riwayat yang dibuat, jumlah yang ditandai terlewati, dan durasi dicatat ke log dan perintah selesai dengan status sukses.

[Gambar 4.13 Activity Diagram Melakukan Pemeriksaan Alat: sisipkan diagram]

```mermaid
flowchart TB
    subgraph PTG["Petugas"]
        S@{ shape: f-circ, label: "start" }
        A1(["Buka menu Scan"])
        A2(["Arahkan kamera ke QR alat"])
        A14(["Pilih form yang masih tertunda pada halaman Pilih Bagian"])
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
        A9(["Dekripsi token lalu cari alat beserta form terjadwal hari ini"])
        D3{"Token valid?"}
        A10(["Tampilkan pesan tautan tidak valid"])
        E3@{ shape: fr-circ, label: "end" }
        D4{"Alat punya form terjadwal hari ini?"}
        A11(["Tampilkan pesan alat belum memiliki jadwal hari ini"])
        E4@{ shape: fr-circ, label: "end" }
        D10{"Lebih dari 1 form terjadwal hari ini?"}
        A29(["Tampilkan halaman Pilih Bagian"])
        D11{"Status form hari ini?"}
        A30(["Tampilkan pesan form sudah dikerjakan atau terlewati"])
        E7@{ shape: fr-circ, label: "end" }
        A12(["Buka form pemeriksaan"])
        A13(["Tampilkan nama alat, gambar panduan, dan poin uji"])
        A19(["Dekripsi token form dan periksa riwayat tertunda hari ini"])
        D12{"Riwayat tertunda hari ini ada?"}
        A32(["Tampilkan pesan form sudah dikerjakan atau tidak dalam status tertunda"])
        E9@{ shape: fr-circ, label: "end" }
        A33(["Validasi semua poin terjawab"])
        D6{"Semua poin terjawab?"}
        A20(["Tampilkan pesan semua poin wajib diisi"])
        D7{"Catatan terisi bila ada poin Tidak?"}
        A21(["Tampilkan pesan catatan wajib diisi"])
        D8{"Form sudah disimpan dalam 15 detik terakhir?"}
        A22(["Tampilkan pesan laporan sudah tersimpan dan kembali ke Beranda"])
        E5@{ shape: fr-circ, label: "end" }
        D9{"Ada poin Tidak?"}
        A23(["Tetapkan status riwayat kurang_bagus"])
        A24(["Tetapkan status riwayat bagus"])
        M2{ }
        A25(["Perbarui riwayat tertunda hari ini, isi petugas dan waktu"])
        D13{"Alat punya lebih dari 1 form hari ini?"}
        A26(["Perbarui status alat: perlu_perbaikan bila ada poin Tidak, selain itu bagus"])
        A34(["Sinkronkan status alat dari semua form hari ini"])
        M3{ }
        A27(["Arsipkan hasil pemeriksaan UC-09"])
        A28(["Tampilkan pesan sukses dan kembali ke Pilih Bagian atau Beranda"])
        E6@{ shape: fr-circ, label: "end" }
    end

    S --> A1 --> A2 --> A3 --> A4 --> D1
    D1 -->|"[format tidak valid]"| A5 --> E1
    D1 -->|"[format valid]"| A6 --> D2
    D2 -->|"[alat tidak terdaftar]"| A7 --> E2
    D2 -->|"[alat terdaftar]"| A8 --> A9 --> D3
    D3 -->|"[token tidak valid atau dimodifikasi]"| A10 --> E3
    D3 -->|"[token valid]"| D4
    D4 -->|"[belum ada jadwal hari ini]"| A11 --> E4
    D4 -->|"[ada jadwal]"| D10
    D10 -->|"[lebih dari 1 form]"| A29 --> A14 --> D11
    D10 -->|"[hanya 1 form]"| D11
    D11 -->|"[sudah dikerjakan atau terlewati]"| A30 --> E7
    D11 -->|"[tertunda]"| A12 --> A13 --> M1
    M1 --> A16 --> D5
    D5 -->|"[masih ada]"| M1
    D5 -->|"[semua sudah dijawab]"| A17 --> A18 --> A19 --> D12
    D12 -->|"[tidak ada riwayat tertunda hari ini]"| A32 --> E9
    D12 -->|"[ada]"| A33 --> D6
    D6 -->|"[ada poin kosong]"| A20 --> M1
    D6 -->|"[semua terjawab]"| D7
    D7 -->|"[ada poin Tidak, catatan kosong]"| A21 --> M1
    D7 -->|"[catatan sesuai]"| D8
    D8 -->|"[sudah disimpan oleh petugas yang sama]"| A22 --> E5
    D8 -->|"[belum disimpan]"| D9
    D9 -->|"[ada poin Tidak]"| A23 --> M2
    D9 -->|"[semua Terpenuhi]"| A24 --> M2
    M2 --> A25 --> D13
    D13 -->|"[hanya 1 form]"| A26 --> M3
    D13 -->|"[lebih dari 1 form]"| A34 --> M3
    M3 --> A27 --> A28 --> E6
```

AD-08 menunjukkan alur pemeriksaan oleh petugas, mulai dari menu Scan dan pemindaian QR (UC-08a). Sistem membaca QR, mengambil ID alat, lalu memvalidasi format kode dan memastikan alat terdaftar. Format tidak valid atau alat tidak terdaftar mengembalikan petugas ke Scan dengan pesan. Sistem lalu mengenkripsi ID alat menjadi token pada URL, mendekripsinya kembali, dan mencari form yang terjadwal hari ini pada riwayat_pengecekan. Token yang tidak valid atau alat yang belum memiliki jadwal hari ini juga mengembalikan petugas ke Scan. Bila alat memiliki lebih dari satu form terjadwal hari ini, sistem menampilkan halaman Pilih Bagian dan petugas memilih form. Form yang sudah dikerjakan atau sudah terlewati ditolak dengan pesan. Form yang masih tertunda dibuka dengan nama alat, gambar panduan, serta poin uji. Petugas menjawab setiap poin secara berulang, mengisi catatan bila perlu, lalu menekan Simpan.

Sistem memeriksa bahwa riwayat form itu hari ini masih tertunda. Bila tidak, petugas kembali dengan pesan. Sistem lalu memvalidasi hasilnya. Poin yang kosong atau catatan yang kosong padahal ada poin Tidak mengembalikan petugas ke form dengan pesan, sedangkan form yang sama yang sudah disimpan petugas yang sama dalam 15 detik terakhir tidak disimpan ulang dan petugas kembali ke Beranda. Bila lolos, sistem menentukan status hasil (kurang_bagus bila ada satu Tidak, selain itu bagus) dan memperbarui riwayat tertunda hari ini. Status alat pada alat dengan satu form ditetapkan perlu_perbaikan bila ada satu Tidak, selain itu bagus. Pada alat dengan lebih dari satu form, status disinkronkan dari hasil semua form hari ini. Sistem kemudian menjalankan pengarsipan (UC-09) dan menampilkan pesan sukses, lalu petugas kembali ke Pilih Bagian bila alat punya lebih dari satu form hari ini, selain itu ke Beranda.

[Gambar 4.14 Activity Diagram Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive): sisipkan diagram]

```mermaid
flowchart TB
    subgraph SIS["Sistem"]
        S@{ shape: f-circ, label: "start" }
        A1(["Ambil lokasi gambar panduan"])
        A2(["Buat PDF A4 dari tampilan hasil pemeriksaan"])
        A3(["Tentukan nama file PDF"])
        A4(["Simpan salinan PDF di storage/app/public/laporan-pdf"])
        D0{"PDF berhasil dibuat dan disimpan?"}
        A9(["Catat galat PDF ke log dan tampilkan peringatan PDF gagal dibuat"])
        E3@{ shape: fr-circ, label: "end" }
        A5(["Unggah PDF lewat GoogleDriveService"])
        D1{"Kredensial valid dan koneksi tersedia?"}
        A6(["Terima tautan file"])
        A8(["Simpan tautan ke kolom url_drive"])
        E1@{ shape: fr-circ, label: "end" }
        A7(["Catat galat ke log"])
        E2@{ shape: fr-circ, label: "end" }
    end
    subgraph GDR["Google Drive"]
        G1(["Simpan file di folder laporan dan kembalikan tautan"])
    end

    S --> A1 --> A2 --> A3 --> A4 --> D0
    D0 -->|"[PDF gagal dibuat]"| A9 --> E3
    D0 -->|"[PDF tersimpan]"| A5 --> D1
    D1 -->|"[unggah berhasil]"| G1 --> A6 --> A8 --> E1
    D1 -->|"[unggah gagal]"| A7 --> E2
```

AD-09 dimulai otomatis dari UC-08 setelah checklist tersimpan. Sistem mengambil lokasi gambar panduan, membuat PDF A4 dari tampilan hasil pemeriksaan, menentukan nama file, dan menyimpan salinan di server. Bila PDF gagal dibuat atau disimpan, galat dicatat ke log dan petugas menerima peringatan bahwa PDF gagal dibuat. Data riwayat tetap tersimpan. Bila berhasil, sistem mengunggah PDF lewat GoogleDriveService. Bila kredensial valid dan koneksi tersedia, Google Drive menyimpan file di folder laporan dan mengembalikan tautannya, lalu sistem menyimpan tautan itu pada kolom url_drive. Bila unggahan gagal, galat hanya dicatat ke log. Salinan lokal dan data riwayat tetap tersimpan.

[Gambar 4.15 Activity Diagram Melihat Riwayat Pemeriksaan Pribadi: sisipkan diagram]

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

[Gambar 4.16 Activity Diagram Melihat Riwayat Pengecekan: sisipkan diagram]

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

[Gambar 4.17 Activity Diagram Melihat Dasbor: sisipkan diagram]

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

Setiap use case digambarkan dalam satu sequence diagram (SD-01 sampai SD-12) yang konsisten dengan activity diagram dan use case description. Partisipan disusun dengan pola Boundary-Control-Entity. Boundary memakai nama berkas view Blade, control memakai nama class Controller, FormRequest, Service, atau Command, dan entity memakai nama tabel database. Nama method memakai nama method pada kode di folder app/. Gambar sequence diagram dibuat pada satu kanvas Excalidraw, satu frame untuk setiap gambar, dengan simbol aktor, boundary, control, dan entity. SD-08 dibagi menjadi tiga bagian (Gambar 4.25 sampai 4.27) karena alurnya panjang.

[Gambar 4.18 Sequence Diagram Login & Logout: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Login & Logout
  actor U as Pengguna<br/>(Admin / Petugas)
  participant L as «boundary»<br/>login.blade.php
  participant C as «control»<br/>LoginController
  participant P as «entity»<br/>pengguna
  participant D as «boundary»<br/>dasbor.blade.php /<br/>beranda.blade.php
  participant T as «control»<br/>throttle:5,1<br/>(routes/web.php)
  participant MP as «control»<br/>CekPeran<br/>(peran:admin / peran:petugas)

  U->>+L: Buka halaman login
  L->>+C: showLogin()
  C-->>-L: view('auth.login')
  L-->>U: Tampilkan formulir login
  U->>L: Isi username dan kata sandi, klik Masuk
  L->>T: POST /login
  alt Lebih dari 5 permintaan per menit dari IP yang sama
    T-->>L: HTTP 429 (Too Many Requests)
    L-->>U: Tampilkan penolakan, minta menunggu
  else Dalam batas
    T->>+C: login(Request)
    C->>C: RateLimiter::tooManyAttempts(username|IP, 5)
    alt Lebih dari 5 percobaan gagal per 60 detik
      C-->>L: back()->withErrors(Terlalu banyak percobaan login)
      L-->>U: Tampilkan pesan tunggu dalam {detik} detik
    else Dalam batas percobaan
      C->>C: validate(id, password)
      alt Isian kosong
        C-->>L: back()->withErrors(pesan wajib diisi)
        L-->>U: Tampilkan pesan wajib diisi
      else Isian lengkap
        C->>+P: where(id, aktif = true)->first()
        P-->>-C: Pengguna / null
        opt Pengguna ditemukan
          C->>+P: cocokKataSandi(kataSandi)
          P-->>-C: true / false
        end
        alt Kredensial tidak valid
          C->>C: RateLimiter::hit(username|IP, 60)
          C-->>L: back()->withErrors(pesan galat seragam)
          L-->>U: Tampilkan pesan galat seragam
        else Kredensial valid
          C->>C: RateLimiter::clear(), Auth::login(Pengguna), session()->regenerate()
          alt Peran admin
            C->>D: redirect()->intended(admin.dasbor)
          else Peran petugas
            C->>D: redirect()->intended(petugas.beranda)
          end
          D-->>U: Tampilkan Dasbor (admin) / Beranda (petugas)
        end
      end
    end
  end
  deactivate C
  deactivate L
  U->>MP: Buka halaman admin / petugas
  alt Belum login
    MP-->>L: redirect()->route('login')
  else Peran tidak sesuai dengan rute
    MP-->>U: abort(403, Anda tidak memiliki hak akses ke halaman ini.)
  else Peran sesuai
    MP->>D: next(request)
    D-->>U: Tampilkan halaman
  end
  U->>+D: Klik Keluar
  D->>+C: logout(Request)
  C->>C: Auth::logout(), session()->invalidate(), regenerateToken()
  C-->>-L: redirect()->route('login')
  deactivate D
  L-->>U: Tampilkan halaman login
```

SD-01 menggambarkan pengguna (Admin atau Petugas) membuka halaman login.blade.php yang meminta formulir ke LoginController::showLogin. Setelah mengisi username dan kata sandi lalu menekan Masuk, permintaan POST /login lebih dahulu melewati pembatas throttle:5,1 yang menolak dengan HTTP 429 bila lebih dari 5 permintaan per menit dari IP yang sama. Bila lolos, halaman mengirim login(Request) ke LoginController, yang memeriksa RateLimiter (5 percobaan gagal per 60 detik untuk kombinasi username dan IP) lalu memvalidasi isian wajib. Bila ada isian kosong, controller kembali dengan pesan wajib diisi. Bila lengkap, controller mencari pengguna aktif pada tabel pengguna, lalu mencocokkan kata sandi dengan cocokKataSandi. Kredensial yang salah atau akun nonaktif menghasilkan pesan galat seragam di halaman login. Bila valid, sesi dibuat dan diregenerasi, lalu admin diarahkan ke Dasbor dan petugas ke Beranda. Setiap permintaan ke halaman admin atau petugas diperiksa middleware CekPeran: pengguna yang belum login diarahkan ke halaman login dan peran yang tidak sesuai ditolak dengan HTTP 403. Saat menekan Keluar, LoginController::logout menghapus sesi, meregenerasi token, dan mengarahkan pengguna kembali ke halaman login. Alur ini sama dengan AD-01 dan langkah 1 sampai 8 pada UC-01.

Partisipan SD-01 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Pengguna (Admin / Petugas) | Aktor | Kolom `peran` pada tabel pengguna, nilai admin dan petugas (`app/Models/Pengguna.php:28`) |
| login.blade.php | Boundary (tampilan) | `resources/views/auth/login.blade.php:65` (form POST ke `route('login.post')`) |
| dasbor.blade.php / beranda.blade.php | Boundary (tampilan) | `resources/views/admin/dasbor.blade.php` (memakai layout `resources/views/components/layouts/admin.blade.php:77`) dan `resources/views/petugas/beranda.blade.php:93` serta `:126` |
| LoginController | Control (proses) | `app/Http/Controllers/Auth/LoginController.php:12`: `showLogin()` baris 14, `login()` baris 25, `logout()` baris 74. Rute `routes/web.php:16-20` |
| throttle:5,1 | Control (middleware pembatas login) | `routes/web.php:17-19` (middleware `throttle:5,1` pada rute `login.post`) |
| CekPeran | Control (middleware peran) | `app/Http/Middleware/CekPeran.php:10`: `handle()` baris 12, penolakan 403 baris 19. Alias `peran` pada `bootstrap/app.php:19`. Dipasang pada `routes/web.php:23` dan `:33` |
| pengguna | Entity (tabel) | Model `app/Models/Pengguna.php:15`, `cocokKataSandi()` baris 66. Migrasi `database/migrations/2026_11_11_000006_create_pengguna_table.php:14` |

Pesan pada diagram diambil dari `LoginController.php`: `validate(id, password)` baris 27, `where(id, aktif = true)->first()` baris 48, `cocokKataSandi()` baris 53, `RateLimiter::tooManyAttempts()` baris 39, `RateLimiter::clear()` baris 54, `RateLimiter::hit()` baris 67, `Auth::login()` dan `session()->regenerate()` baris 56-57, `redirect()->intended()` baris 60 dan 63, `back()->withErrors()` baris 69, serta `Auth::logout()`, `session()->invalidate()`, dan `regenerateToken()` baris 76-78.

[Gambar 4.19 Sequence Diagram Mengelola Pengguna: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Mengelola Pengguna
  actor A as Admin
  participant V as «boundary»<br/>pengguna/index.blade.php
  participant C as «control»<br/>PenggunaController
  participant RQ as «control»<br/>StorePenggunaRequest /<br/>UpdatePenggunaRequest
  participant E as «entity»<br/>pengguna

  A->>+V: Buka menu Pengguna (cari)
  V->>+C: index(Request)
  C->>+E: where(nama / id like cari)->orderBy(nama)->paginate()
  E-->>-C: daftarPengguna
  C-->>-V: view('admin.pengguna.index')
  V-->>-A: Tampilkan daftar pengguna
  alt Tambah
    A->>+V: Isi data pengguna, klik Simpan
    V->>+C: store(StorePenggunaRequest)
    C->>+RQ: validasi (id unik, peran valid, kata sandi min 8)
    alt Data tidak valid
      RQ-->>V: back()->withErrors(pesan galat)
      V-->>A: Tampilkan pesan galat pada formulir
    else Data valid
      RQ-->>-C: data valid
      C->>+E: hashKataSandi(kata_sandi)
      E-->>-C: kata_sandi_hash
      C->>+E: create(data + aktif = true)
      deactivate E
      C-->>-V: back()->with(status)
      V-->>-A: Tampilkan pesan pengguna berhasil ditambahkan
    end
  else Ubah
    A->>+V: Ubah data, status aktif, atau kata sandi baru
    V->>+C: update(UpdatePenggunaRequest, Pengguna)
    C->>+RQ: validasi (id unik, peran valid)
    alt Data tidak valid
      RQ-->>V: back()->withErrors(pesan galat)
      V-->>A: Tampilkan pesan galat pada formulir
    else Data valid
      RQ-->>-C: data valid
      opt Kata sandi baru diisi
        C->>+E: hashKataSandi(kata_sandi)
        E-->>-C: kata_sandi_hash
      end
      C->>+E: update(data)
      deactivate E
      C-->>-V: back()->with(status)
      V-->>-A: Tampilkan pesan pengguna berhasil diperbarui
    end
  end
```

SD-02 menggambarkan admin membuka menu Pengguna sehingga PenggunaController::index mengambil daftar dari tabel pengguna (pencarian, urut nama, pagination). Pada alur Tambah, StorePenggunaRequest memvalidasi data, kata sandi di-hash dengan hashKataSandi, lalu pengguna dibuat dengan status aktif. Pada alur Ubah, UpdatePenggunaRequest memvalidasi dan kata sandi di-hash hanya bila diisi, lalu data diperbarui. Bila validasi gagal, FormRequest menghentikan proses sehingga controller tidak dijalankan dan pesan galat (back()->withErrors) langsung ditampilkan pada formulir. Bila valid, controller kembali ke halaman dengan pesan sukses.

Partisipan SD-02 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Admin | Aktor | Peran admin pada rute `peran:admin` (`routes/web.php:33`) |
| pengguna/index.blade.php | Boundary (tampilan) | `resources/views/admin/pengguna/index.blade.php` dan form modal `resources/views/admin/pengguna/partials/form-pengguna.blade.php:17` |
| PenggunaController | Control (proses) | `app/Http/Controllers/Admin/PenggunaController.php:14`: `index()` baris 16, `store()` baris 37, `update()` baris 51. Rute `routes/web.php:35-37` |
| StorePenggunaRequest / UpdatePenggunaRequest | Control (validasi) | `app/Http/Requests/StorePenggunaRequest.php:9`, `app/Http/Requests/UpdatePenggunaRequest.php:8` |
| pengguna | Entity (tabel) | Model `app/Models/Pengguna.php:15`, `hashKataSandi()` baris 58 |

[Gambar 4.20 Sequence Diagram Mengelola Kategori Alat: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Mengelola Kategori Alat
  actor A as Admin
  participant VA as «boundary»<br/>alat/index.blade.php
  participant CA as «control»<br/>AlatController
  participant V as «boundary»<br/>modal-kelola-kategori.blade.php
  participant C as «control»<br/>KategoriAlatController
  participant RQ as «control»<br/>Store/Update/Destroy<br/>KategoriAlatRequest
  participant K as «entity»<br/>kategori_alat
  participant AL as «entity»<br/>alat
  participant TF as «entity»<br/>template_form

  A->>+VA: Buka menu Alat
  VA->>+CA: index(Request)
  CA->>+K: withCount(alat, templateForm)->orderBy(id)->get()
  K-->>-CA: daftarKategori
  CA-->>-VA: view('admin.alat.index', daftarKategori)
  VA-->>-A: Tampilkan halaman Alat
  A->>+V: Klik Kelola Kategori
  V-->>A: Tampilkan daftar kategori (nama, jumlah alat dan form)
  alt Tambah / Ubah
    A->>V: Isi nama kategori, klik Simpan
    V->>+C: store() / update(KategoriAlat)
    C->>+RQ: validasi nama (wajib, maks 100, unik)
    alt Nama tidak valid
      RQ-->>V: 422 JSON errors / back()->withErrors(pesan galat)
      V-->>A: Tampilkan pesan galat pada modal
    else Nama valid
      RQ-->>-C: data valid
      C->>+K: create(data) / update(data)
      deactivate K
      C-->>-V: JSON id dan nama / back()->with(status)
      V-->>-A: Tampilkan daftar kategori terbaru
    end
  else Hapus
    A->>+V: Pilih kategori (+ kategori tujuan), klik Hapus
    V->>+C: destroy(DestroyKategoriAlatRequest, KategoriAlat)
    C->>+RQ: validasi pindah_ke
    RQ->>+K: masihDipakai()
    K-->>-RQ: true / false
    alt pindah_ke tidak valid
      RQ-->>V: 422 JSON errors / back()->withErrors(pesan galat)
      V-->>A: Tampilkan pesan galat pada modal
    else pindah_ke valid
      RQ-->>-C: pindah_ke valid
      C->>C: DB::transaction()
      opt pindah_ke terisi
        C->>+AL: update(id_kategori_alat = pindah_ke)
        deactivate AL
        C->>+TF: update(id_kategori_alat = pindah_ke)
        deactivate TF
      end
      C->>+K: delete()
      deactivate K
      C-->>-V: JSON id dan pindah_ke / back()->with(status)
      V-->>-A: Tampilkan daftar kategori tanpa kategori terhapus
    end
  end
```

SD-03 menggambarkan pengelolaan kategori dari modal Kelola Kategori. Admin membuka menu Alat sehingga AlatController::index mengambil daftar kategori beserta jumlah alat dan template form dari tabel kategori_alat, lalu halaman alat/index.blade.php memuat modal Kelola Kategori. Saat admin menekan Kelola Kategori, modal menampilkan daftar kategori tersebut. Alur Tambah atau Ubah divalidasi oleh Store/UpdateKategoriAlatRequest lalu disimpan ke tabel kategori_alat. Pada alur Hapus, DestroyKategoriAlatRequest memeriksa masihDipakai() untuk mewajibkan kategori tujuan. Bila validasi gagal, FormRequest langsung menghentikan proses sehingga controller tidak dijalankan dan pesan galat (422 JSON atau back()->withErrors) langsung dikirim ke modal, lalu ditampilkan kepada admin. Bila valid, controller, dalam satu transaksi, memindahkan alat dan template form ke kategori tujuan (bila ada) dan menghapus kategori.

Partisipan SD-03 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Admin | Aktor | Peran admin pada rute `peran:admin` (`routes/web.php:33`) |
| alat/index.blade.php | Boundary (tampilan) | `resources/views/admin/alat/index.blade.php:7` (tombol Kelola Kategori) dan `:90` (memuat modal) |
| AlatController | Control (proses) | `app/Http/Controllers/Admin/AlatController.php:17`: `index()` baris 24, `daftarKategori()` baris 121. Rute `routes/web.php:38` |
| modal-kelola-kategori.blade.php | Boundary (tampilan) | `resources/views/admin/alat/partials/modal-kelola-kategori.blade.php:2`, daftar kategori `resources/views/admin/alat/partials/daftar-kategori.blade.php:31` |
| KategoriAlatController | Control (proses) | `app/Http/Controllers/Admin/KategoriAlatController.php:18`: `store()` baris 20, `update()` baris 31, `destroy()` baris 42. Rute `routes/web.php:57-59` |
| Store/Update/DestroyKategoriAlatRequest | Control (validasi) | `app/Http/Requests/StoreKategoriAlatRequest.php:7`, `app/Http/Requests/UpdateKategoriAlatRequest.php:8`, `app/Http/Requests/DestroyKategoriAlatRequest.php:9` |
| kategori_alat | Entity (tabel) | Model `app/Models/KategoriAlat.php:12`, `masihDipakai()` baris 38, relasi `alat()` baris 22 dan `templateForm()` baris 30 |
| alat | Entity (tabel) | Model `app/Models/Alat.php:15` |
| template_form | Entity (tabel) | Model `app/Models/TemplateForm.php:14` |

[Gambar 4.21 Sequence Diagram Mengelola Alat & Mengunduh QR: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Mengelola Alat & Mengunduh QR
  actor A as Admin
  participant V as «boundary»<br/>alat/index.blade.php /<br/>alat/show.blade.php
  participant C as «control»<br/>AlatController
  participant RQ as «control»<br/>StoreAlatRequest /<br/>UpdateAlatRequest
  participant AL as «entity»<br/>alat
  participant FA as «entity»<br/>form_alat
  participant RP as «entity»<br/>riwayat_pengecekan
  participant Q as «boundary»<br/>qr-code.blade.php

  A->>+V: Buka menu Alat (cari, kategori, status)
  V->>+C: index(Request)
  C->>+AL: with(kategoriAlat)->filter()->orderBy(id)->paginate()
  AL-->>-C: daftarAlat
  C-->>-V: view('admin.alat.index')
  V-->>-A: Tampilkan daftar alat
  alt Tambah
    A->>+V: Isi data alat, klik Simpan
    V->>+C: store(StoreAlatRequest)
    C->>+RQ: validasi (id unik, kategori ada)
    alt Data tidak valid
      RQ-->>V: back()->withErrors(pesan galat)
      V-->>A: Tampilkan pesan galat pada formulir
    else Data valid
      RQ-->>-C: data valid
      C->>+AL: create(data + status = bagus)
      deactivate AL
      C-->>-V: redirect()->route(admin.alat.show)
      V-->>-A: Tampilkan detail alat dan pesan sukses
    end
  else Ubah
    A->>+V: Ubah data alat, klik Simpan
    V->>+C: update(UpdateAlatRequest, Alat)
    C->>+RQ: validasi
    alt Data tidak valid
      RQ-->>V: back()->withErrors(pesan galat)
      V-->>A: Tampilkan pesan galat pada formulir
    else Data valid
      RQ-->>-C: data valid
      C->>+AL: update(data)
      deactivate AL
      C-->>-V: back()->with(status)
      V-->>-A: Tampilkan pesan alat berhasil diperbarui
    end
  else Hapus
    A->>+V: Pilih Hapus pada alat
    V->>+C: destroy(Alat)
    C->>C: DB::transaction()
    loop Setiap form terpasang
      C->>+FA: lepasSebelumIndukDihapus()
      FA->>+RP: punyaRiwayatTercatat()
      RP-->>-FA: true / false
      FA->>+RP: delete(status = tertunda)
      deactivate RP
      opt Belum punya riwayat tercatat
        FA->>FA: delete()
      end
      deactivate FA
    end
    C->>+AL: delete()
    deactivate AL
    C-->>-V: redirect()->route(admin.alat.index)
    V-->>-A: Tampilkan daftar alat dan pesan sukses
  else Unduh QR
    A->>+V: Buka detail alat
    V->>+C: show(Alat)
    C->>+AL: load(kategoriAlat), formAlat()
    AL-->>-C: alat + form terpasang
    C-->>-V: view('admin.alat.show')
    V->>+Q: x-qr-code(value = id alat)
    Q-->>-V: SVG QR
    V-->>A: Tampilkan detail alat dan QR
    A->>V: Klik Unduh QR
    V-->>-A: File JPG (SVG digambar ke canvas oleh app.js)
  end
```

SD-04 menggambarkan pengelolaan alat oleh AlatController. Daftar alat diambil dengan pencarian, filter kategori dan status, serta pagination. Tambah dan Ubah divalidasi oleh StoreAlatRequest dan UpdateAlatRequest (alat baru berstatus bagus). Bila tidak valid, pesan galat langsung ditampilkan pada formulir tanpa melewati controller. Hapus berjalan dalam satu transaksi: setiap form terpasang diproses melalui FormAlat::lepasSebelumIndukDihapus, yang selalu menghapus riwayat pengecekan berstatus tertunda pada form tersebut. Bila form sudah memiliki riwayat tercatat (status selain tertunda), baris form_alat dipertahankan sebagai arsip riwayat dan kolom id_alat-nya menjadi kosong saat alat dihapus. Bila belum, baris form_alat ikut dihapus. Setelah itu alat dihapus. Unduh QR membuka detail alat yang memuat komponen qr-code berisi ID alat, kemudian gambar QR disimpan sebagai file JPG oleh app.js.

Partisipan SD-04 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Admin | Aktor | Peran admin pada rute `peran:admin` (`routes/web.php:33`) |
| alat/index.blade.php / alat/show.blade.php | Boundary (tampilan) | `resources/views/admin/alat/index.blade.php`, `resources/views/admin/alat/show.blade.php:61` dan tombol unduh `resources/views/admin/alat/show.blade.php:63` |
| AlatController | Control (proses) | `app/Http/Controllers/Admin/AlatController.php:17`: `index()` baris 24, `show()` baris 64, `store()` baris 79, `update()` baris 89, `destroy()` baris 106. Rute `routes/web.php:38-42` |
| StoreAlatRequest / UpdateAlatRequest | Control (validasi) | `app/Http/Requests/StoreAlatRequest.php:7`, `app/Http/Requests/UpdateAlatRequest.php:7` |
| alat | Entity (tabel) | Model `app/Models/Alat.php:15` |
| form_alat | Entity (tabel) | Model `app/Models/FormAlat.php:17`, `lepasSebelumIndukDihapus()` baris 111, `punyaRiwayatTercatat()` baris 51 |
| riwayat_pengecekan | Entity (tabel) | Model `app/Models/RiwayatPengecekan.php:14`, scope `tercatat()` baris 86, relasi dari `FormAlat::riwayatPengecekan()` baris 43 |
| qr-code.blade.php | Boundary (komponen) | `resources/views/components/qr-code.blade.php` (BaconQrCode). Unduh JPG oleh `resources/js/app.js:22` |

[Gambar 4.22 Sequence Diagram Mengelola Template Form & Poin Uji: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Mengelola Template Form & Poin Uji
  actor A as Admin
  participant V as «boundary»<br/>form/index.blade.php /<br/>form/tugas.blade.php
  participant C as «control»<br/>TemplateFormController
  participant CT as «control»<br/>TugasController
  participant RQ as «control»<br/>Store/UpdateTemplateFormRequest,<br/>Store/UpdateTugasRequest
  participant TF as «entity»<br/>template_form
  participant TG as «entity»<br/>tugas
  participant FA as «entity»<br/>form_alat
  participant ST as «entity»<br/>storage/app/public<br/>(template-form)

  A->>+V: Buka menu Form (kategori)
  V->>+C: index(Request)
  C->>+TF: with(kategoriAlat)->withCount(tugas, formAlat)->paginate()
  TF-->>-C: daftarForm
  C-->>-V: view('admin.form.index')
  V-->>-A: Tampilkan daftar template form
  alt Tambah template
    A->>+V: Isi nama, kategori, gambar, klik Simpan
    V->>+C: store(StoreTemplateFormRequest)
    C->>+RQ: validasi
    alt Data tidak valid
      RQ-->>V: back()->withErrors(pesan galat)
      V-->>A: Tampilkan pesan galat pada formulir
    else Data valid
      RQ-->>-C: data valid
      C->>+ST: file(gambar)->store(template-form, public)
      ST-->>-C: path_gambar
      C->>+TF: create(nama, id_kategori_alat, path_gambar)
      deactivate TF
      C-->>-V: redirect()->route(admin.form.tugas.index)
      V-->>-A: Tampilkan halaman Tugas template
    end
    A->>+V: Isi nama poin uji, klik Simpan
    V->>+CT: store(StoreTugasRequest, TemplateForm)
    CT->>+RQ: validasi nama
    alt Data tidak valid
      RQ-->>V: back()->withErrors(pesan galat)
      V-->>A: Tampilkan pesan galat pada formulir
    else Data valid
      RQ-->>-CT: data valid
      CT->>+TG: tugas()->create(data)
      deactivate TG
      CT-->>-V: redirect()->route(admin.form.tugas.index)
      V-->>-A: Tampilkan daftar poin uji dan pesan sukses
    end
  else Hapus template
    A->>+V: Pilih Hapus pada template
    V->>+C: destroy(TemplateForm)
    C->>C: DB::transaction()
    loop Setiap alat terpasang
      C->>+FA: lepasSebelumIndukDihapus()
      deactivate FA
    end
    C->>+TG: tugas()->delete()
    deactivate TG
    C->>+TF: delete()
    deactivate TF
    C->>+ST: hapusGambarTakTerpakai(path_gambar)
    deactivate ST
    C-->>-V: redirect()->route(admin.form.index)
    V-->>-A: Tampilkan daftar form dan pesan sukses
  end
```

SD-05 menggambarkan pengelolaan template form oleh TemplateFormController dan poin uji oleh TugasController. Saat Tambah, gambar panduan disimpan ke storage publik, template disimpan, lalu admin diarahkan ke halaman Tugas untuk menambah poin uji. Saat Hapus, template dilepas dari semua alat, poin uji dan template dihapus dalam satu transaksi, kemudian gambar yang tidak dipakai template lain dihapus. Pada Tambah template dan Tambah poin uji, validasi yang gagal langsung menampilkan pesan galat pada formulir tanpa melewati controller. Ubah template serta ubah dan hapus poin uji mengikuti pola yang sama.

Partisipan SD-05 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Admin | Aktor | Peran admin pada rute `peran:admin` (`routes/web.php:33`) |
| form/index.blade.php / form/tugas.blade.php | Boundary (tampilan) | `resources/views/admin/form/index.blade.php`, `resources/views/admin/form/tugas.blade.php`, form modal `resources/views/admin/form/partials/form-template.blade.php:17` |
| TemplateFormController | Control (proses) | `app/Http/Controllers/Admin/TemplateFormController.php:20`: `index()` baris 30, `store()` baris 50, `update()` baris 63, `destroy()` baris 87, `hapusGambarTakTerpakai()` baris 103. Rute `routes/web.php:47-50` |
| TugasController | Control (proses) | `app/Http/Controllers/Admin/TugasController.php:16`: `store()` baris 26. Rute `routes/web.php:52-55` |
| Store/UpdateTemplateFormRequest, Store/UpdateTugasRequest | Control (validasi) | `app/Http/Requests/StoreTemplateFormRequest.php:7`, `app/Http/Requests/UpdateTemplateFormRequest.php:5`, `app/Http/Requests/StoreTugasRequest.php:7`, `app/Http/Requests/UpdateTugasRequest.php:5` |
| template_form | Entity (tabel) | Model `app/Models/TemplateForm.php:14` |
| tugas | Entity (tabel) | Model `app/Models/Tugas.php:12` |
| form_alat | Entity (tabel) | Model `app/Models/FormAlat.php:17`, `lepasSebelumIndukDihapus()` baris 111 |
| storage/app/public (template-form) | Entity (penyimpanan berkas) | Disk `public`, folder gambar panduan pada `app/Http/Controllers/Admin/TemplateFormController.php:25`. Penghapusan pada `app/Http/Controllers/Admin/TemplateFormController.php:109` |

[Gambar 4.23 Sequence Diagram Memasang Form ke Alat: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Memasang Form ke Alat
  actor A as Admin
  participant V as «boundary»<br/>alat/form.blade.php /<br/>alat/task.blade.php
  participant C as «control»<br/>FormAlatController
  participant RQ as «control»<br/>StoreFormAlatRequest
  participant TF as «entity»<br/>template_form
  participant FA as «entity»<br/>form_alat
  participant RP as «entity»<br/>riwayat_pengecekan

  A->>+V: Buka detail alat, pilih Kelola Form
  V->>+C: index(Alat)
  C->>+FA: alat->formAlat()->withCount(riwayat tercatat)
  FA-->>-C: daftarFormAlat
  C->>+TF: where(id_kategori_alat sama)->whereNotIn(terpasang)
  TF-->>-C: daftarFormTersedia
  C-->>-V: view('admin.alat.form')
  V-->>-A: Tampilkan form terpasang dan template tersedia
  alt Pasang
    A->>+V: Centang template, klik Simpan
    V->>+C: store(StoreFormAlatRequest, Alat)
    C->>+RQ: validasi (sekategori, belum terpasang)
    alt Data tidak valid
      RQ-->>V: back()->withErrors(pesan galat)
      V-->>A: Tampilkan pesan galat pada formulir
    else Data valid
      RQ-->>-C: data valid
      C->>+FA: alat->formAlat()->createMany(id_template_form)
      deactivate FA
      C-->>-V: redirect()->route(admin.alat.form.index)
      V-->>-A: Tampilkan form terpasang dan pesan sukses
    end
  else Lihat tugas
    A->>+V: Klik Lihat pada form terpasang
    V->>+C: show(Alat, FormAlat)
    C->>C: masihTerpasang() dan id_alat sesuai alat (abort 404 bila tidak)
    C->>+TF: templateForm->tugas()->orderBy(id)->get()
    TF-->>-C: daftarTugas
    C-->>-V: view('admin.alat.task')
    V-->>-A: Tampilkan poin uji (hanya baca)
  else Lepas
    A->>+V: Klik Lepas pada form
    V->>+C: destroy(Alat, FormAlat)
    C->>+FA: lepasDariAlat()
    FA->>FA: DB::transaction()
    FA->>+RP: tercatat()->exists()
    RP-->>-FA: true / false
    alt Sudah punya riwayat tercatat
      FA->>+RP: where(status = tertunda)->delete()
      deactivate RP
      FA->>FA: update(id_alat = null)
    else Belum punya riwayat tercatat
      FA->>+RP: where(status = tertunda)->delete()
      deactivate RP
      FA->>FA: delete()
    end
    FA-->>-C: selesai
    C-->>-V: redirect()->route(admin.alat.form.index)
    V-->>-A: Tampilkan form terpasang dan pesan sukses
  end
```

SD-06 menggambarkan FormAlatController menampilkan form terpasang beserta template sekategori yang belum terpasang. Pada alur Pasang, StoreFormAlatRequest memastikan template sekategori dan belum terpasang, lalu baris form_alat dibuat. Bila tidak valid, pesan galat langsung ditampilkan tanpa melewati controller. Pada alur Lihat tugas, controller memeriksa bahwa form masih terpasang pada alat tersebut (bila tidak, ditolak dengan galat 404), lalu mengambil poin uji dari template_form dan menampilkannya secara hanya baca. Pada alur Lepas, controller memanggil lepasDariAlat() yang dalam satu transaksi memeriksa riwayat tercatat. Bila sudah ada riwayat terisi, riwayat tertunda dihapus dan id_alat dikosongkan sehingga riwayat terisi tetap tersimpan. Bila belum ada, riwayat tertunda dan baris form_alat dihapus.

Partisipan SD-06 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Admin | Aktor | Peran admin pada rute `peran:admin` (`routes/web.php:33`) |
| alat/form.blade.php / alat/task.blade.php | Boundary (tampilan) | `resources/views/admin/alat/form.blade.php`, form pasang `resources/views/admin/alat/form.blade.php:64`, tombol Lihat `resources/views/admin/alat/form.blade.php:37` dan form lepas `resources/views/admin/alat/form.blade.php:98`. Daftar poin uji hanya baca `resources/views/admin/alat/task.blade.php:24` |
| FormAlatController | Control (proses) | `app/Http/Controllers/Admin/FormAlatController.php:16`: `index()` baris 21, `store()` baris 44, `show()` baris 56, `destroy()` baris 72. Rute `routes/web.php:43-46` |
| StoreFormAlatRequest | Control (validasi) | `app/Http/Requests/StoreFormAlatRequest.php:9` |
| template_form | Entity (tabel) | Model `app/Models/TemplateForm.php:14` |
| form_alat | Entity (tabel) | Model `app/Models/FormAlat.php:17`, `masihTerpasang()` baris 60, `lepasDariAlat()` baris 81 |
| riwayat_pengecekan | Entity (tabel) | Model `app/Models/RiwayatPengecekan.php:14`, `punyaRiwayatTercatat()` pada `app/Models/FormAlat.php:51` |

[Gambar 4.24 Sequence Diagram Membuat Daftar Pemeriksaan Harian: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Membuat Daftar Pemeriksaan Harian
  actor SCH as Penjadwal Sistem
  participant CMD as «control»<br/>GenerateRiwayatPengecekanHarian
  participant LG as «entity»<br/>storage/logs/<br/>riwayat-pengecekan.log
  participant FA as «entity»<br/>form_alat
  participant RP as «entity»<br/>riwayat_pengecekan

  SCH->>+CMD: handle() (riwayat-pengecekan:generate, 00.00 WITA)
  CMD->>+LG: info(Generate riwayat_pengecekan dimulai)
  deactivate LG
  alt Proses berhasil
    CMD->>+RP: tandaiTertundaKedaluwarsa(): where(status = tertunda, dibuat_pada < awal hari WITA atau null)->update(status = terlewati)
    RP-->>-CMD: jumlahTerlewati
    loop Setiap batch maksimal 500 form_alat
      CMD->>+FA: terpasang()->select(id)->chunkById(500)
      FA-->>-CMD: daftarFormAlat
      CMD->>+RP: insert(id_form_alat, status = tertunda, id_pengguna = null, dicek_pada = null, dibuat_pada = now())
      deactivate RP
    end
    CMD->>+LG: info(selesai, jumlah, jumlah_terlewati, durasi_ms)
    deactivate LG
    CMD-->>SCH: SUCCESS
  else Terjadi Throwable
    CMD->>+LG: error(Generate riwayat_pengecekan gagal, pesan)
    deactivate LG
    CMD-->>SCH: FAILURE
  end
  deactivate CMD
```

SD-07 menggambarkan Penjadwal Sistem menjalankan perintah riwayat-pengecekan:generate pukul 00.00 WITA. Command GenerateRiwayatPengecekanHarian mencatat log awal, menandai riwayat berstatus tertunda dari hari sebelumnya sebagai terlewati (tandaiTertundaKedaluwarsa), mengambil form_alat terpasang per 500 baris, menyisipkan riwayat berstatus tertunda untuk setiap form beserta dibuat_pada, lalu mencatat jumlah, jumlah terlewati, dan durasi ke log dan mengembalikan SUCCESS. Bila terjadi galat, galat dicatat ke log dan command mengembalikan FAILURE.

Partisipan SD-07 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Penjadwal Sistem | Aktor (waktu) | `routes/console.php:12-14`, `dailyAt('00:00')` zona Asia/Makassar `routes/console.php:19` |
| GenerateRiwayatPengecekanHarian | Control (proses) | `app/Console/Commands/GenerateRiwayatPengecekanHarian.php:18`: `handle()` baris 33, `tandaiTertundaKedaluwarsa()` baris 84, `awalHariBerjalan()` baris 98, `UKURAN_CHUNK = 500` baris 23, `ZONA_WAKTU` baris 28 |
| storage/logs/riwayat-pengecekan.log | Entity (berkas log) | Channel `riwayat_pengecekan` `config/logging.php:76`, dipakai `app/Console/Commands/GenerateRiwayatPengecekanHarian.php:35` |
| form_alat | Entity (tabel) | Model `app/Models/FormAlat.php:17`, scope `terpasang()` baris 71 |
| riwayat_pengecekan | Entity (tabel) | Model `app/Models/RiwayatPengecekan.php:14`. Migrasi `database/migrations/2026_11_11_000007_create_riwayat_pengecekan_table.php:15` dan kolom `dibuat_pada` pada `database/migrations/2026_12_17_114318_add_dibuat_pada_to_riwayat_pengecekan_table.php:17` |

[Gambar 4.25 Sequence Diagram Melakukan Pemeriksaan Alat (bagian 1: Scan QR dan Cek Alat): sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Melakukan Pemeriksaan Alat (bagian 1: Scan QR dan Cek Alat)
  actor P as Petugas
  participant S as «boundary»<br/>scan.blade.php /<br/>pilih-bagian.blade.php
  participant C as «control»<br/>PetugasController
  participant AL as «entity»<br/>alat
  participant RP as «entity»<br/>riwayat_pengecekan

  P->>+S: Buka menu Scan
  S->>+C: scan()
  C-->>-S: view('petugas.scan')
  P->>S: Arahkan kamera ke QR
  S->>S: Ambil ID alat (ID polos / segmen terakhir URL)
  S->>+C: prosesScan(kode_alat)
  C->>C: Validasi format kode
  C->>+AL: find(kode)
  AL-->>-C: alat / null
  alt Format tidak valid atau alat tidak terdaftar
    C-->>S: redirect()->route(petugas.scan) + pesan galat
    S-->>P: Tampilkan pesan galat
  else Alat terdaftar
    C->>C: kodeTerenkripsi() = Crypt::encryptString(id alat)
    C-->>-S: redirect()->route(petugas.cek, token)
    S->>+C: cekAlat(token)
    C->>C: Crypt::decryptString(token)
    C->>+AL: with(kategoriAlat)->where(id)->first()
    AL-->>-C: alat / null
    alt Token tidak valid atau alat tidak ada
      C-->>S: redirect()->route(petugas.scan) + pesan galat
      S-->>P: Tampilkan pesan galat
    else Alat ditemukan
      C->>+RP: whereHas(formAlat.id_alat)->whereDate(dibuat_pada, hari ini)->get()->unique(id_form_alat)
      RP-->>-C: daftarRiwayat
      alt daftarRiwayat kosong (belum ada jadwal hari ini)
        C-->>S: redirect()->route(petugas.scan) + pesan belum memiliki jadwal/form pengecekan hari ini
        S-->>P: Tampilkan pesan galat
      else Lebih dari 1 form terjadwal hari ini
        C-->>S: view('petugas.pilih-bagian', alat, daftarRiwayat)
        S-->>P: Tampilkan Pilih Bagian (kartu setiap form dan statusnya)
        P->>S: Pilih form yang masih tertunda (lanjut ke bagian 2)
      else Satu form dengan status bukan tertunda
        C-->>S: redirect()->route(petugas.scan) + pesan sudah dikerjakan / sudah terlewati
        S-->>P: Tampilkan pesan
      else Satu form dengan status tertunda
        C-->>-S: redirect()->route(petugas.form, token form)
      end
    end
  end
```

SD-08 bagian 1 menggambarkan pemindaian QR dan pemeriksaan alat. Setelah halaman Scan membaca QR, PetugasController::prosesScan memvalidasi format kode dan memastikan alat terdaftar, lalu mengenkripsi ID alat menjadi token pada URL sehingga ID asli tidak tampil. cekAlat mendekripsi token, mencari alat, lalu mengambil riwayat_pengecekan form alat tersebut yang dibuat hari ini. Token tidak valid, alat tidak ditemukan, atau alat yang belum memiliki jadwal hari ini mengembalikan petugas ke Scan dengan pesan. Bila alat memiliki lebih dari satu form terjadwal hari ini, controller menampilkan halaman Pilih Bagian. Bila hanya satu form, form yang sudah dikerjakan atau terlewati ditolak dengan pesan, sedangkan form yang masih tertunda langsung dibuka dengan ID form berupa token terenkripsi (bagian 2).

[Gambar 4.26 Sequence Diagram Melakukan Pemeriksaan Alat (bagian 2: Menampilkan Form): sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Melakukan Pemeriksaan Alat (bagian 2: Menampilkan Form)
  actor P as Petugas
  participant S as «boundary»<br/>pilih-bagian.blade.php /<br/>form-pengecekan.blade.php
  participant C as «control»<br/>PetugasController
  participant FA as «entity»<br/>form_alat
  participant RP as «entity»<br/>riwayat_pengecekan

  P->>+S: Buka form (otomatis untuk satu form, atau Isi Checklist pada Pilih Bagian)
  S->>+C: tampilForm(token form)
  C->>C: Crypt::decryptString(token form)
  C->>+FA: find(id), masihTerpasang(), load(alat.kategoriAlat, templateForm.tugas)
  FA-->>-C: formAlat / null
  alt Token tidak valid, form tidak ada, atau form sudah tidak aktif
    C-->>S: redirect()->route(petugas.scan) + pesan galat
    S-->>P: Tampilkan pesan galat
  else Form aktif
    C->>C: hitungPunyaBanyakForm(id alat)
    C->>+RP: where(id_form_alat)->whereDate(dibuat_pada, hari ini)->latest(id)->first()
    RP-->>-C: riwayat / null
    alt Belum ada jadwal hari ini
      C-->>S: redirect()->route(petugas.scan) + pesan belum memiliki jadwal pengecekan hari ini
      S-->>P: Tampilkan pesan galat
    else Status bukan tertunda
      C-->>S: redirect()->route(petugas.cek) bila alat punya lebih dari 1 form, selain itu petugas.scan + pesan sudah dikerjakan / sudah terlewati
      S-->>P: Tampilkan pesan
    else Status tertunda
      C-->>-S: view('petugas.form-pengecekan')
      S-->>-P: Tampilkan nama alat, gambar panduan, poin uji
    end
  end
```

SD-08 bagian 2 menggambarkan pembukaan form. tampilForm mendekripsi token form, memastikan form masih terpasang pada alat, lalu memeriksa riwayat form itu hari ini. Form yang tidak aktif atau belum terjadwal mengembalikan petugas ke Scan. Form yang sudah dikerjakan atau terlewati mengembalikan petugas ke Pilih Bagian bila alat memiliki lebih dari satu form, selain itu ke Scan. Form yang masih tertunda ditampilkan beserta nama alat, gambar panduan, dan poin uji.

[Gambar 4.27 Sequence Diagram Melakukan Pemeriksaan Alat (bagian 3: Menyimpan Checklist): sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Melakukan Pemeriksaan Alat (bagian 3: Menyimpan Checklist)
  actor P as Petugas
  participant S as «boundary»<br/>form-pengecekan.blade.php
  participant C as «control»<br/>PetugasController
  participant FA as «entity»<br/>form_alat
  participant AL as «entity»<br/>alat
  participant RP as «entity»<br/>riwayat_pengecekan

  P->>S: Jawab setiap poin, isi catatan, klik Simpan
  S->>+C: simpanForm(Request, token form)
  C->>C: Crypt::decryptString(token form)
  C->>+FA: findOrFail(id), masihTerpasang(), load(alat.kategoriAlat, templateForm.tugas)
  FA-->>-C: formAlat
  C->>+RP: where(id_form_alat, status = tertunda)->whereDate(dibuat_pada, hari ini)->latest(id)->first()
  RP-->>-C: riwayatAktif / null
  alt Tidak ada riwayat tertunda hari ini
    C-->>S: redirect()->route(petugas.cek) bila alat punya lebih dari 1 form, selain itu petugas.beranda + peringatan
    S-->>P: Tampilkan pesan form sudah dikerjakan atau tidak dalam status tertunda
  else Ada riwayat tertunda
    C->>C: Validasi: semua poin terjawab, catatan wajib bila ada poin Tidak
    alt Validasi gagal
      C-->>S: back()->withErrors(pesan galat)
      S-->>P: Tampilkan pesan galat di form
    else Validasi lolos
      C->>+RP: where(form, petugas, bukan tertunda, dicek_pada >= 15 detik)->exists()
      RP-->>-C: true / false
      alt Sudah disimpan dalam 15 detik terakhir
        C-->>S: redirect()->route(petugas.beranda) + pesan sudah tersimpan
        S-->>P: Tampilkan Beranda
      else Belum disimpan
        C->>C: statusHasil = kurang_bagus bila ada poin Tidak, selain itu bagus
        C->>C: DB::transaction()
        C->>+RP: riwayatAktif->update(id_pengguna, catatan, status, dicek_pada)
        deactivate RP
        alt Alat punya satu form hari ini
          C->>+AL: update(status = bagus / perlu_perbaikan)
          deactivate AL
        else Alat punya lebih dari 1 form hari ini
          C->>C: sinkronkanStatusBanyakForm(id alat)
          C->>+AL: update(perlu_perbaikan bila ada form kurang_bagus hari ini, bagus bila semua form aktif bagus, selain itu tetap)
          deactivate AL
        end
        C->>C: Arsipkan hasil pemeriksaan (UC-09, lihat SD-09)
        C-->>-S: redirect()->route(petugas.cek) bila alat punya lebih dari 1 form, selain itu petugas.beranda + pesan sukses / peringatan
        S-->>P: Tampilkan Pilih Bagian atau Beranda dengan pesan
      end
    end
  end
```

SD-08 bagian 3 menggambarkan penyimpanan checklist. simpanForm mendekripsi token form, lalu memastikan masih ada riwayat berstatus tertunda untuk form itu hari ini. Bila tidak, petugas kembali dengan peringatan. Controller kemudian memvalidasi seluruh poin dan catatan wajib bila ada poin Tidak, lalu memeriksa apakah form yang sama sudah disimpan oleh petugas yang sama dalam 15 detik terakhir. Bila belum, controller menentukan status hasil, lalu dalam satu transaksi memperbarui riwayat tertunda hari ini (tidak membuat riwayat baru) dan memperbarui status alat. Pada alat dengan satu form, status alat mengikuti hasil form itu. Pada alat dengan lebih dari satu form, sinkronkanStatusBanyakForm menetapkan perlu_perbaikan bila ada form kurang_bagus hari ini, bagus hanya bila semua form aktif hari ini bagus, dan selain itu status alat tidak berubah. Setelah itu UC-09 dijalankan (SD-09) dan petugas diarahkan ke Pilih Bagian bila alat punya lebih dari satu form, selain itu ke Beranda, dengan pesan sukses atau peringatan.

Partisipan SD-08 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Petugas | Aktor | Peran petugas pada rute `peran:petugas` (`routes/web.php:23`) |
| scan.blade.php / pilih-bagian.blade.php / form-pengecekan.blade.php | Boundary (tampilan) | `resources/views/petugas/scan.blade.php:79` (form ke `petugas.scan.proses`), `resources/views/petugas/pilih-bagian.blade.php:60` (tautan ke `petugas.form`), dan `resources/views/petugas/form-pengecekan.blade.php:59` (form ke `petugas.simpan`) |
| PetugasController | Control (proses) | `app/Http/Controllers/PetugasController.php:19`: `scan()` baris 45, `prosesScan()` baris 409, `cekAlat()` baris 66, `tampilForm()` baris 123, `simpanForm()` baris 178, `hitungPunyaBanyakForm()` baris 53, `sinkronkanStatusBanyakForm()` baris 364. Rute `routes/web.php:25-29` |
| alat | Entity (tabel) | Model `app/Models/Alat.php:15`, `kodeTerenkripsi()` baris 70 |
| form_alat | Entity (tabel) | Model `app/Models/FormAlat.php:17`, `masihTerpasang()` baris 60 |
| riwayat_pengecekan | Entity (tabel) | Model `app/Models/RiwayatPengecekan.php:14` |

Pesan pada diagram diambil dari `PetugasController.php`: validasi format kode baris 413, `Alat::find()` baris 418, `Crypt::decryptString()` baris 69 (`cekAlat`), 126 (`tampilForm`), dan 181 (`simpanForm`), `Alat::with()` baris 75, pengambilan form terjadwal hari ini baris 85-93, halaman Pilih Bagian baris 101-103, penolakan form yang sudah dikerjakan atau terlewati baris 107-117 dan 155-166, pemeriksaan riwayat tertunda baris 199-211, validasi jawaban dan catatan baris 214-245, pemeriksaan 15 detik baris 248-257, transaksi simpan baris 260-277, dan pengalihan setelah simpan baris 336-361.

[Gambar 4.28 Sequence Diagram Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive): sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive)
  participant C as «control»<br/>PetugasController<br/>(simpanForm)
  participant ST as «entity»<br/>storage/app/public<br/>(template-form, laporan-pdf)
  participant PDF as «control»<br/>Pdf (DomPDF)<br/>pdf-hasil-pengecekan.blade.php
  participant G as «control»<br/>GoogleDriveService
  actor GD as Google Drive
  participant RP as «entity»<br/>riwayat_pengecekan
  participant LG as «entity»<br/>storage/logs/<br/>laravel.log

  C->>C: Dipicu UC-08 setelah transaksi simpan selesai
  alt PDF berhasil dibuat dan disimpan
    C->>+ST: exists(path_gambar)
    ST-->>-C: pathGambarLokal / null
    C->>+PDF: Pdf::loadView(petugas.pdf-hasil-pengecekan, data)->setPaper(a4)
    PDF-->>-C: output() konten PDF
    C->>C: namaFile = Y-m-d_H-i_{id_alat}_{kode}.pdf
    C->>+ST: put(laporan-pdf/{namaFile}, kontenPdf)
    deactivate ST
    C->>+G: uploadPdf(namaFile, kontenPdf)
    G->>+GD: files->create(namaFile, folder tujuan, PDF)
    alt Unggah berhasil
      GD-->>G: id, webViewLink
      G-->>C: tautan file
      C->>+RP: update(url_drive = tautan)
      deactivate RP
    else Throwable (kredensial atau koneksi gagal)
      GD--xG: galat
      G--xC: Throwable
      C->>+LG: Log::error(Gagal upload PDF ke Google Drive)
      deactivate LG
    end
    deactivate GD
    deactivate G
  else Throwable saat membuat atau menyimpan PDF
    C->>+LG: Log::error(Gagal membuat/menyimpan file PDF laporan)
    deactivate LG
    C->>C: Pesan peringatan: PDF gagal dibuat, hubungi admin
  end
```

SD-09 menggambarkan pengarsipan hasil pemeriksaan yang dipicu UC-08. PetugasController::simpanForm memeriksa gambar panduan, membuat PDF A4 melalui DomPDF, menyimpan salinan ke folder laporan-pdf, lalu mengunggahnya melalui GoogleDriveService ke Google Drive. Bila unggahan berhasil, tautan file diterima dan disimpan pada kolom url_drive riwayat. Bila unggahan gagal, galat dicatat ke log tanpa membatalkan data pemeriksaan dan url_drive tetap kosong. Bila PDF gagal dibuat atau disimpan, galat dicatat ke log, unggahan tidak dilakukan, dan petugas menerima peringatan bahwa PDF gagal dibuat (data riwayat tetap tersimpan).

Partisipan SD-09 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| PetugasController (simpanForm) | Control (proses) | `app/Http/Controllers/PetugasController.php:178`. Bagian pengarsipan baris 279-333, pesan hasil baris 344-361 |
| storage/app/public (template-form, laporan-pdf) | Entity (penyimpanan berkas) | `Storage::disk('public')` `app/Http/Controllers/PetugasController.php:285`, simpan PDF `app/Http/Controllers/PetugasController.php:305` |
| Pdf (DomPDF) / pdf-hasil-pengecekan.blade.php | Control (pembuat PDF) | `app/Http/Controllers/PetugasController.php:289`, view `resources/views/petugas/pdf-hasil-pengecekan.blade.php` |
| GoogleDriveService | Control (layanan) | `app/Services/GoogleDriveService.php:9`: `uploadPdf()` baris 11, pembuatan file `app/Services/GoogleDriveService.php:25` |
| Google Drive | Aktor (sistem eksternal) | Google Drive API melalui kredensial `GOOGLE_DRIVE_*` pada `.env`, dipakai pada `app/Services/GoogleDriveService.php:14` |
| riwayat_pengecekan | Entity (tabel) | Penyimpanan tautan `url_drive` pada `app/Http/Controllers/PetugasController.php:317`. Kolom pada `database/migrations/2026_12_17_120428_add_url_drive_to_riwayat_pengecekan_table.php:15` |
| storage/logs/laravel.log | Entity (berkas log) | `Log::error()` unggah gagal `app/Http/Controllers/PetugasController.php:322`, PDF gagal `:329`, channel bawaan `config/logging.php:21` |

[Gambar 4.29 Sequence Diagram Melihat Riwayat Pemeriksaan Pribadi: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Melihat Riwayat Pemeriksaan Pribadi
  actor P as Petugas
  participant V as «boundary»<br/>beranda.blade.php
  participant C as «control»<br/>PetugasController
  participant RP as «entity»<br/>riwayat_pengecekan

  P->>+V: Buka Beranda (filter bawaan hari_ini)
  V->>+C: beranda(Request)
  alt Filter Hari Ini
    C->>+RP: with(formAlat.alat, formAlat.templateForm, pengguna) ->where(id_pengguna = Auth::id(), status != tertunda) ->whereDate(dicek_pada, today())->latest()->get()
    RP-->>-C: riwayatPengecekan
  else Filter 30 Hari Terakhir
    C->>+RP: with(formAlat.alat, formAlat.templateForm, pengguna) ->where(id_pengguna = Auth::id(), status != tertunda) ->where(dicek_pada >= 30 hari)->latest()->paginate(10)
    RP-->>-C: riwayatPengecekan
  end
  C-->>-V: view('petugas.beranda')
  V-->>-P: Tampilkan kartu riwayat (detail catatan dapat dibuka)
```

SD-10 menggambarkan petugas membuka Beranda. PetugasController::beranda mengambil riwayat milik pengguna yang login dengan status selain tertunda, menerapkan batas tanggal (hari ini untuk filter Hari Ini, atau 30 hari ke belakang untuk filter 30 Hari Terakhir), mengurutkan dari yang terbaru, lalu menampilkan kartu riwayat.

Partisipan SD-10 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Petugas | Aktor | Peran petugas pada rute `peran:petugas` (`routes/web.php:23`) |
| beranda.blade.php | Boundary (tampilan) | `resources/views/petugas/beranda.blade.php:1` |
| PetugasController | Control (proses) | `app/Http/Controllers/PetugasController.php:19`: `beranda()` baris 21. Rute `routes/web.php:24` |
| riwayat_pengecekan | Entity (tabel) | Model `app/Models/RiwayatPengecekan.php:14` |

[Gambar 4.30 Sequence Diagram Melihat Riwayat Pengecekan: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Melihat Riwayat Pengecekan
  actor A as Admin
  participant V as «boundary»<br/>admin/riwayat/index.blade.php
  participant C as «control»<br/>RiwayatPengecekanController
  participant RP as «entity»<br/>riwayat_pengecekan
  participant K as «entity»<br/>kategori_alat

  A->>+V: Buka menu Riwayat, ketik kata kunci / pilih filter
  V->>+C: index(Request)
  C->>+RP: with(formAlat.alat, formAlat.templateForm) ->filter(cari, kategori, status) ->orderByDesc(dicek_pada)->paginate(25)
  RP-->>-C: daftarRiwayat
  C->>+K: orderBy(id)->pluck(nama, id)
  K-->>-C: daftarKategori
  C-->>-V: view('admin.riwayat.index')
  V-->>A: Tampilkan tabel riwayat
  A->>V: Klik baris riwayat
  V-->>-A: Tampilkan modal detail (data terhapus tampil '-')
```

SD-11 menggambarkan admin membuka menu Riwayat. RiwayatPengecekanController menerapkan pencarian serta filter kategori dan status pada tabel riwayat_pengecekan dengan pagination 25 baris, mengambil daftar kategori untuk filter, lalu menampilkan tabel. Detail riwayat dibuka melalui modal. Bila alat, form, atau petugas terkait sudah dihapus, relasinya bernilai kosong (nullOnDelete) sehingga halaman menampilkan tanda "-" pada kolom tersebut tanpa mengubah alur.

Partisipan SD-11 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Admin | Aktor | Peran admin pada rute `peran:admin` (`routes/web.php:33`) |
| admin/riwayat/index.blade.php | Boundary (tampilan) | `resources/views/admin/riwayat/index.blade.php:2` |
| RiwayatPengecekanController | Control (proses) | `app/Http/Controllers/Admin/RiwayatPengecekanController.php:11`: `index()` baris 13. Rute `routes/web.php:60`. Paginasi 25 dari `app/Http/Controllers/Controller.php:10` |
| riwayat_pengecekan | Entity (tabel) | Model `app/Models/RiwayatPengecekan.php:14`, `kode()` baris 43 |
| kategori_alat | Entity (tabel) | Model `app/Models/KategoriAlat.php:12` |

[Gambar 4.31 Sequence Diagram Melihat Dasbor: sisipkan diagram]

```mermaid
sequenceDiagram
  title sd Melihat Dasbor
  actor A as Admin
  participant V as «boundary»<br/>admin/dasbor.blade.php
  participant C as «control»<br/>DasborController
  participant AL as «entity»<br/>alat
  participant RP as «entity»<br/>riwayat_pengecekan
  participant PG as «entity»<br/>pengguna

  A->>+V: Buka Dasbor (periode bawaan 7 hari)
  V->>+C: __invoke(Request)
  C->>+AL: statusAlat(): selectRaw(status, count(*)) ->groupBy(status)
  AL-->>-C: jumlah per status
  C->>+RP: formHariIni(): jumlah tertunda, bagus, kurang_bagus
  RP-->>-C: jumlah per status
  C->>+RP: formPerHari(7): bagus + kurang_bagus per tanggal
  RP-->>-C: jumlah per tanggal
  C->>+PG: penggunaAktif(): where(aktif)->limit(5)
  PG-->>-C: 5 pengguna aktif
  C-->>-V: view('admin.dasbor')
  V-->>A: Tampilkan donat status alat, donat progres, grafik garis, daftar pengguna aktif
  opt Admin memilih periode 30 hari
    A->>V: Pilih periode 30 hari
    V->>+C: __invoke(Request) dengan periode = 30
    C->>+RP: formPerHari(30): bagus + kurang_bagus per tanggal
    RP-->>-C: jumlah per tanggal
    C-->>-V: view('admin.dasbor')
    V-->>-A: Tampilkan grafik garis 30 hari
  end
```

SD-12 menggambarkan DasborController menghitung jumlah alat per status, progres form hari ini (tertunda, bagus, kurang_bagus), jumlah form terisi per hari selama periode 7 atau 30 hari, dan lima pengguna aktif, lalu menampilkan donat, grafik garis, dan daftar pengguna aktif. Bila admin memilih periode 30 hari, controller menghitung ulang jumlah form terisi per hari untuk 30 hari dan menampilkan grafik garis yang baru.

Partisipan SD-12 diambil dari file berikut (path dan nomor baris dihitung dari akar proyek).

| Partisipan | Jenis | Sumber (file:baris) |
| --- | --- | --- |
| Admin | Aktor | Peran admin pada rute `peran:admin` (`routes/web.php:33`) |
| admin/dasbor.blade.php | Boundary (tampilan) | `resources/views/admin/dasbor.blade.php:1` |
| DasborController | Control (proses) | `app/Http/Controllers/Admin/DasborController.php:14`: `__invoke()` baris 16, `statusAlat()` baris 38, `formHariIni()` baris 64, `formPerHari()` baris 100, `penggunaAktif()` baris 145. Rute `routes/web.php:34` |
| alat | Entity (tabel) | Model `app/Models/Alat.php:15` |
| riwayat_pengecekan | Entity (tabel) | Model `app/Models/RiwayatPengecekan.php:14` |
| pengguna | Entity (tabel) | Model `app/Models/Pengguna.php:15` |

## 4.6 Class Diagram

Class diagram menggambarkan struktur class sistem dan hubungan antarclass yang mewujudkan seluruh use case pada subbab 4.2. Diagram digambar dalam enam gambar, yaitu satu gambar model data dan lima gambar modul fungsional, sesuai rantai KF, use case, activity diagram, dan sequence diagram pada bab ini.

- Gambar 4.32 Model Data: seluruh class entitas dan hubungannya (semua KF).
- Gambar 4.33 Akses dan Pengguna: KF-01 dan KF-02.
- Gambar 4.34 Kategori, Alat, dan Pemasangan Form: KF-03, KF-04, dan KF-06.
- Gambar 4.35 Template Form dan Poin Uji: KF-05.
- Gambar 4.36 Pemeriksaan dan Pengarsipan: KF-07, KF-08, dan KF-09.
- Gambar 4.37 Riwayat dan Dasbor: KF-10, KF-11, dan KF-12.

Class tidak dibuat hanya berdasarkan tabel basis data. Partisipan «entity» berupa tabel pada sequence diagram menjadi class entitas sesuai Tabel 5.9 pada BAB V, sedangkan partisipan «control» menjadi class controller, penjadwal, layanan, dan validasi. Partisipan «boundary» (view Blade), berkas penyimpanan, dan berkas log bukan class aplikasi sehingga tidak digambar. Class entitas ditulis lengkap hanya pada Gambar 4.32, dengan atribut sama dengan kolom ERD pada BAB V (termasuk kolom FK seperti id_kategori_alat). Pada gambar modul, class entitas ditulis ringkas dengan stereotype «Model» dan hanya memuat method yang dipanggil pada sequence diagram modul tersebut. Dengan demikian satu class dapat tampil di beberapa gambar, misalnya Alat dan FormAlat, dan PetugasController tampil pada Gambar 4.36 dan 4.37 karena method beranda() melayani KF-10 sedangkan method lainnya melayani KF-07 sampai KF-09. Nama method sama dengan nama method pada sequence diagram dan kode di folder app/, dan Tabel 4.15 menunjukkan gambar yang memuat class setiap KF.

### 4.6.1 Model Data

[Gambar 4.32 Class Diagram Model Data: sisipkan diagram]

```mermaid
classDiagram
  class Model {
    <<Eloquent>>
  }
  class Authenticatable {
    <<Laravel>>
  }
  class Pengguna {
    +string id
    +string nama
    +string peran
    -string kata_sandi_hash
    +bool aktif
    +datetime dibuat_pada
    +array DAFTAR_PERAN$
    +hashKataSandi(kataSandi) string$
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
    +array DAFTAR_STATUS$
    +kodeTerenkripsi() string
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
    +kodeTerenkripsi() string
    +alat() BelongsTo
    +templateForm() BelongsTo
    +riwayatPengecekan() HasMany
    +terpasang() Builder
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
    +string url_drive
    +string status
    +datetime dicek_pada
    +datetime dibuat_pada
    +array DAFTAR_STATUS$
    +kode() string
    +urlDriveAman() string
    +tercatat() Builder
    +formAlat() BelongsTo
    +pengguna() BelongsTo
  }

  Model <|-- Authenticatable
  Authenticatable <|-- Pengguna
  Model <|-- KategoriAlat
  Model <|-- Alat
  Model <|-- TemplateForm
  Model <|-- Tugas
  Model <|-- FormAlat
  Model <|-- RiwayatPengecekan

  KategoriAlat "1" -- "0..*" Alat : mengelompokkan
  KategoriAlat "1" -- "0..*" TemplateForm : mengelompokkan
  TemplateForm "1" *-- "0..*" Tugas : berisi
  Alat "0..1" -- "0..*" FormAlat : dipasangi
  TemplateForm "0..1" -- "0..*" FormAlat : dipakai
  FormAlat "0..1" -- "0..*" RiwayatPengecekan : menghasilkan
  Pengguna "0..1" -- "0..*" RiwayatPengecekan : mengisi
```

Gambar 4.32 menunjukkan model data sistem, yaitu tujuh class entitas beserta atribut, method, dan hubungannya. Class ini berpadanan satu-satu dengan tabel pada ERD (Tabel 5.9) dan dipakai oleh seluruh kebutuhan fungsional (KF-01 sampai KF-12). Semua class adalah turunan Model Eloquent, dan Pengguna diturunkan melalui Authenticatable agar dapat dipakai untuk KF-01 Login & Logout. Multiplicity mengikuti ERD: 0..1 pada sisi Alat, TemplateForm, FormAlat, dan Pengguna menunjukkan FK yang boleh kosong sehingga riwayat tetap tersimpan (KNF-08), dan Tugas adalah komposisi dari TemplateForm. Peran admin dan petugas cukup berupa atribut peran pada Pengguna, bukan subclass. Pada RiwayatPengecekan, kolom dibuat_pada menandai hari riwayat dibuat sehingga jadwal "hari ini" dapat dihitung, kolom url_drive menyimpan tautan PDF di Google Drive, dan urlDriveAman() hanya mengembalikan tautan berskema http atau https. Konstanta dan scope dijelaskan pada Tabel 4.14, dan tanda $ menandai anggota static.

**Tabel 4.14 Konstanta dan Scope pada Class Entitas**

| Class | Konstanta / scope | Fungsi |
| --- | --- | --- |
| Alat | DAFTAR_STATUS (bagus, perlu_perbaikan) | Label dan warna badge status alat |
| Pengguna | DAFTAR_PERAN (admin, petugas) | Daftar peran yang sah |
| RiwayatPengecekan | DAFTAR_STATUS (bagus, kurang_bagus, tertunda, terlewati). Scope tercatat | Status riwayat. Tercatat berarti status selain tertunda |
| FormAlat | scope terpasang | Baris yang id_alat dan id_template_form-nya belum kosong |

### 4.6.2 Akses dan Pengguna (KF-01, KF-02)

[Gambar 4.33 Class Diagram Akses dan Pengguna: sisipkan diagram]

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
  class CekPeran {
    <<Middleware>>
    +handle(request, next, peranDiizinkan) Response
  }
  class FormRequest {
    <<Laravel>>
    +rules() array
    +messages() array
  }
  class StorePenggunaRequest
  class UpdatePenggunaRequest
  class Pengguna {
    <<Model>>
    +hashKataSandi(kataSandi) string$
    +cocokKataSandi(kataSandi) bool
  }

  Controller <|-- LoginController
  Controller <|-- PenggunaController
  FormRequest <|-- StorePenggunaRequest
  StorePenggunaRequest <|-- UpdatePenggunaRequest

  LoginController ..> Pengguna
  CekPeran ..> Pengguna : memeriksa peran
  PenggunaController ..> Pengguna
  PenggunaController ..> StorePenggunaRequest
  PenggunaController ..> UpdatePenggunaRequest
```

Gambar 4.33 menunjukkan class untuk akses sistem dan pengelolaan akun. Gambar ini berkaitan dengan KF-01 Login & Logout (LoginController dan middleware CekPeran yang membatasi rute berdasarkan peran) dan KF-02 Mengelola Pengguna (PenggunaController beserta class validasinya). Kedua controller turunan Controller dan memakai entitas Pengguna. Validasi akun dilakukan oleh StorePenggunaRequest dan UpdatePenggunaRequest, sedangkan validasi login ditulis langsung pada controller sehingga tidak memiliki class FormRequest. Pembatas login throttle:5,1 adalah middleware bawaan Laravel yang dipasang pada rute sehingga bukan class aplikasi.

### 4.6.3 Kategori, Alat, dan Pemasangan Form (KF-03, KF-04, KF-06)

[Gambar 4.34 Class Diagram Kategori, Alat, dan Pemasangan Form: sisipkan diagram]

```mermaid
classDiagram
  class Controller {
    <<abstract>>
    #int JUMLAH_PER_HALAMAN
  }
  class KategoriAlatController {
    +store(request) JsonResponse | RedirectResponse
    +update(request, kategoriAlat) JsonResponse | RedirectResponse
    +destroy(request, kategoriAlat) JsonResponse | RedirectResponse
  }
  class AlatController {
    +index(request) View
    +show(alat) View
    +store(request) RedirectResponse
    +update(request, alat) RedirectResponse
    +destroy(alat) RedirectResponse
    #daftarKategori() Collection
  }
  class FormAlatController {
    +index(alat) View
    +store(request, alat) RedirectResponse
    +show(alat, formAlat) View
    +destroy(alat, formAlat) RedirectResponse
  }
  class FormRequest {
    <<Laravel>>
    +rules() array
    +messages() array
  }
  class StoreKategoriAlatRequest
  class UpdateKategoriAlatRequest
  class DestroyKategoriAlatRequest
  class StoreAlatRequest
  class UpdateAlatRequest
  class StoreFormAlatRequest
  class KategoriAlat {
    <<Model>>
    +masihDipakai() bool
  }
  class Alat {
    <<Model>>
  }
  class TemplateForm {
    <<Model>>
  }
  class FormAlat {
    <<Model>>
    +masihTerpasang() bool
    +punyaRiwayatTercatat() bool
    +lepasDariAlat() void
    +lepasSebelumIndukDihapus() void
  }

  Controller <|-- KategoriAlatController
  Controller <|-- AlatController
  Controller <|-- FormAlatController
  FormRequest <|-- StoreKategoriAlatRequest
  FormRequest <|-- UpdateKategoriAlatRequest
  FormRequest <|-- DestroyKategoriAlatRequest
  FormRequest <|-- StoreAlatRequest
  StoreAlatRequest <|-- UpdateAlatRequest
  FormRequest <|-- StoreFormAlatRequest

  KategoriAlat "1" -- "0..*" Alat : mengelompokkan
  KategoriAlat "1" -- "0..*" TemplateForm : mengelompokkan
  Alat "0..1" -- "0..*" FormAlat : dipasangi
  TemplateForm "0..1" -- "0..*" FormAlat : dipakai

  KategoriAlatController ..> KategoriAlat
  KategoriAlatController ..> Alat
  KategoriAlatController ..> TemplateForm
  KategoriAlatController ..> StoreKategoriAlatRequest
  KategoriAlatController ..> UpdateKategoriAlatRequest
  KategoriAlatController ..> DestroyKategoriAlatRequest
  DestroyKategoriAlatRequest ..> KategoriAlat : masihDipakai()
  AlatController ..> Alat
  AlatController ..> KategoriAlat
  AlatController ..> FormAlat
  AlatController ..> StoreAlatRequest
  AlatController ..> UpdateAlatRequest
  FormAlatController ..> Alat
  FormAlatController ..> FormAlat
  FormAlatController ..> TemplateForm
  FormAlatController ..> StoreFormAlatRequest
```

Gambar 4.34 menunjukkan class untuk menyiapkan alat yang akan diperiksa. Gambar ini berkaitan dengan KF-03 Mengelola Kategori Alat (KategoriAlatController), KF-04 Mengelola Alat & Mengunduh QR (AlatController), dan KF-06 Memasang Form ke Alat (FormAlatController), masing-masing dengan class validasinya. Setiap controller bergantung pada entitas yang dikelolanya, yaitu KategoriAlat, Alat, TemplateForm, dan FormAlat. Kode QR dibuat oleh komponen Blade qr-code sehingga bukan class pada folder app/.

### 4.6.4 Template Form dan Poin Uji (KF-05)

[Gambar 4.35 Class Diagram Template Form dan Poin Uji: sisipkan diagram]

```mermaid
classDiagram
  class Controller {
    <<abstract>>
    #int JUMLAH_PER_HALAMAN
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
  class FormRequest {
    <<Laravel>>
    +rules() array
    +messages() array
  }
  class StoreTemplateFormRequest
  class UpdateTemplateFormRequest
  class StoreTugasRequest
  class UpdateTugasRequest
  class TemplateForm {
    <<Model>>
    +tugas() HasMany
  }
  class Tugas {
    <<Model>>
  }
  class KategoriAlat {
    <<Model>>
  }
  class FormAlat {
    <<Model>>
    +lepasSebelumIndukDihapus() void
  }

  Controller <|-- TemplateFormController
  Controller <|-- TugasController
  FormRequest <|-- StoreTemplateFormRequest
  StoreTemplateFormRequest <|-- UpdateTemplateFormRequest
  FormRequest <|-- StoreTugasRequest
  StoreTugasRequest <|-- UpdateTugasRequest

  KategoriAlat "1" -- "0..*" TemplateForm : mengelompokkan
  TemplateForm "1" *-- "0..*" Tugas : berisi
  TemplateForm "0..1" -- "0..*" FormAlat : dipakai

  TemplateFormController ..> TemplateForm
  TemplateFormController ..> KategoriAlat
  TemplateFormController ..> FormAlat
  TemplateFormController ..> StoreTemplateFormRequest
  TemplateFormController ..> UpdateTemplateFormRequest
  TugasController ..> TemplateForm
  TugasController ..> Tugas
  TugasController ..> StoreTugasRequest
  TugasController ..> UpdateTugasRequest
```

Gambar 4.35 menunjukkan class untuk menyusun isi checklist. Gambar ini berkaitan dengan KF-05 Mengelola Template Form & Poin Uji: TemplateFormController mengelola template form, TugasController mengelola poin uji, dan keduanya memiliki class validasi Store dan Update. Satu TemplateForm berisi banyak Tugas sebagai komposisi.

### 4.6.5 Pemeriksaan dan Pengarsipan (KF-07, KF-08, KF-09)

[Gambar 4.36 Class Diagram Pemeriksaan dan Pengarsipan: sisipkan diagram]

```mermaid
classDiagram
  class Controller {
    <<abstract>>
    #int JUMLAH_PER_HALAMAN
  }
  class PetugasController {
    +beranda(request) View
    +scan() View
    +prosesScan(request) RedirectResponse
    +cekAlat(token) Response
    +tampilForm(token) View
    +simpanForm(request, token, driveService) RedirectResponse
    -hitungPunyaBanyakForm(idAlat) bool
    -sinkronkanStatusBanyakForm(idAlat) void
  }
  class Command {
    <<Laravel>>
  }
  class GenerateRiwayatPengecekanHarian {
    #int UKURAN_CHUNK
    +string ZONA_WAKTU
    +handle() int
    #tandaiTertundaKedaluwarsa() int
    #awalHariBerjalan() Carbon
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
  class Pengguna {
    <<Model>>
  }
  class KategoriAlat {
    <<Model>>
  }
  class Alat {
    <<Model>>
    +kodeTerenkripsi() string
  }
  class TemplateForm {
    <<Model>>
    +urlGambar() string
  }
  class Tugas {
    <<Model>>
  }
  class FormAlat {
    <<Model>>
    +kodeTerenkripsi() string
    +terpasang() Builder
    +masihTerpasang() bool
  }
  class RiwayatPengecekan {
    <<Model>>
    +kode() string
    +urlDriveAman() string
  }

  Controller <|-- PetugasController
  Command <|-- GenerateRiwayatPengecekanHarian

  KategoriAlat "1" -- "0..*" Alat : mengelompokkan
  KategoriAlat "1" -- "0..*" TemplateForm : mengelompokkan
  TemplateForm "1" *-- "0..*" Tugas : berisi
  Alat "0..1" -- "0..*" FormAlat : dipasangi
  TemplateForm "0..1" -- "0..*" FormAlat : dipakai
  FormAlat "0..1" -- "0..*" RiwayatPengecekan : menghasilkan
  Pengguna "0..1" -- "0..*" RiwayatPengecekan : mengisi

  PetugasController ..> Alat
  PetugasController ..> KategoriAlat
  PetugasController ..> FormAlat
  PetugasController ..> TemplateForm
  PetugasController ..> Tugas
  PetugasController ..> RiwayatPengecekan
  PetugasController ..> Pengguna
  PetugasController ..> GoogleDriveService : mengunggah PDF
  PetugasController ..> Pdf : membuat PDF
  GenerateRiwayatPengecekanHarian ..> FormAlat
  GenerateRiwayatPengecekanHarian ..> RiwayatPengecekan

  note for GenerateRiwayatPengecekanHarian "Dipicu aktor Penjadwal Sistem pukul 00.00 WITA (UC-07)"
  note for GoogleDriveService "Penghubung ke aktor Google Drive (UC-09)"
```

Gambar 4.36 menunjukkan class untuk proses inti sistem. Gambar ini berkaitan dengan KF-07 Membuat Daftar Pemeriksaan Harian (GenerateRiwayatPengecekanHarian, yang menandai riwayat tertunda hari sebelumnya sebagai terlewati lalu membuat riwayat tertunda baru, dipicu aktor Penjadwal Sistem), KF-08 Melakukan Pemeriksaan Alat (PetugasController, termasuk method privat hitungPunyaBanyakForm dan sinkronkanStatusBanyakForm untuk alat dengan lebih dari satu form), dan KF-09 Mengarsipkan Hasil Pemeriksaan (Pdf dan GoogleDriveService, yang berhubungan dengan aktor Google Drive). PetugasController bergantung pada seluruh entitas pada rantai pemeriksaan. Pemindaian QR dilakukan di browser oleh html5-qrcode sehingga bukan class pada folder app/.

### 4.6.6 Riwayat dan Dasbor (KF-10, KF-11, KF-12)

[Gambar 4.37 Class Diagram Riwayat dan Dasbor: sisipkan diagram]

```mermaid
classDiagram
  class Controller {
    <<abstract>>
    #int JUMLAH_PER_HALAMAN
  }
  class PetugasController {
    +beranda(request) View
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
  class Pengguna {
    <<Model>>
  }
  class KategoriAlat {
    <<Model>>
  }
  class Alat {
    <<Model>>
  }
  class TemplateForm {
    <<Model>>
  }
  class FormAlat {
    <<Model>>
  }
  class RiwayatPengecekan {
    <<Model>>
    +kode() string
    +tercatat() Builder
  }

  Controller <|-- PetugasController
  Controller <|-- RiwayatPengecekanController
  Controller <|-- DasborController

  KategoriAlat "1" -- "0..*" Alat : mengelompokkan
  KategoriAlat "1" -- "0..*" TemplateForm : mengelompokkan
  Alat "0..1" -- "0..*" FormAlat : dipasangi
  TemplateForm "0..1" -- "0..*" FormAlat : dipakai
  FormAlat "0..1" -- "0..*" RiwayatPengecekan : menghasilkan
  Pengguna "0..1" -- "0..*" RiwayatPengecekan : mengisi

  PetugasController ..> RiwayatPengecekan
  PetugasController ..> FormAlat
  PetugasController ..> Alat
  PetugasController ..> TemplateForm
  PetugasController ..> Pengguna
  RiwayatPengecekanController ..> RiwayatPengecekan
  RiwayatPengecekanController ..> FormAlat
  RiwayatPengecekanController ..> Alat
  RiwayatPengecekanController ..> TemplateForm
  RiwayatPengecekanController ..> KategoriAlat
  DasborController ..> Alat
  DasborController ..> RiwayatPengecekan
  DasborController ..> Pengguna
```

Gambar 4.37 menunjukkan class untuk menampilkan hasil pemeriksaan. Gambar ini berkaitan dengan KF-10 Melihat Riwayat Pemeriksaan Pribadi (PetugasController::beranda), KF-11 Melihat Riwayat Pengecekan (RiwayatPengecekanController), dan KF-12 Melihat Dasbor (DasborController). Ketiganya hanya membaca data sehingga tidak memiliki class validasi.

## 4.7 Keterlacakan Antar-Model

Setiap baris pada Tabel 4.15 adalah satu rantai penuh dari kebutuhan fungsional sampai class terkait. Tidak ada kebutuhan fungsional tanpa use case dan tidak ada diagram yang berdiri sendiri tanpa kebutuhan fungsional.

Kebutuhan keamanan KNF-03, KNF-04, KNF-05, dan KNF-06 bagian (c) sudah diimplementasikan dan tergambar pada model: UC-01, AD-01, dan SD-01 memuat batas percobaan login (KNF-04) dan pemeriksaan peran oleh middleware CekPeran (KNF-03). UC-08, AD-08, dan SD-08 memuat token terenkripsi pada URL (KNF-05) dan pencegahan pengiriman ganda dalam 15 detik (KNF-06 bagian c), serta class CekPeran tampil pada Gambar 4.33. Pembatas login throttle:5,1 adalah middleware bawaan Laravel sehingga tidak digambar sebagai class.

**Tabel 4.15 Keterlacakan Antar-Model**

| KF | Use Case | Activity (Gambar) | Sequence (Gambar) | Class terlibat (Gambar class diagram) |
| --- | --- | --- | --- | --- |
| KF-01 Login & Logout | UC-01 | AD-01 (Gambar 4.6) | SD-01 (Gambar 4.18) | LoginController, CekPeran, Pengguna (Gambar 4.33) |
| KF-02 Mengelola Pengguna | UC-02 | AD-02 (Gambar 4.7) | SD-02 (Gambar 4.19) | PenggunaController, StorePenggunaRequest, UpdatePenggunaRequest, Pengguna (Gambar 4.33) |
| KF-03 Mengelola Kategori Alat | UC-03 | AD-03 (Gambar 4.8) | SD-03 (Gambar 4.20) | AlatController, KategoriAlatController, Store/Update/DestroyKategoriAlatRequest, KategoriAlat, Alat, TemplateForm (Gambar 4.34) |
| KF-04 Mengelola Alat & Mengunduh QR | UC-04 | AD-04 (Gambar 4.9) | SD-04 (Gambar 4.21) | AlatController, StoreAlatRequest, UpdateAlatRequest, Alat, KategoriAlat, FormAlat, komponen qr-code (Gambar 4.34) |
| KF-05 Mengelola Template Form & Poin Uji | UC-05 | AD-05 (Gambar 4.10) | SD-05 (Gambar 4.22) | TemplateFormController, TugasController, Store/UpdateTemplateFormRequest, Store/UpdateTugasRequest, TemplateForm, Tugas, KategoriAlat, FormAlat (Gambar 4.35) |
| KF-06 Memasang Form ke Alat | UC-06 | AD-06 (Gambar 4.11) | SD-06 (Gambar 4.23) | FormAlatController, StoreFormAlatRequest, FormAlat, Alat, TemplateForm (Gambar 4.34) |
| KF-07 Membuat Daftar Pemeriksaan Harian | UC-07 | AD-07 (Gambar 4.12) | SD-07 (Gambar 4.24) | GenerateRiwayatPengecekanHarian, FormAlat, RiwayatPengecekan (Gambar 4.36) |
| KF-08 Melakukan Pemeriksaan Alat | UC-08 (+ UC-08a) | AD-08 (Gambar 4.13) | SD-08 (Gambar 4.25 sampai 4.27) | PetugasController, Alat, KategoriAlat, FormAlat, TemplateForm, Tugas, RiwayatPengecekan, Pengguna (Gambar 4.36) |
| KF-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) | UC-09 | AD-09 (Gambar 4.14) | SD-09 (Gambar 4.28) | PetugasController::simpanForm, Pdf (DomPDF), GoogleDriveService, RiwayatPengecekan, TemplateForm (Gambar 4.36) |
| KF-10 Melihat Riwayat Pemeriksaan Pribadi | UC-10 | AD-10 (Gambar 4.15) | SD-10 (Gambar 4.29) | PetugasController::beranda, RiwayatPengecekan, FormAlat, Alat, TemplateForm, Pengguna (Gambar 4.37) |
| KF-11 Melihat Riwayat Pengecekan | UC-11 | AD-11 (Gambar 4.16) | SD-11 (Gambar 4.30) | RiwayatPengecekanController, RiwayatPengecekan, FormAlat, Alat, TemplateForm, KategoriAlat (Gambar 4.37) |
| KF-12 Melihat Dasbor | UC-12 | AD-12 (Gambar 4.17) | SD-12 (Gambar 4.31) | DasborController, Alat, RiwayatPengecekan, Pengguna (Gambar 4.37) |

Keterlacakan aktor terhadap use case ditunjukkan pada Tabel 4.16. Nama use case, nama activity diagram, dan judul sequence diagram sama persis dengan nama kebutuhan fungsional, sedangkan atribut class sama dengan kolom ERD pada BAB V.

**Tabel 4.16 Keterlacakan Aktor terhadap Use Case**

| Aktor | Use case yang diikuti |
| --- | --- |
| Admin | UC-01, UC-02, UC-03, UC-04, UC-05, UC-06, UC-11, UC-12 |
| Petugas | UC-01, UC-08 (UC-08a), UC-10 |
| Penjadwal Sistem | UC-07 |
| Google Drive | UC-09 |
