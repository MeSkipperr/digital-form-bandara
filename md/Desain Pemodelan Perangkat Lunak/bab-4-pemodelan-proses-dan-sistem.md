# BAB IV — Pemodelan Proses dan Sistem (Analisis Konteks)

> BAB IV **bukan kumpulan diagram terpisah**. Semua model berasal dari KF di BAB II dan saling konsisten. Setiap KF
> punya satu rantai yang sama, dengan nomor yang sama di setiap model:
>
> `KF-xx → UC-xx → Use Case Description → AD-xx → SD-xx → Class terkait`
>
> Contoh: `KF-08 Melakukan Pemeriksaan Alat → UC-08 → AD-08 → SD-08 → PetugasController, Alat, FormAlat, TemplateForm, Tugas, RiwayatPengecekan`.
> Tidak ada diagram yang berdiri sendiri: setiap gambar di bab ini terdaftar di tabel keterlacakan (4.7).
>
> Target akhir: *Requirement → Process → Interaction → Behavior → Structure*, yang menjadi dasar database, arsitektur,
> dan UI/UX di BAB V.

| Bagian | Pertanyaan |
| --- | --- |
| 4.1 Flowmap/Flowchart | Bagaimana alur proses sistem (lama dan baru)? |
| 4.2 Use Case Diagram | Siapa melakukan apa pada sistem? |
| 4.3 Use Case Description | Bagaimana suatu fungsi dijalankan? |
| 4.4 Activity Diagram | Bagaimana urutan aktivitas suatu proses? |
| 4.5 Sequence Diagram | Bagaimana komunikasi antaraktor/objek berlangsung? |
| 4.6 Class Diagram | Struktur class apa yang membangun sistem? |
| 4.7 Keterlacakan | Apakah semua model saling terhubung? |

Rubrik: UTS Flowmap 10%, Use Case & Description 15%, Activity & Sequence 10%, Class Diagram 15%; Tugas Pemodelan 20%.

**Aktor (sama dengan 1.3 dan 2.1):** Admin, Petugas, Penjadwal Sistem (aktor waktu), Google Drive (aktor sekunder / sistem eksternal).

**Aturan penamaan yang dipakai di seluruh bab ini**

- Nama KF = nama use case = judul activity diagram = judul sequence diagram (mis. "Melakukan Pemeriksaan Alat").
- Nomor sama: KF-08 → UC-08 → AD-08 → SD-08.
- Lifeline sequence memakai nama class asli di `app/` (mis. `PetugasController`, `RiwayatPengecekan`), dan nama method
  memakai nama method asli di kode.
- Atribut class memakai nama kolom basis data (mis. `dicek_pada`, `id_form_alat`).

