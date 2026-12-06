# BAB IV — Pemodelan Proses dan Sistem (Analisis Konteks)

> BAB IV **bukan kumpulan diagram terpisah**. Semua model berasal dari KF di BAB II dan saling konsisten:
>
> `Kebutuhan Fungsional → Use Case → Use Case Description → Activity → Sequence → Class Diagram`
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

Rubrik: UTS Flowmap 10%, Use Case & Description 15%, Activity & Sequence 10%, Class Diagram 15%; Tugas Pemodelan 20%.

> **Tentang kode diagram di file ini.** Diagram ditulis sebagai **Mermaid** atau **PlantUML** sebagai draf. Render di
> [mermaid.live](https://mermaid.live) / [plantuml.com](https://www.plantuml.com/plantuml) atau gambar ulang di
> draw.io / StarUML, lalu masukkan ke laporan sebagai gambar bernomor (Gambar 4.x).

---

## 4.1 System Flowchart/Flowmap

### Yang diminta format
Wajib dua flowmap: **sistem berjalan (as-is)** dan **sistem baru (to-be)**, sehingga terlihat kelemahan sistem lama
dan urgensi sistem baru. Simbol jelas, beri penjelasan singkat setelah gambar, fokus proses utama.

### 4.1.1 Flowmap Sistem Berjalan (As-Is)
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

### 4.1.2 Flowmap Sistem Baru (To-Be)
Swimlane: **Admin**, **Sistem**, **Petugas**.

```mermaid
flowchart TB
  subgraph Admin
    A1([Mulai]) --> A2[Kelola kategori, template form, & poin uji]
    A2 --> A3[Tambah alat & pasang form sekategori]
    A3 --> A4[Unduh & cetak QR, tempel di alat]
  end
  subgraph Sistem
    S1[00.00 WITA: buat riwayat 'tertunda' untuk setiap form terpasang]
    S2{Alat ditemukan & punya form?}
    S3{Kategori X-Ray?}
    S4{Semua poin dijawab?}
    S5[Simpan riwayat, perbarui status alat]
    S6[Buat PDF, simpan lokal, unggah ke Google Drive]
    S7[Perbarui dasbor & riwayat]
  end
  subgraph Petugas
    P1[Login] --> P2[Scan QR alat]
    P3[Pilih bagian: atas-bawah / samping]
    P4[Isi checklist Terpenuhi/Tidak + catatan]
    P5[Lihat riwayat pemeriksaan sendiri]
  end
  A4 --> S1
  S1 --> P1
  P2 --> S2
  S2 -- Tidak --> P2
  S2 -- Ya --> S3
  S3 -- Ya --> P3 --> P4
  S3 -- Tidak --> P4
  P4 --> S4
  S4 -- Tidak --> P4
  S4 -- Ya --> S5 --> S6 --> S7
  S6 --> P5
  S7 --> A5[Admin memantau dasbor & riwayat] --> A6([Selesai])
```

Penjelasan singkat yang perlu ditulis: identitas alat dibaca dari QR, semua poin wajib, pemeriksaan yang belum
dikerjakan terlihat sebagai `tertunda`, status alat langsung diperbarui, arsip berupa PDF di Google Drive, admin
melihat ringkasan tanpa rekap manual.

Tabel perbandingan (opsional, sangat membantu): lihat `md/rangkuman.md` bagian 6.3.

---

## 4.2 Use Case Diagram

### Yang diminta format
Semua aktor dari 1.3, use case dari KF BAB II, relasi aktor–use case, system boundary.

### Draf (PlantUML)

```plantuml
@startuml
left to right direction
actor Admin
actor Petugas
actor "Penjadwal\n(Waktu)" as Penjadwal
actor "Google Drive" as Drive <<sistem eksternal>>

rectangle "Sistem Monitoring Peralatan Keamanan Bandara" {
  usecase "UC-01 Login" as UC01
  usecase "UC-02 Logout" as UC02
  usecase "UC-03 Mengelola Pengguna" as UC03
  usecase "UC-04 Mengelola Kategori Alat" as UC04
  usecase "UC-05 Mengelola Alat" as UC05
  usecase "UC-06 Mengunduh QR Alat" as UC06
  usecase "UC-07 Mengelola Template Form" as UC07
  usecase "UC-08 Mengelola Tugas (Poin Uji)" as UC08
  usecase "UC-09 Memasang Form ke Alat" as UC09
  usecase "UC-10 Membuat Daftar Pemeriksaan Harian" as UC10
  usecase "UC-11 Memindai QR Alat" as UC11
  usecase "UC-12 Memilih Bagian X-Ray" as UC12
  usecase "UC-13 Mengisi Checklist Pemeriksaan" as UC13
  usecase "UC-14 Membuat & Mengarsipkan PDF" as UC14
  usecase "UC-15 Melihat Riwayat Pribadi" as UC15
  usecase "UC-16 Melihat Riwayat Pengecekan" as UC16
  usecase "UC-17 Melihat Dasbor" as UC17
}

Admin --> UC01
Admin --> UC02
Admin --> UC03
Admin --> UC04
Admin --> UC05
Admin --> UC07
Admin --> UC09
Admin --> UC16
Admin --> UC17
Petugas --> UC01
Petugas --> UC02
Petugas --> UC11
Petugas --> UC15
Penjadwal --> UC10
UC14 --> Drive

UC05 <.. UC06 : <<extend>>
UC07 <.. UC08 : <<extend>>
UC05 <.. UC04 : <<extend>>
UC11 <.. UC12 : <<extend>>\n[alat X-Ray]
UC11 ..> UC13 : <<include>>
UC13 ..> UC14 : <<include>>
@enduml
```

Catatan desain diagram:
- `UC-04` di-*extend* dari `UC-05`/`UC-07` karena di UI kategori dikelola langsung dari dropdown form alat/template.
- `UC-12` hanya terjadi untuk alat X-Ray → `<<extend>>` dengan kondisi.
- Apakah `<<include>>` ke `UC-01 Login` digambar pada setiap use case? Sebaiknya **tidak** (cukup precondition di
  deskripsi), agar diagram tidak penuh.
- Jika aktor Penjadwal/Google Drive tidak dipakai di 1.3, hapus juga di sini (konsisten).

---

## 4.3 Use Case Description

### Yang diminta format
Kolom: Nama Use Case, Aktor, Tujuan, Precondition, Input, Alur Utama, Output, Postcondition, Alternative/Exception.
Setiap use case **utama** sebaiknya punya deskripsi. Di bawah ini draf untuk use case inti; use case CRUD lain
(UC-03, 04, 07, 08) dapat mengikuti pola UC-05.

### UC-01 Login
| Item | Isi |
| --- | --- |
| Aktor | Admin, Petugas |
| Tujuan | Masuk ke sistem sesuai peran |
| Precondition | Akun sudah dibuat admin dan berstatus aktif |
| Input | Username, kata sandi, (opsional) ingat saya |
| Alur Utama | 1. Pengguna membuka halaman login. 2. Mengisi username dan kata sandi lalu menekan Masuk. 3. Sistem memvalidasi isian wajib. 4. Sistem mencari pengguna aktif dan mencocokkan kata sandi. 5. Sistem membuat sesi. 6. Sistem mengarahkan admin ke Dasbor, petugas ke Beranda |
| Output | Halaman Dasbor / Beranda |
| Postcondition | Pengguna terautentikasi |
| Alternatif/Exception | 3a. Isian kosong → pesan "wajib diisi". 4a. Username salah / kata sandi salah / akun nonaktif → pesan galat seragam, kembali ke login |

### UC-05 Mengelola Alat
| Item | Isi |
| --- | --- |
| Aktor | Admin |
| Tujuan | Menyediakan data alat sebagai objek pemeriksaan |
| Precondition | Admin login; minimal satu kategori alat ada |
| Input | ID alat, kategori, model, lokasi, deskripsi |
| Alur Utama | 1. Admin membuka menu Alat. 2. Sistem menampilkan daftar alat (cari, filter kategori/status, pagination). 3. Admin memilih Tambah. 4. Mengisi data dan menyimpan. 5. Sistem memvalidasi (ID unik, `alpha_dash`, ≤ 20 karakter). 6. Sistem menyimpan alat dengan status awal `bagus`. 7. Sistem menampilkan pesan sukses |
| Output | Alat baru di daftar |
| Postcondition | Alat tersimpan dan dapat dipasangi form serta diunduh QR-nya |
| Alternatif | 3a. Ubah: admin memilih alat → ubah data → simpan. 3b. Hapus: konfirmasi → alat dihapus, riwayat terisi tetap ada. 3c. Detail: menampilkan informasi, QR, dan form terpasang. 5a. Validasi gagal → pesan galat |

### UC-09 Memasang Form ke Alat
| Item | Isi |
| --- | --- |
| Aktor | Admin |
| Precondition | Alat dan template form sekategori sudah ada |
| Alur Utama | 1. Admin membuka detail alat → Form. 2. Sistem menampilkan form terpasang dan template sekategori yang tersedia. 3. Admin memilih template dan menyimpan. 4. Sistem memastikan kategori sama dan belum terpasang. 5. Sistem menyimpan `form_alat` |
| Postcondition | Form akan masuk daftar pemeriksaan harian berikutnya |
| Alternatif | 4a. Beda kategori/sudah terpasang → ditolak. Lepas form: ditolak bila form sudah memiliki riwayat terisi |

### UC-10 Membuat Daftar Pemeriksaan Harian
| Item | Isi |
| --- | --- |
| Aktor | Penjadwal (waktu) |
| Precondition | Scheduler Laravel aktif |
| Alur Utama | 1. Pukul 00.00 WITA penjadwal menjalankan `riwayat-pengecekan:generate`. 2. Sistem mengambil semua `form_alat` yang masih terpasang per 500 baris. 3. Sistem membuat satu `riwayat_pengecekan` berstatus `tertunda` untuk setiap form. 4. Sistem mencatat jumlah dan durasi ke log |
| Postcondition | Daftar tugas hari ini tersedia dan terhitung di dasbor |
| Exception | 3a. Gagal → error dicatat ke log, perintah mengembalikan status gagal |

### UC-11 Memindai QR Alat (+ UC-12)
| Item | Isi |
| --- | --- |
| Aktor | Petugas |
| Precondition | Petugas login; QR tertempel di alat; izin kamera diberikan |
| Input | Gambar QR |
| Alur Utama | 1. Petugas membuka menu Scan. 2. Kamera membaca QR, sistem mengambil ID alat. 3. Sistem mencari alat beserta form terpasang. 4. Bila alat bukan X-Ray, sistem membuka form pertama (lanjut UC-13). 5. Bila X-Ray, sistem menampilkan pilihan bagian beserta tanda "Selesai" (UC-12), petugas memilih satu bagian |
| Output | Halaman form pemeriksaan |
| Exception | 3a. Alat tidak ditemukan → kembali ke Scan dengan pesan. 3b. Alat belum punya form → kembali ke Scan dengan pesan |

### UC-13 Mengisi Checklist Pemeriksaan (+ UC-14)
| Item | Isi |
| --- | --- |
| Aktor | Petugas; Google Drive (sekunder) |
| Tujuan | Mencatat hasil pemeriksaan satu form pada satu alat |
| Precondition | Form masih terpasang pada alat |
| Input | Jawaban setiap poin uji (Terpenuhi/Tidak), catatan (opsional, ≤ 1000 karakter) |
| Alur Utama | 1. Sistem menampilkan nama alat, gambar panduan, dan daftar poin uji. 2. Petugas menjawab setiap poin, menambah catatan bila perlu, lalu Simpan. 3. Sistem memvalidasi semua poin terjawab. 4. Sistem menentukan status hasil (`kurang_bagus` bila ada satu "Tidak", selain itu `bagus`). 5. Dalam satu transaksi, sistem memperbarui riwayat `tertunda` terbaru (atau membuat baru), mengisi petugas & waktu, lalu memperbarui status alat (X-Ray: gabungan hasil terakhir semua bagian). 6. Sistem membuat PDF hasil, menyimpan di server, dan mengunggah ke Google Drive (UC-14). 7. Sistem menampilkan pesan sukses dan kembali ke Beranda (X-Ray: kembali ke pilihan bagian) |
| Output | Riwayat tersimpan, status alat terbarui, PDF |
| Postcondition | Riwayat tidak lagi `tertunda`; muncul di riwayat admin, riwayat petugas, dan dasbor |
| Exception | 3a. Ada poin kosong → pesan "Semua poin pengecekan wajib diisi.". 6a. Unggah Drive gagal → dicatat ke log, data tetap tersimpan |

### UC-15 / UC-16 / UC-17 (ringkas)
- **UC-15 Riwayat Pribadi** — Petugas membuka Beranda → sistem menampilkan riwayat miliknya (filter Hari ini/Semua) → petugas dapat melihat catatan detail.
- **UC-16 Riwayat Pengecekan** — Admin membuka Riwayat → cari/filter kategori & status → buka modal detail (kode CHK-YYYYMMDD-NNN, alat, form, petugas, waktu, status, catatan).
- **UC-17 Dasbor** — Admin membuka Dasbor → pilih periode 7/30 hari → sistem menampilkan donat status alat, grafik form per hari, donat progres hari ini, dan pengguna aktif.

---

## 4.4 Activity Diagram

### Yang diminta format
Initial node, aktivitas pengguna & sistem, decision, perulangan bila ada, final node, swimlane bila perlu.
**Harus berasal dari Use Case Description** dan menggambarkan alur yang sama.

Disarankan minimal: Login (UC-01), Pemeriksaan Alat (UC-11 s.d. UC-14), Mengelola Alat (UC-05), Daftar Harian (UC-10).

### AD-01 Login
```plantuml
@startuml
|Pengguna|
start
:Buka halaman login;
:Isi username & kata sandi;
:Klik Masuk;
|Sistem|
if (Isian lengkap?) then (tidak)
  :Tampilkan pesan wajib diisi;
  stop
endif
:Cari pengguna aktif & cocokkan kata sandi;
if (Valid?) then (ya)
  :Buat sesi;
  if (Peran admin?) then (ya)
    :Tampilkan Dasbor;
  else (tidak)
    :Tampilkan Beranda Petugas;
  endif
else (tidak)
  :Tampilkan pesan galat;
endif
stop
@enduml
```

### AD-02 Pemeriksaan Alat (Scan → Checklist → PDF)
```plantuml
@startuml
|Petugas|
start
:Buka menu Scan;
:Arahkan kamera ke QR alat;
|Sistem|
:Ambil ID alat dari QR;
if (Alat ada & punya form?) then (tidak)
  :Tampilkan pesan galat;
  stop
endif
if (Kategori X-Ray?) then (ya)
  :Tampilkan pilihan bagian + tanda Selesai;
  |Petugas|
  :Pilih bagian;
  |Sistem|
endif
:Tampilkan gambar panduan & poin uji;
|Petugas|
repeat
  :Jawab poin uji (Terpenuhi/Tidak);
repeat while (Masih ada poin?) is (ya)
:Isi catatan (opsional);
:Klik Simpan;
|Sistem|
if (Semua poin terjawab?) then (tidak)
  :Tampilkan pesan wajib;
  stop
endif
:Tentukan status hasil;
:Perbarui riwayat tertunda / buat baru;
:Perbarui status alat;
:Buat PDF & simpan lokal;
:Unggah PDF ke Google Drive;
:Tampilkan pesan sukses;
stop
@enduml
```

### AD-03 Daftar Pemeriksaan Harian
```plantuml
@startuml
|Penjadwal|
start
:Pukul 00.00 WITA;
|Sistem|
:Ambil form_alat terpasang (per 500);
repeat
  :Buat riwayat status tertunda;
repeat while (Masih ada batch?) is (ya)
:Catat log jumlah & durasi;
stop
@enduml
```

### AD-04 Mengelola Alat
Ikuti pola: Admin buka menu Alat → pilih aksi (Tambah/Ubah/Hapus/Detail) → isi form → Sistem validasi →
[valid?] → simpan & tampilkan pesan / tampilkan galat → selesai.

---

## 4.5 Sequence Diagram

### Yang diminta format
Actor, lifeline/object, message, urutan proses, return message. **Konsisten dengan Activity Diagram dan Use Case
Description.** Lifeline sebaiknya memakai nama komponen nyata: View (Blade), Controller, Model, Database, Service.

### SD-01 Login
```mermaid
sequenceDiagram
  actor U as Pengguna
  participant V as Halaman Login (Blade)
  participant C as LoginController
  participant M as Pengguna (Model)
  participant DB as Database
  U->>V: isi username & kata sandi, klik Masuk
  V->>C: POST /login
  C->>C: validasi isian
  C->>M: where(id, aktif=true)->first()
  M->>DB: SELECT pengguna
  DB-->>M: data pengguna
  M-->>C: Pengguna / null
  C->>M: cocokKataSandi(kataSandi)
  M-->>C: true / false
  alt valid
    C->>C: Auth::login, regenerate session
    C-->>U: redirect Dasbor (admin) / Beranda (petugas)
  else tidak valid
    C-->>V: kembali dengan pesan galat
  end
```

### SD-02 Scan QR dan Simpan Checklist
```mermaid
sequenceDiagram
  actor P as Petugas
  participant S as Halaman Scan
  participant F as Halaman Form
  participant C as PetugasController
  participant A as Alat / FormAlat (Model)
  participant R as RiwayatPengecekan (Model)
  participant DB as Database
  participant PDF as DomPDF
  participant G as GoogleDriveService
  participant GD as Google Drive
  P->>S: pindai QR
  S->>C: GET /petugas/cek/{kode}
  C->>A: find(kode) with formAlat
  A->>DB: SELECT alat, form_alat
  DB-->>A: data
  alt alat X-Ray
    C-->>P: halaman Pilih Bagian
    P->>C: pilih bagian
  end
  C->>F: GET /petugas/form/{formAlat}
  F-->>P: poin uji + gambar panduan
  P->>F: jawab poin, catatan, Simpan
  F->>C: POST /petugas/form/{formAlat}
  C->>C: validasi jawaban
  C->>DB: BEGIN TRANSACTION
  C->>R: cari riwayat tertunda terbaru
  R-->>C: riwayat / null
  C->>R: update / create (status, id_pengguna, catatan, dicek_pada)
  C->>A: update status alat
  C->>DB: COMMIT
  C->>PDF: loadView(pdf-hasil-pengecekan)
  PDF-->>C: konten PDF
  C->>C: simpan ke storage/laporan-pdf
  C->>G: uploadPdf(nama, konten)
  G->>GD: files.create
  GD-->>G: id / webViewLink
  G-->>C: link
  C-->>P: redirect + pesan sukses
```

### SD-03 Generate Daftar Harian & SD-04 Tambah Alat
Buat dengan pola yang sama: `Scheduler → GenerateRiwayatPengecekanHarian → FormAlat → RiwayatPengecekan → DB → Log`
dan `Admin → Halaman Alat → AlatController → StoreAlatRequest (validasi) → Alat → DB`.

---

## 4.6 Class Diagram

### Yang diminta format
Nama class, atribut, method (bila perlu), relasi, multiplicity, generalization bila ada. **Konsisten dengan KF,
Use Case, Activity, Sequence, dan ERD.** Jangan hanya menyalin tabel database — tampilkan juga operasi.

### Draf (Mermaid) — class domain dari `app/Models` dan `app/Services`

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
  }
  class KategoriAlat {
    +int id
    +string nama
    +masihDipakai() bool
  }
  class Alat {
    +string id
    +string status
    +string model
    +string deskripsi
    +string lokasi
    +datetime dibuat_pada
  }
  class TemplateForm {
    +int id
    +string nama
    +string path_gambar
    +urlGambar() string
  }
  class Tugas {
    +int id
    +string nama
  }
  class FormAlat {
    +int id
    +masihTerpasang() bool
    +punyaRiwayatTercatat() bool
    +hapusBesertaRiwayatTertunda() void
  }
  class RiwayatPengecekan {
    +int id
    +string status
    +string catatan
    +datetime dicek_pada
    +kode() string
  }
  class GoogleDriveService {
    +uploadPdf(namaFile, kontenPdf) string
  }

  KategoriAlat "1" --> "0..*" Alat : mengelompokkan
  KategoriAlat "1" --> "0..*" TemplateForm : mengelompokkan
  TemplateForm "1" *-- "1..*" Tugas : berisi
  Alat "1" --> "0..*" FormAlat : dipasangi
  TemplateForm "1" --> "0..*" FormAlat : dipakai
  FormAlat "1" --> "0..*" RiwayatPengecekan : menghasilkan
  Pengguna "0..1" --> "0..*" RiwayatPengecekan : mengisi
  RiwayatPengecekan ..> GoogleDriveService : diarsipkan via