> **Tentang kode diagram di file ini.** Semua diagram ditulis sebagai **Mermaid**. Render di
> [mermaid.live](https://mermaid.live), lalu ekspor sebagai gambar (PNG/SVG) dan masukkan ke laporan sebagai gambar
> bernomor (Gambar 4.x). Jenis Mermaid yang dipakai: `flowchart` (flowmap, use case diagram, activity diagram),
> `sequenceDiagram`, dan `classDiagram`. Mermaid tidak punya diagram use case dan activity bawaan, sehingga
> keduanya digambar dengan `flowchart`: swimlane = `subgraph`, awal/akhir = oval, keputusan = belah ketupat.

---

## 4.1 System Flowchart/Flowmap

### Yang diminta format
Wajib dua flowmap: **sistem berjalan (as-is)** dan **sistem baru (to-be)**, sehingga terlihat kelemahan sistem lama
dan urgensi sistem baru. Simbol jelas, beri penjelasan singkat setelah gambar, fokus proses utama.

### 4.1.1 Flowmap Sistem Berjalan (As-Is) — Gambar 4.1
Swimlane: **Petugas**, **Admin/Atasan**.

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

Kelemahan yang perlu dijelaskan setelah gambar: salah tulis ID/poin uji, form tidak lengkap tidak ditegur, alat yang
tidak diperiksa tidak meninggalkan jejak, temuan kerusakan terlambat diketahui, penelusuran lambat, arsip bisa hilang.

### 4.1.2 Flowmap Sistem Usulan (To-Be) — Gambar 4.2
Swimlane (sama dengan aktor 1.3): **Admin**, **Penjadwal Sistem**, **Sistem**, **Petugas**, **Google Drive**.
Setiap kotak diberi kode KF agar terhubung ke BAB II.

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
    P3["Pilih bagian: atas-bawah / samping (KF-08)"]
    P4["Isi checklist Terpenuhi/Tidak + catatan (KF-08)"]
    P5["Lihat riwayat pemeriksaan sendiri (KF-10)"]
  end
  subgraph Sistem
    S1["Buat riwayat 'tertunda' untuk setiap form terpasang (KF-07)"]
    S2{Alat ditemukan & punya form?}
    S3{Kategori X-Ray?}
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
  S2 -- Ya --> S3
  S3 -- Ya --> P3 --> P4
  S3 -- Tidak --> P4
  P4 --> S4
  S4 -- Tidak --> P4
  S4 -- Ya --> S5 --> S6 --> S7
  S6 --> G1
  S6 --> P5
  S7 --> A5
```

Penjelasan singkat yang perlu ditulis: identitas alat dibaca dari QR, semua poin wajib, pemeriksaan yang belum
dikerjakan terlihat sebagai `tertunda` karena dibuat penjadwal setiap 00.00 WITA, status alat langsung diperbarui,
arsip berupa PDF yang dikirim ke Google Drive, admin melihat ringkasan tanpa rekap manual.

Tabel perbandingan (opsional, sangat membantu): lihat `md/rangkuman.md` bagian 6.3.

---

## 4.2 Use Case Diagram — Gambar 4.3

### Yang diminta format
Semua aktor dari 1.3, use case dari KF BAB II, relasi aktor–use case, system boundary.

### Draf (Mermaid)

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
    UC08b(["UC-08b Memilih Bagian Form (X-Ray)"])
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
  UC08b -.->|"extend (alat X-Ray)"| UC08
  UC08 -.->|"include"| UC09

  classDef aktor fill:#E8F1FB,stroke:#1D4E89,stroke-width:2px
  class Admin,Petugas,Penjadwal,Drive aktor
```

Cara membaca Gambar 4.3 (Mermaid tidak punya diagram use case bawaan, jadi dibuat dengan `flowchart`): kotak "Aktor"
adalah aktor, oval di dalam `SYS` adalah use case (system boundary), garis lurus tanpa panah adalah asosiasi
aktor–use case, dan garis putus-putus berpanah adalah relasi `<<include>>` (mengarah ke use case yang disertakan) dan
`<<extend>>` (mengarah ke use case yang diperluas).

Penjelasan yang perlu ditulis (hubungan ke KF):

| Use case | Berasal dari | Aktor |
| --- | --- | --- |
| UC-01 … UC-07 | KF-01 … KF-07 | sesuai kolom Aktor di 2.1 |
| UC-08 (+ UC-08a, UC-08b) | KF-08 | Petugas |
| UC-09 | KF-09 | Google Drive (sekunder), dipicu dari UC-08 |
| UC-10, UC-11, UC-12 | KF-10, KF-11, KF-12 | Petugas / Admin / Admin |

Catatan desain diagram:
- `UC-03` meng-*extend* `UC-04` dan `UC-05` karena di UI kategori dikelola langsung dari modal "Kelola Kategori" pada
  halaman Alat dan halaman Form (`admin/alat/index`, `admin/form/index`). Admin juga dapat memakainya langsung.
- `UC-08` adalah satu alur petugas (scan → alat → pilih form → isi tugas → arsip PDF). "Memindai QR Alat" (UC-08a)
  selalu terjadi → `<<include>>`. "Memilih Bagian Form" (UC-08b) hanya untuk alat X-Ray → `<<extend>>`. UC-08a dan UC-08b
  adalah langkah dari KF-08, sehingga tidak punya KF dan diagram sendiri.
- `UC-09` selalu dijalankan setelah checklist tersimpan → `<<include>>` dari UC-08. Google Drive berhubungan dengan UC-09
  sebagai aktor sekunder.
- Tidak menggambar `<<include>>` ke `UC-01 Login` pada setiap use case; cukup precondition di deskripsi.

---

## 4.3 Use Case Description

### Yang diminta format
Kolom: Nama Use Case, Aktor, Tujuan, Precondition, Input, Alur Utama, Output, Postcondition, Alternative/Exception.
Setiap use case punya deskripsi. Nomor langkah di **Alur Utama** sama dengan urutan di Activity Diagram (4.4) dan
pesan di Sequence Diagram (4.5). Alur utama CRUD memakai "Tambah"; "Ubah/Hapus" ada di Alternatif.

### UC-01 Login & Logout (KF-01)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-01 Login & Logout |
| Aktor | Admin, Petugas |
| Tujuan | Masuk ke sistem sesuai peran dan keluar dari sesi |
| Precondition | Akun sudah dibuat admin dan berstatus aktif |
| Input | Username (`id`), kata sandi (`password`), (opsional) ingat saya |
| Alur Utama | 1. Pengguna membuka halaman login. 2. Mengisi username dan kata sandi lalu menekan Masuk. 3. Sistem memvalidasi isian wajib. 4. Sistem mencari pengguna aktif dan mencocokkan kata sandi. 5. Sistem membuat sesi dan meregenerasinya. 6. Sistem mengarahkan admin ke Dasbor, petugas ke Beranda. 7. Setelah selesai, pengguna menekan Keluar. 8. Sistem menghapus sesi, meregenerasi token, dan menampilkan halaman login |
| Output | Halaman Dasbor / Beranda Petugas; halaman login setelah keluar |
| Postcondition | Pengguna terautentikasi (atau sesi berakhir setelah logout) |
| Alternatif/Exception | 3a. Isian kosong → pesan "wajib diisi". 4a. Username salah / kata sandi salah / akun nonaktif → pesan galat seragam, kembali ke login |

### UC-02 Mengelola Pengguna (KF-02)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-02 Mengelola Pengguna |
| Aktor | Admin |
| Tujuan | Menyediakan akun untuk admin dan petugas serta mengatur status aktifnya |
| Precondition | Admin login |
| Input | Username, nama, peran, kata sandi (≥ 8 karakter), status aktif, kata kunci cari |
| Alur Utama | 1. Admin membuka menu Pengguna. 2. Sistem menampilkan daftar pengguna (cari, urut nama, pagination). 3. Admin memilih Tambah dan mengisi data. 4. Admin menekan Simpan. 5. Sistem memvalidasi (username unik, `alpha_dash`, ≤ 20 karakter, peran valid, kata sandi ≥ 8). 6. Sistem meng-*hash* kata sandi dan menyimpan pengguna dengan status aktif. 7. Sistem menampilkan pesan sukses |
| Output | Akun baru di daftar pengguna |
| Postcondition | Pengguna dapat login (bila aktif) |
| Alternatif/Exception | 3a. Ubah: admin memilih pengguna → mengubah nama/peran/status aktif atau mengisi kata sandi baru (reset) → Simpan; kata sandi di-*hash* hanya bila diisi. 3b. Pengguna yang sedang login mengubah username sendiri → sistem login ulang dengan username baru. 5a. Validasi gagal → pesan galat. Akun tidak dapat dihapus |

### UC-03 Mengelola Kategori Alat (KF-03)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-03 Mengelola Kategori Alat |
| Aktor | Admin |
| Tujuan | Mengelompokkan alat dan template form (X-Ray, ETD, HHMD, WTMD) |
| Precondition | Admin login; modal "Kelola Kategori" dibuka dari halaman Alat atau Form |
| Input | Nama kategori; kategori tujuan saat hapus |
| Alur Utama | 1. Admin membuka Kelola Kategori. 2. Sistem menampilkan daftar kategori beserta jumlah alat dan form yang memakainya. 3. Admin memilih Tambah dan mengisi nama. 4. Sistem memvalidasi nama. 5. Sistem menyimpan kategori. 6. Sistem menampilkan kategori terbaru |
| Output | Daftar kategori terbarui |
| Postcondition | Kategori dapat dipilih pada alat dan template form |
| Alternatif/Exception | 3a. Ubah: admin mengganti nama kategori → langkah 4–6. 3b. Hapus: bila kategori masih dipakai alat/form, admin wajib memilih kategori tujuan; sistem memindahkan semua alat dan template form ke kategori tujuan, lalu menghapus kategori dalam satu transaksi. 3c. Hapus tanpa kategori tujuan padahal masih dipakai → ditolak dengan pesan galat. 4a. Validasi gagal → pesan galat |

### UC-04 Mengelola Alat & Mengunduh QR (KF-04)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-04 Mengelola Alat & Mengunduh QR |
| Aktor | Admin |
| Tujuan | Menyediakan data alat sebagai objek pemeriksaan dan kode QR untuk ditempel di alat |
| Precondition | Admin login; minimal satu kategori alat ada |
| Input | ID alat, kategori, model, lokasi, deskripsi; kata kunci dan filter kategori/status |
| Alur Utama | 1. Admin membuka menu Alat. 2. Sistem menampilkan daftar alat (cari, filter kategori/status, pagination). 3. Admin memilih Tambah dan mengisi data. 4. Admin menekan Simpan. 5. Sistem memvalidasi (ID unik, `alpha_dash`, ≤ 20 karakter, kategori ada). 6. Sistem menyimpan alat dengan status awal `bagus`. 7. Sistem membuka halaman detail alat dengan pesan sukses |
| Output | Alat baru di daftar |
| Postcondition | Alat tersimpan dan dapat dipasangi form serta diunduh QR-nya |
| Alternatif/Exception | 3a. Ubah: admin memilih alat → ubah data → simpan. 3b. Hapus: konfirmasi → sistem melepas form terpasang (riwayat `tertunda` dihapus, riwayat terisi tetap ada sebagai arsip) lalu menghapus alat dalam satu transaksi. 3c. Unduh QR: admin membuka detail alat → sistem menampilkan QR dari ID alat → admin menekan Unduh → browser menyimpan file JPG. 5a. Validasi gagal → pesan galat |

### UC-05 Mengelola Template Form & Poin Uji (KF-05)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-05 Mengelola Template Form & Poin Uji |
| Aktor | Admin |
| Tujuan | Menyusun isi checklist (form dan poin uji) tiap kategori alat tanpa mengubah kode |
| Precondition | Admin login; minimal satu kategori alat ada |
| Input | Nama form, kategori, gambar panduan (PNG/JPG ≤ 5 MB, opsional); nama poin uji |
| Alur Utama | 1. Admin membuka menu Form. 2. Sistem menampilkan daftar template (filter kategori, jumlah tugas dan alat). 3. Admin memilih Tambah, mengisi nama, kategori, dan gambar. 4. Sistem memvalidasi isian. 5. Sistem menyimpan gambar ke penyimpanan publik dan menyimpan template. 6. Sistem membuka halaman Tugas template tersebut. 7. Admin menambah poin uji (nama) dan menyimpan. 8. Sistem memvalidasi dan menyimpan poin uji di bawah template |
| Output | Template form beserta poin ujinya |
| Postcondition | Template dapat dipasang ke alat sekategori (UC-06) |
| Alternatif/Exception | 3a. Ubah template: ganti nama/kategori, ganti atau hapus gambar. 7a. Ubah/hapus poin uji. 3b. Hapus template: sistem melepasnya dari semua alat, menghapus poin uji dan gambar yang tidak dipakai template lain, dalam satu transaksi; riwayat terisi tetap ada. 4a/8a. Validasi gagal → pesan galat |

### UC-06 Memasang Form ke Alat (KF-06)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-06 Memasang Form ke Alat |
| Aktor | Admin |
| Tujuan | Menentukan form yang harus diperiksa pada setiap alat |
| Precondition | Admin login; alat dan template form sekategori sudah ada |
| Input | Alat; satu atau lebih template form |
| Alur Utama | 1. Admin membuka detail alat lalu Kelola Form. 2. Sistem menampilkan form terpasang dan template sekategori yang belum terpasang. 3. Admin memilih Tambah Form, mencentang template, lalu Simpan. 4. Sistem memastikan template sekategori dan belum terpasang pada alat itu. 5. Sistem menyimpan baris `form_alat` untuk tiap template. 6. Sistem menampilkan pesan sukses |
| Output | Daftar form pada alat terbarui |
| Postcondition | Form masuk daftar pemeriksaan harian berikutnya (UC-07) dan dapat dipilih petugas |
| Alternatif/Exception | 3a. Lihat tugas: admin membuka form terpasang → sistem menampilkan poin uji (hanya baca). 3b. Lepas form: sistem menolak bila form sudah memiliki riwayat terisi; bila belum, sistem menghapus `form_alat` beserta riwayat `tertunda`. 4a. Beda kategori / sudah terpasang → ditolak dengan pesan galat |

### UC-07 Membuat Daftar Pemeriksaan Harian (KF-07)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-07 Membuat Daftar Pemeriksaan Harian |
| Aktor | Penjadwal Sistem (aktor waktu) |
| Tujuan | Membuat daftar pemeriksaan yang harus dikerjakan hari itu sehingga pemeriksaan terlewat terlihat |
| Precondition | Laravel Scheduler aktif (cron) |
| Input | Waktu 00.00 WITA |
| Alur Utama | 1. Penjadwal menjalankan `riwayat-pengecekan:generate` (`withoutOverlapping`, `onOneServer`). 2. Sistem mencatat log "dimulai". 3. Sistem mengambil semua `form_alat` yang masih terpasang per 500 baris. 4. Sistem menyisipkan satu `riwayat_pengecekan` berstatus `tertunda` untuk setiap form. 5. Sistem mencatat jumlah dan durasi ke log dan menyelesaikan perintah dengan status sukses |
| Output | Baris `riwayat_pengecekan` berstatus `tertunda` |
| Postcondition | Daftar tugas hari ini tersedia dan terhitung di Dasbor (UC-12) |
| Alternatif/Exception | 4a. Terjadi galat → dicatat ke log, dilaporkan, perintah mengembalikan status gagal. Di lingkungan lokal, jadwal berjalan tiap 10 detik untuk uji |

### UC-08 Melakukan Pemeriksaan Alat (KF-08)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-08 Melakukan Pemeriksaan Alat (termasuk UC-08a Memindai QR Alat dan UC-08b Memilih Bagian Form) |
| Aktor | Petugas |
| Tujuan | Mencatat hasil pemeriksaan satu form pada satu alat, dari scan QR sampai status alat terbarui |
| Precondition | Petugas login; QR tertempel di alat; izin kamera diberikan; alat memiliki form terpasang |
| Input | Gambar QR, pilihan form (khusus X-Ray), jawaban setiap poin uji (Terpenuhi/Tidak), catatan (opsional, ≤ 1000 karakter) |
| Alur Utama | 1. Petugas membuka menu Scan. 2. *(UC-08a)* Kamera membaca QR, sistem mengambil ID alat (ID polos atau segmen terakhir URL). 3. Sistem mencari alat beserta form terpasang. 4. Bila alat bukan X-Ray, sistem langsung membuka form pertama. 5. Sistem menampilkan nama alat, gambar panduan, dan daftar poin uji. 6. Petugas menjawab setiap poin, menambah catatan bila perlu, lalu menekan Simpan. 7. Sistem memvalidasi semua poin terjawab. 8. Sistem menentukan status hasil (`kurang_bagus` bila ada satu "Tidak", selain itu `bagus`). 9. Dalam satu transaksi, sistem memperbarui riwayat `tertunda` terbaru (atau membuat baru), mengisi petugas dan waktu, lalu memperbarui status alat (X-Ray: gabungan hasil terakhir semua bagian). 10. Sistem menjalankan UC-09 Mengarsipkan Hasil Pemeriksaan. 11. Sistem menampilkan pesan sukses dan kembali ke Beranda (X-Ray: kembali ke pilihan bagian) |
| Output | Riwayat tersimpan, status alat terbarui, pesan sukses |
| Postcondition | Riwayat tidak lagi `tertunda`; muncul di riwayat admin (UC-11), riwayat petugas (UC-10), dan dasbor (UC-12) |
| Alternatif/Exception | 3a. Alat tidak ditemukan → kembali ke Scan dengan pesan. 3b. Alat belum punya form → kembali ke Scan dengan pesan. 4a. *(UC-08b)* Alat X-Ray → sistem menampilkan daftar form beserta tanda "Selesai", petugas memilih satu form, lanjut ke langkah 5; setelah simpan kembali ke pilihan form. 7a. Ada poin kosong → kembali ke form dengan pesan "Semua poin pengecekan wajib diisi." |

### UC-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) (KF-09)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) |
| Aktor | Google Drive (sekunder); dipicu otomatis dari UC-08 oleh Petugas |
| Tujuan | Mengganti arsip kertas dengan dokumen PDF yang tersimpan di server dan Google Drive |
| Precondition | Checklist sudah tersimpan (UC-08 langkah 9 berhasil); kredensial Google Drive terpasang |
| Input | Riwayat yang baru tersimpan, alat, template form, poin uji, jawaban, catatan, petugas |
| Alur Utama | 1. Sistem mengambil lokasi gambar panduan (bila ada). 2. Sistem membuat PDF A4 dari tampilan `pdf-hasil-pengecekan` (DomPDF) berisi kode laporan, data alat, petugas, waktu, tabel jawaban, dan catatan. 3. Sistem menamai file `Y-m-d_H-i_{id_alat}_{kode}.pdf`. 4. Sistem menyimpan salinan di `storage/app/public/laporan-pdf`. 5. Sistem mengunggah PDF ke folder Google Drive melalui `GoogleDriveService`. 6. Google Drive menyimpan file dan mengembalikan tautannya |
| Output | File PDF di server dan di Google Drive |
| Postcondition | Hasil pemeriksaan terdokumentasi; data di basis data tidak terpengaruh oleh hasil unggah |
| Alternatif/Exception | 5a. Unggah gagal (kredensial salah, koneksi putus) → galat dicatat ke log, salinan lokal dan data riwayat tetap tersimpan |

### UC-10 Melihat Riwayat Pemeriksaan Pribadi (KF-10)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-10 Melihat Riwayat Pemeriksaan Pribadi |
| Aktor | Petugas |
| Tujuan | Memastikan pemeriksaan yang dikerjakan sendiri sudah tercatat |
| Precondition | Petugas login |
| Input | Filter Hari ini / Semua |
| Alur Utama | 1. Petugas membuka Beranda. 2. Sistem mengambil riwayat milik petugas yang login dengan status selain `tertunda` (filter bawaan: hari ini). 3. Sistem menampilkan kartu riwayat (alat, form, status, waktu), terbaru di atas. 4. Petugas membuka detail untuk melihat catatan |
| Output | Daftar riwayat pribadi |
| Postcondition | — (hanya baca) |
| Alternatif/Exception | 1a. Petugas memilih filter Semua → sistem menampilkan seluruh riwayat miliknya. 2a. Belum ada riwayat → tampil keadaan kosong |

### UC-11 Melihat Riwayat Pengecekan (KF-11)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-11 Melihat Riwayat Pengecekan |
| Aktor | Admin |
| Tujuan | Menelusuri hasil pemeriksaan semua alat dan petugas |
| Precondition | Admin login |
| Input | Kata kunci, kategori, status, halaman |
| Alur Utama | 1. Admin membuka menu Riwayat. 2. Sistem menampilkan riwayat terbaru (25 per halaman). 3. Admin mengetik kata kunci atau memilih filter kategori dan status. 4. Sistem menjalankan pencarian dan filter. 5. Sistem menampilkan tabel riwayat dengan badge status. 6. Admin membuka modal detail (kode CHK-YYYYMMDD-NNN, alat, form, petugas, waktu, status, catatan) |
| Output | Tabel riwayat dan modal detail |
| Postcondition | — (hanya baca; riwayat tidak dapat diubah atau dihapus dari UI) |
| Alternatif/Exception | 4a. Tidak ada hasil → keadaan kosong. Riwayat yang alat/form/petugasnya sudah dihapus tetap tampil dengan "-" |

### UC-12 Melihat Dasbor (KF-12)
| Item | Isi |
| --- | --- |
| Nama Use Case | UC-12 Melihat Dasbor |
| Aktor | Admin |
| Tujuan | Melihat ringkasan kondisi alat dan progres pemeriksaan dalam satu tampilan |
| Precondition | Admin login |
| Input | Periode 7 atau 30 hari |
| Alur Utama | 1. Admin membuka Dasbor (periode bawaan 7 hari). 2. Sistem menghitung jumlah alat per status. 3. Sistem menghitung progres form hari ini (tertunda, bagus, kurang bagus). 4. Sistem menghitung jumlah form terisi per hari selama periode. 5. Sistem mengambil lima pengguna aktif. 6. Sistem menampilkan donat status alat, donat progres hari ini, grafik garis, dan daftar pengguna aktif |
| Output | Kartu dan grafik ringkasan |
| Postcondition | — (hanya baca) |
| Alternatif/Exception | 1a. Admin memilih periode 30 hari → langkah 4 dihitung ulang untuk 30 hari |

---

## 4.4 Activity Diagram

### Yang diminta format
Initial node, aktivitas pengguna & sistem, decision, perulangan bila ada, final node, swimlane bila perlu.
**Harus berasal dari Use Case Description** dan menggambarkan alur yang sama. Satu activity diagram untuk setiap
use case: AD-01 … AD-12 (Gambar 4.4 … 4.15).

### AD-01 Login & Logout — Gambar 4.4 (UC-01)
```mermaid
flowchart TB
  subgraph P["Pengguna"]
    a0(["Mulai"])
    a1["Buka halaman login"]
    a2["Isi username & kata sandi, klik Masuk"]
    a3["Gunakan sistem, lalu klik Keluar"]
  end
  subgraph S["Sistem"]
    b1{"Isian lengkap?"}
    b2["Tampilkan pesan wajib diisi"]
    b3["Cari pengguna aktif & cocokkan kata sandi"]
    b4{"Valid?"}
    b5["Tampilkan pesan galat seragam"]
    b6["Buat sesi & regenerasi sesi"]
    b7{"Peran admin?"}
    b8["Tampilkan Dasbor"]
    b9["Tampilkan Beranda Petugas"]
    b10["Hapus sesi & regenerasi token"]
    b11["Tampilkan halaman login"]
    z(["Selesai"])
  end
  a0 --> a1
  a1 --> a2
  a2 --> b1
  b1 -->|"Tidak"| b2
  b2 --> z
  b1 -->|"Ya"| b3
  b3 --> b4
  b4 -->|"Tidak"| b5
  b5 --> z
  b4 -->|"Ya"| b6
  b6 --> b7
  b7 -->|"Ya"| b8
  b7 -->|"Tidak"| b9
  b8 --> a3
  b9 --> a3
  a3 --> b10
  b10 --> b11
  b11 --> z
```

### AD-02 Mengelola Pengguna — Gambar 4.5 (UC-02)
```mermaid
flowchart TB
  subgraph A["Admin"]
    a0(["Mulai"])
    a1["Buka menu Pengguna"]
    a2{"Aksi?"}
    a3["Isi username, nama, peran, kata sandi"]
    a4["Ubah nama/peran/status aktif atau isi kata sandi baru"]
    a5["Klik Simpan"]
  end
  subgraph S["Sistem"]
    s1["Tampilkan daftar pengguna (cari, pagination)"]
    s2{"Data valid?"}
    s3["Tampilkan pesan galat"]
    s4["Hash kata sandi (bila diisi)"]
    s5["Simpan pengguna baru / perubahan"]
    s6["Tampilkan pesan sukses"]
    z(["Selesai"])
  end
  a0 --> a1
  a1 --> s1
  s1 --> a2
  a2 -->|"Tambah"| a3
  a2 -->|"Ubah"| a4
  a3 --> a5
  a4 --> a5
  a5 --> s2
  s2 -->|"Tidak"| s3
  s3 --> z
  s2 -->|"Ya"| s4
  s4 --> s5
  s5 --> s6
  s6 --> z
```

### AD-03 Mengelola Kategori Alat — Gambar 4.6 (UC-03)
```mermaid
flowchart TB
  subgraph A["Admin"]
    a0(["Mulai"])
    a1["Buka Kelola Kategori"]
    a2{"Aksi?"}
    a3["Isi nama kategori, klik Simpan"]
    a4["Pilih kategori yang dihapus"]
    a5["Pilih kategori tujuan"]
  end
  subgraph S["Sistem"]
    s1["Tampilkan kategori + jumlah alat/form yang memakai"]
    s2{"Nama valid?"}
    s3["Tampilkan pesan galat"]
    s4["Simpan kategori"]
    s5{"Masih dipakai alat/form?"}
    s6{"Kategori tujuan valid?"}
    s7["Pindahkan alat & template form ke kategori tujuan"]
    s8["Hapus kategori"]
    s9["Tampilkan daftar kategori terbaru"]
    z(["Selesai"])
  end
  a0 --> a1
  a1 --> s1
  s1 --> a2
  a2 -->|"Tambah / Ubah"| a3
  a3 --> s2
  s2 -->|"Tidak"| s3
  s3 --> z
  s2 -->|"Ya"| s4
  s4 --> s9
  a2 -->|"Hapus"| a4
  a4 --> s5
  s5 -->|"Ya"| a5
  a5 --> s6
  s6 -->|"Tidak"| s3
  s6 -->|"Ya"| s7
  s7 --> s8
  s5 -->|"Tidak"| s8
  s8 --> s9
  s9 --> z
```

### AD-04 Mengelola Alat & Mengunduh QR — Gambar 4.7 (UC-04)
```mermaid
flowchart TB
  subgraph A["Admin"]
    a0(["Mulai"])
    a1["Buka menu Alat"]
    a2{"Aksi?"}
    a3["Isi ID, kategori, model, lokasi, deskripsi, klik Simpan"]
    a4["Konfirmasi hapus"]
    a5["Buka detail alat"]
    a6["Klik Unduh QR"]
  end
  subgraph S["Sistem"]
    s1["Tampilkan daftar alat (cari, filter, pagination)"]
    s2{"Data valid?"}
    s3["Tampilkan pesan galat"]
    s4["Simpan alat (status awal bagus untuk alat baru)"]
    s5["Buka detail alat + pesan sukses"]
    s6["Lepas form terpasang (hapus riwayat tertunda)"]
    s7["Hapus alat (riwayat terisi tetap ada)"]
    s8["Tampilkan daftar alat + pesan sukses"]
    s9["Tampilkan QR dari ID alat"]
    s10["Simpan QR sebagai file JPG"]
    z(["Selesai"])
  end
  a0 --> a1
  a1 --> s1
  s1 --> a2
  a2 -->|"Tambah / Ubah"| a3
  a3 --> s2
  s2 -->|"Tidak"| s3
  s3 --> z
  s2 -->|"Ya"| s4
  s4 --> s5
  s5 --> z
  a2 -->|"Hapus"| a4
  a4 --> s6
  s6 --> s7
  s7 --> s8
  s8 --> z
  a2 -->|"Unduh QR"| a5
  a5 --> s9
  s9 --> a6
  a6 --> s10
  s10 --> z
```

### AD-05 Mengelola Template Form & Poin Uji — Gambar 4.8 (UC-05)
```mermaid
flowchart TB
  subgraph A["Admin"]
    a0(["Mulai"])
    a1["Buka menu Form"]
    a2{"Aksi?"}
    a3["Isi nama, kategori, gambar panduan, klik Simpan"]
    a4["Tambah / ubah / hapus poin uji, klik Simpan"]
    a5{"Masih ada poin diubah?"}
    a6["Konfirmasi hapus template"]
  end
  subgraph S["Sistem"]
    s1["Tampilkan daftar template (filter kategori)"]
    s2{"Data valid?"}
    s3["Tampilkan pesan galat"]
    s4["Simpan gambar ke penyimpanan publik"]
    s5["Simpan template"]
    s6["Buka halaman Tugas template"]
    s7{"Nama poin valid?"}
    s8["Simpan poin uji di bawah template"]
    s9["Tampilkan pesan galat poin uji"]
    s10["Lepas template dari semua alat"]
    s11["Hapus poin uji & template"]
    s12["Hapus gambar bila tidak dipakai template lain"]
    s13["Tampilkan pesan sukses"]
    z(["Selesai"])
  end
  a0 --> a1
  a1 --> s1
  s1 --> a2
  a2 -->|"Tambah / Ubah template"| a3
  a3 --> s2
  s2 -->|"Tidak"| s3
  s3 --> z
  s2 -->|"Ya"| s4
  s4 --> s5
  s5 --> s6
  s6 --> a4
  a4 --> s7
  s7 -->|"Ya"| s8
  s7 -->|"Tidak"| s9
  s8 --> a5
  s9 --> a5
  a5 -->|"Ya"| a4
  a5 -->|"Tidak"| s13
  a2 -->|"Hapus template"| a6
  a6 --> s10
  s10 --> s11
  s11 --> s12
  s12 --> s13
  s13 --> z
```

### AD-06 Memasang Form ke Alat — Gambar 4.9 (UC-06)
```mermaid
flowchart TB
  subgraph A["Admin"]
    a0(["Mulai"])
    a1["Buka detail alat, pilih Kelola Form"]
    a2{"Aksi?"}
    a3["Centang satu atau lebih template, klik Simpan"]
    a4["Pilih form terpasang, klik Lepas"]
  end
  subgraph S["Sistem"]
    s1["Tampilkan form terpasang + template sekategori yang tersedia"]
    s2{"Sekategori & belum terpasang?"}
    s3["Tampilkan pesan galat"]
    s4["Simpan form_alat untuk tiap template"]
    s5{"Sudah punya riwayat terisi?"}
    s6["Tolak dengan pesan galat"]
    s7["Hapus form_alat beserta riwayat tertunda"]
    s8["Tampilkan daftar form pada alat + pesan sukses"]
    z(["Selesai"])
  end
  a0 --> a1
  a1 --> s1
  s1 --> a2
  a2 -->|"Pasang"| a3
  a3 --> s2
  s2 -->|"Tidak"| s3
  s3 --> z
  s2 -->|"Ya"| s4
  s4 --> s8
  a2 -->|"Lepas"| a4
  a4 --> s5
  s5 -->|"Ya"| s6
  s6 --> z
  s5 -->|"Tidak"| s7
  s7 --> s8
  s8 --> z
```

### AD-07 Membuat Daftar Pemeriksaan Harian — Gambar 4.10 (UC-07)
```mermaid
flowchart TB
  subgraph J["Penjadwal Sistem"]
    j0(["Mulai"])
    j1["Pukul 00.00 WITA jalankan riwayat-pengecekan:generate"]
  end
  subgraph S["Sistem"]
    s1["Catat log dimulai"]
    s2["Ambil form_alat terpasang (per 500)"]
    s3["Sisipkan riwayat berstatus tertunda untuk setiap form"]
    s4{"Masih ada batch?"}
    s5{"Terjadi galat?"}
    s6["Catat galat ke log, status gagal"]
    s7["Catat jumlah & durasi ke log, status sukses"]
    z(["Selesai"])
  end
  j0 --> j1
  j1 --> s1
  s1 --> s2
  s2 --> s3
  s3 --> s4
  s4 -->|"Ya"| s2
  s4 -->|"Tidak"| s5
  s5 -->|"Ya"| s6
  s5 -->|"Tidak"| s7
  s6 --> z
  s7 --> z
```

### AD-08 Melakukan Pemeriksaan Alat — Gambar 4.11 (UC-08)
```mermaid
flowchart TB
  subgraph P["Petugas"]
    p0(["Mulai"])
    p1["Buka menu Scan"]
    p2["Arahkan kamera ke QR alat (UC-08a)"]
    p3["Pilih form"]
    p4["Jawab poin uji (Terpenuhi/Tidak)"]
    p5{"Masih ada poin?"}
    p6["Isi catatan (opsional)"]
    p7["Klik Simpan"]
  end
  subgraph S["Sistem"]
    s1["Ambil ID alat dari QR"]
    s2["Cari alat beserta form terpasang"]
    s3{"Alat ada & punya form?"}
    s4["Kembali ke Scan dengan pesan galat"]
    s5{"Kategori X-Ray?"}
    s6["Tampilkan pilihan form + tanda Selesai (UC-08b)"]
    s7["Buka form pertama alat"]
    s8["Tampilkan gambar panduan & poin uji"]
    s9{"Semua poin terjawab?"}
    s10["Kembali ke form dengan pesan wajib"]
    s11["Tentukan status hasil"]
    s12["Perbarui riwayat tertunda / buat baru"]
    s13["Perbarui status alat"]
    s14["Jalankan UC-09 Mengarsipkan Hasil Pemeriksaan"]
    s15["Tampilkan pesan sukses"]
    z(["Selesai"])
  end
  p0 --> p1
  p1 --> p2
  p2 --> s1
  s1 --> s2
  s2 --> s3
  s3 -->|"Tidak"| s4
  s4 --> z
  s3 -->|"Ya"| s5
  s5 -->|"Ya"| s6
  s6 --> p3
  p3 --> s8
  s5 -->|"Tidak"| s7
  s7 --> s8
  s8 --> p4
  p4 --> p5
  p5 -->|"Ya"| p4
  p5 -->|"Tidak"| p6
  p6 --> p7
  p7 --> s9
  s9 -->|"Tidak"| s10
  s10 --> z
  s9 -->|"Ya"| s11
  s11 --> s12
  s12 --> s13
  s13 --> s14
  s14 --> s15
  s15 --> z
```

### AD-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) — Gambar 4.12 (UC-09)
```mermaid
flowchart TB
  subgraph S["Sistem"]
    s0(["Mulai: dipicu setelah checklist tersimpan (UC-08)"])
    s1["Ambil lokasi gambar panduan"]
    s2["Buat PDF A4 dari tampilan hasil pemeriksaan"]
    s3["Tentukan nama file"]
    s4["Simpan salinan di storage/app/public/laporan-pdf"]
    s5["Unggah PDF lewat GoogleDriveService"]
    s6{"Unggah berhasil?"}
    s7["Terima tautan file"]
    s8["Catat galat ke log (data tetap tersimpan)"]
    z(["Selesai"])
  end
  subgraph G["Google Drive"]
    g1["Simpan file di folder tujuan"]
  end
  s0 --> s1
  s1 --> s2
  s2 --> s3
  s3 --> s4
  s4 --> s5
  s5 --> g1
  g1 --> s6
  s6 -->|"Ya"| s7
  s6 -->|"Tidak"| s8
  s7 --> z
  s8 --> z
```

### AD-10 Melihat Riwayat Pemeriksaan Pribadi — Gambar 4.13 (UC-10)
```mermaid
flowchart TB
  subgraph P["Petugas"]
    p0(["Mulai"])
    p1["Buka Beranda"]
    p2{"Ganti filter ke Semua?"}
    p3["Buka detail untuk melihat catatan"]
    z(["Selesai"])
  end
  subgraph S["Sistem"]
    s1["Ambil riwayat milik petugas (status bukan tertunda)"]
    s2["Terapkan filter (bawaan: hari ini)"]
    s3["Tampilkan kartu riwayat, terbaru di atas"]
    s4["Tampilkan seluruh riwayat milik petugas"]
  end
  p0 --> p1
  p1 --> s1
  s1 --> s2
  s2 --> s3
  s3 --> p2
  p2 -->|"Ya"| s4
  s4 --> p3
  p2 -->|"Tidak"| p3
  p3 --> z
```

### AD-11 Melihat Riwayat Pengecekan — Gambar 4.14 (UC-11)
```mermaid
flowchart TB
  subgraph A["Admin"]
    a0(["Mulai"])
    a1["Buka menu Riwayat"]
    a2["Ketik kata kunci / pilih filter kategori & status"]
    a3["Buka modal detail"]
    z(["Selesai"])
  end
  subgraph S["Sistem"]
    s1["Tampilkan riwayat terbaru (25 per halaman)"]
    s2["Cari & filter riwayat"]
    s3["Tampilkan tabel riwayat + badge status"]
    s4["Tampilkan kode, alat, form, petugas, waktu, status, catatan"]
  end
  a0 --> a1
  a1 --> s1
  s1 --> a2
  a2 --> s2
  s2 --> s3
  s3 --> a3
  a3 --> s4
  s4 --> z
```

### AD-12 Melihat Dasbor — Gambar 4.15 (UC-12)
```mermaid
flowchart TB
  subgraph A["Admin"]
    a0(["Mulai"])
    a1["Buka Dasbor"]
    a2["Pilih periode 7 / 30 hari"]
    z(["Selesai"])
  end
  subgraph S["Sistem"]
    s1["Hitung jumlah alat per status"]
    s2["Hitung progres form hari ini"]
    s3["Hitung form terisi per hari (periode)"]
    s4["Ambil pengguna aktif (maks. 5)"]
    s5["Tampilkan donat, grafik garis, daftar pengguna"]
  end
  a0 --> a1
  a1 --> a2
  a2 --> s1
  s1 --> s2
  s2 --> s3
  s3 --> s4
  s4 --> s5
  s5 --> z
```

---

## 4.5 Sequence Diagram

### Yang diminta format
Actor, lifeline/object, message, urutan proses, return message. **Konsisten dengan Activity Diagram dan Use Case
Description.** Lifeline memakai nama komponen nyata: View (Blade), Controller, FormRequest, Model, Service, Database.
Satu sequence diagram untuk setiap use case: SD-01 … SD-12 (Gambar 4.16 … 4.27). Nama method sama dengan kode
di `app/`.

### SD-01 Login & Logout — Gambar 4.16 (UC-01)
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

### SD-02 Mengelola Pengguna — Gambar 4.17 (UC-02)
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

### SD-03 Mengelola Kategori Alat — Gambar 4.18 (UC-03)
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

### SD-04 Mengelola Alat & Mengunduh QR — Gambar 4.19 (UC-04)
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

### SD-05 Mengelola Template Form & Poin Uji — Gambar 4.20 (UC-05)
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
(Ubah template dan ubah/hapus poin uji mengikuti pola yang sama dengan `PUT`/`DELETE`.)

### SD-06 Memasang Form ke Alat — Gambar 4.21 (UC-06)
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
    C->>F: punyaRiwayatTercatat()
    F->>DB: EXISTS riwayat tercatat
    DB-->>F: true / false
    alt sudah punya riwayat terisi
      C-->>A: redirect + pesan galat
    else belum punya riwayat
      C->>F: hapusBesertaRiwayatTertunda()
      F->>DB: DELETE riwayat tertunda, DELETE form_alat (satu transaksi)
      C-->>A: redirect + pesan sukses
    end
  end
```

### SD-07 Membuat Daftar Pemeriksaan Harian — Gambar 4.22 (UC-07)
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

### SD-08 Melakukan Pemeriksaan Alat — Gambar 4.23 (UC-08)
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
  S->>C: GET /petugas/cek/{kode_alat}
  C->>A: with(kategoriAlat, formAlat.templateForm)->find(kode)
  A->>DB: SELECT alat, form_alat, template_form
  DB-->>A: data
  A-->>C: alat / null
  alt alat tidak ada atau belum punya form
    C-->>P: redirect Scan + pesan galat
  else alat ditemukan
    alt kategori X-Ray
      C-->>P: view pilih-bagian (daftar form + tanda Selesai)
      P->>C: pilih form
    else kategori lain
      C-->>P: redirect ke form pertama
    end
    P->>C: GET /petugas/form/{formAlat} (tampilForm)
    C->>F: masihTerpasang(), load alat.kategoriAlat, templateForm.tugas
    C-->>P: view form-pengecekan (gambar panduan + poin uji)
    P->>C: POST /petugas/form/{formAlat} (jawaban, catatan)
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
      alt alat X-Ray
        C->>C: sinkronkanStatusXray(id_alat)
      else kategori lain
        C->>A: update(status bagus / perlu_perbaikan)
      end
      A->>DB: UPDATE alat
      C->>DB: COMMIT
      Note over C: include UC-09 → SD-09 Mengarsipkan Hasil Pemeriksaan
      C-->>P: redirect (X-Ray: Pilih Bagian, lainnya: Beranda) + pesan sukses
    end
  end
```

### SD-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) — Gambar 4.24 (UC-09)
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

### SD-10 Melihat Riwayat Pemeriksaan Pribadi — Gambar 4.25 (UC-10)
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
  opt filter bukan semua
    C->>R: whereDate(dicek_pada, hari ini)
  end
  R->>DB: SELECT riwayat_pengecekan ORDER BY dicek_pada DESC, id DESC
  DB-->>R: data
  R-->>C: riwayatPengecekan
  C-->>V: view petugas.beranda
  V-->>P: kartu riwayat (detail catatan bisa dibuka)
```

### SD-11 Melihat Riwayat Pengecekan — Gambar 4.26 (UC-11)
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
  V-->>A: modal detail (kode(), alat, form, petugas, waktu, status, catatan)
```

### SD-12 Melihat Dasbor — Gambar 4.27 (UC-12)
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

---

## 4.6 Class Diagram

### Yang diminta format
Nama class, atribut, method (bila perlu), relasi, multiplicity, generalization bila ada. **Konsisten dengan KF,
Use Case, Activity, Sequence, dan ERD.** Jangan hanya menyalin tabel database — tampilkan juga operasi.

Class diagram disusun dari kode di `app/` dalam tiga gambar agar terbaca:

| Gambar | Isi | Sumber kode |
| --- | --- | --- |
| 4.28 | Class entitas (domain) dan relasinya | `app/Models/*` |
| 4.29 | Class kontrol, penjadwal, dan layanan | `app/Http/Controllers/*`, `app/Console/Commands/*`, `app/Services/*` |
| 4.30 | Class validasi (FormRequest) | `app/Http/Requests/*` |

Atribut entitas memakai nama kolom tabel (termasuk kolom FK seperti `id_kategori_alat`) sehingga sama dengan ERD di BAB V.
Class `User` bawaan Laravel tidak dipakai sistem dan tidak digambar. Konstanta (`DAFTAR_STATUS`, `DAFTAR_PERAN`,
`JUMLAH_PER_HALAMAN`, `UKURAN_CHUNK`) dan scope (`terpasang`, `tercatat`) dijelaskan di tabel setelah diagram.

### Gambar 4.28 — Class Entitas (Model)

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

Penjelasan yang perlu ditulis:
- Semua entitas adalah model Eloquent (`Illuminate\Database\Eloquent\Model`); `Pengguna` turunan `Authenticatable`
  agar dapat dipakai untuk login.
- `FormAlat` adalah kelas asosiasi Alat ↔ TemplateForm (banyak-ke-banyak), sekaligus induk tugas harian
  (`RiwayatPengecekan`). Pasangan (`id_alat`, `id_template_form`) unik.
- Multiplicity `0..1` pada sisi induk `Alat`, `TemplateForm`, `FormAlat`, dan `Pengguna` mengikuti FK yang boleh
  kosong (`nullOnDelete`): riwayat tetap ada walau alat, form, atau pengguna dihapus. Ini sama dengan `|o--o{` di ERD.
- `Tugas` adalah komposisi dari `TemplateForm` (kolom `id_template_form` tidak boleh kosong). Template baru boleh belum
  punya poin uji, sehingga multiplicity `0..*`.
- `Alat.riwayatPengecekan()` adalah relasi turunan melalui `FormAlat` (`HasManyThrough`), sehingga tidak digambar
  sebagai asosiasi tersendiri.
- Generalization: peran Admin/Petugas **tidak** dibuat subclass; cukup atribut `peran` di `Pengguna` (satu tabel).

| Class | Konstanta / scope | Fungsi |
| --- | --- | --- |
| `Alat` | `DAFTAR_STATUS` (`bagus`, `perlu_perbaikan`) | Label dan warna badge status alat |
| `Pengguna` | `DAFTAR_PERAN` (`admin`, `petugas`) | Daftar peran yang sah |
| `RiwayatPengecekan` | `DAFTAR_STATUS` (`bagus`, `kurang_bagus`, `tertunda`, `terlewati`); scope `tercatat` | Status riwayat; `tercatat` = status selain `tertunda` |
| `FormAlat` | scope `terpasang` | Baris yang `id_alat` dan `id_template_form`-nya belum kosong |

### Gambar 4.29 — Class Kontrol, Penjadwal, dan Layanan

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
    +cekAlat(kode_alat) Response
    +tampilForm(formAlat) View
    +simpanForm(request, formAlat, driveService) RedirectResponse
    -sinkronkanStatusXray(idAlat) void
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

Penjelasan yang perlu ditulis:
- Semua controller adalah turunan `Controller` (generalization); `JUMLAH_PER_HALAMAN` = 25 baris per halaman dipakai
  controller admin yang memakai pagination.
- Garis putus-putus `..>` adalah relasi *dependency*: controller memakai model, tidak menyimpannya sebagai atribut.
  Class entitas pada gambar ini sama dengan Gambar 4.28.
- `GenerateRiwayatPengecekanHarian` adalah turunan `Illuminate\Console\Command`, dipicu aktor Penjadwal Sistem
  (UC-07) lewat `routes/console.php`, bukan lewat HTTP.
- `GoogleDriveService` adalah satu-satunya class yang berhubungan dengan aktor Google Drive (UC-09); `Pdf` adalah
  facade pustaka DomPDF (`barryvdh/laravel-dompdf`).
- Kode QR (UC-04) dibuat oleh komponen Blade `resources/views/components/qr-code.blade.php` dengan pustaka
  `bacon/bacon-qr-code`, sehingga tidak menjadi class di `app/`. Pemindaian QR (UC-08a) dilakukan di browser oleh
  `html5-qrcode`, lalu diteruskan ke `PetugasController::cekAlat`.
- Autentikasi memakai guard bawaan Laravel (`Auth`) dan middleware `auth` pada rute petugas; belum ada middleware
  peran untuk rute admin (lihat catatan KNF-02 di BAB II).

### Gambar 4.30 — Class Validasi (FormRequest)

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

Penjelasan yang perlu ditulis: setiap class `*Request` mewarisi `FormRequest` dan hanya berisi aturan validasi
(`rules()`) dan pesan galat Bahasa Indonesia (`messages()`). Validasi login dan checklist petugas ditulis langsung di
`LoginController::login` dan `PetugasController::simpanForm` (tanpa FormRequest).

---

## 4.7 Keterlacakan Antar-Model (tabel penutup BAB IV)

Setiap baris adalah satu rantai penuh. Tidak ada KF tanpa use case, tidak ada diagram tanpa KF.

| KF | Use Case | Activity (Gambar) | Sequence (Gambar) | Class terlibat |
| --- | --- | --- | --- | --- |
| KF-01 Login & Logout | UC-01 | AD-01 (4.4) | SD-01 (4.16) | `LoginController`, `Pengguna` |
| KF-02 Mengelola Pengguna | UC-02 | AD-02 (4.5) | SD-02 (4.17) | `PenggunaController`, `StorePenggunaRequest`, `UpdatePenggunaRequest`, `Pengguna` |
| KF-03 Mengelola Kategori Alat | UC-03 | AD-03 (4.6) | SD-03 (4.18) | `KategoriAlatController`, `Store/Update/DestroyKategoriAlatRequest`, `KategoriAlat`, `Alat`, `TemplateForm` |
| KF-04 Mengelola Alat & Mengunduh QR | UC-04 | AD-04 (4.7) | SD-04 (4.19) | `AlatController`, `StoreAlatRequest`, `UpdateAlatRequest`, `Alat`, `KategoriAlat`, `FormAlat`, komponen `qr-code` |
| KF-05 Mengelola Template Form & Poin Uji | UC-05 | AD-05 (4.8) | SD-05 (4.20) | `TemplateFormController`, `TugasController`, `Store/UpdateTemplateFormRequest`, `Store/UpdateTugasRequest`, `TemplateForm`, `Tugas`, `KategoriAlat`, `FormAlat` |
| KF-06 Memasang Form ke Alat | UC-06 | AD-06 (4.9) | SD-06 (4.21) | `FormAlatController`, `StoreFormAlatRequest`, `FormAlat`, `Alat`, `TemplateForm` |
| KF-07 Membuat Daftar Pemeriksaan Harian | UC-07 | AD-07 (4.10) | SD-07 (4.22) | `GenerateRiwayatPengecekanHarian`, `FormAlat`, `RiwayatPengecekan` |
| KF-08 Melakukan Pemeriksaan Alat | UC-08 (+ UC-08a, UC-08b) | AD-08 (4.11) | SD-08 (4.23) | `PetugasController`, `Alat`, `KategoriAlat`, `FormAlat`, `TemplateForm`, `Tugas`, `RiwayatPengecekan`, `Pengguna` |
| KF-09 Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) | UC-09 | AD-09 (4.12) | SD-09 (4.24) | `PetugasController::simpanForm`, `Pdf` (DomPDF), `GoogleDriveService`, `RiwayatPengecekan`, `TemplateForm` |
| KF-10 Melihat Riwayat Pemeriksaan Pribadi | UC-10 | AD-10 (4.13) | SD-10 (4.25) | `PetugasController::beranda`, `RiwayatPengecekan`, `FormAlat`, `Alat`, `TemplateForm`, `Pengguna` |
| KF-11 Melihat Riwayat Pengecekan | UC-11 | AD-11 (4.14) | SD-11 (4.26) | `RiwayatPengecekanController`, `RiwayatPengecekan`, `FormAlat`, `Alat`, `TemplateForm`, `KategoriAlat` |
| KF-12 Melihat Dasbor | UC-12 | AD-12 (4.15) | SD-12 (4.27) | `DasborController`, `Alat`, `RiwayatPengecekan`, `Pengguna` |

Keterlacakan aktor:

| Aktor | Use case yang diikuti |
| --- | --- |
| Admin | UC-01, UC-02, UC-03, UC-04, UC-05, UC-06, UC-11, UC-12 |
| Petugas | UC-01, UC-08 (UC-08a, UC-08b), UC-10 |
| Penjadwal Sistem | UC-07 |
| Google Drive | UC-09 |

### Catatan konsistensi
- Nama use case, nama activity, dan judul sequence **sama persis** dengan nama KF.
- Atribut class sama dengan kolom ERD di BAB V (nama Bahasa Indonesia, mis. `dicek_pada`, bukan `checked_at`).
- Status di diagram: hasil = `bagus | kurang_bagus | tertunda` (sebut `terlewati` hanya sebagai nilai yang
  disiapkan, bukan proses); status alat = `bagus | perlu_perbaikan`.
- Jika ada perubahan kode pada controller/model, perbarui Gambar 4.28–4.30 dan tabel di atas bersama-sama.