```

Penjelasan yang perlu ditulis:
- `FormAlat` adalah kelas asosiasi Alat ↔ TemplateForm (banyak-ke-banyak), sekaligus induk tugas harian.
- `Pengguna` → `RiwayatPengecekan` bermultiplisitas `0..1` karena riwayat `tertunda` belum punya pengisi, dan riwayat
  tetap ada walau pengguna dihapus (`nullOnDelete`).
- `Tugas` adalah komposisi dari `TemplateForm` (tidak ada tugas tanpa template).
- Generalization: peran Admin/Petugas **tidak** dibuat subclass; cukup atribut `peran` di `Pengguna`. Jika ingin
  menunjukkan generalization, boleh menggambar `Admin` dan `Petugas` sebagai turunan `Pengguna`, tetapi jelaskan
  bahwa implementasinya memakai satu tabel.
- Opsional: tambahkan class kontrol (`PetugasController`, `AlatController`, dll.) bila dosen meminta class diagram
  tingkat implementasi.

---

## Keterlacakan Antar-Model (tabel penutup BAB IV)

| KF | Use Case | Activity | Sequence | Class terlibat |
| --- | --- | --- | --- | --- |
| KF-01 Login | UC-01 | AD-01 | SD-01 | Pengguna |
| KF-05 Mengelola Alat | UC-05 | AD-04 | SD-04 | Alat, KategoriAlat |
| KF-10 Daftar Harian | UC-10 | AD-03 | SD-03 | FormAlat, RiwayatPengecekan |
| KF-11–14 Pemeriksaan | UC-11–UC-14 | AD-02 | SD-02 | Alat, FormAlat, TemplateForm, Tugas, RiwayatPengecekan, Pengguna, GoogleDriveService |

### Catatan konsistensi
- Nama use case, nama activity, dan judul sequence **harus sama persis** dengan nama KF.
- Atribut class harus sama dengan kolom ERD di BAB V (nama Bahasa Indonesia, mis. `dicek_pada`, bukan `checked_at`).
- Status di diagram: hasil = `bagus | kurang_bagus | tertunda` (sebut `terlewati` hanya sebagai nilai yang
  disiapkan, bukan proses); status alat = `bagus | perlu_perbaikan`.
