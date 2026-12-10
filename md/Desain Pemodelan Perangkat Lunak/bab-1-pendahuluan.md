# BAB I — Pendahuluan (Analisis Konteks)

> **Fungsi file ini.** Menjelaskan apa yang diminta format laporan untuk setiap subbab BAB I, lalu memetakan
> isinya ke sistem **Digital Form Bandara (X-Ray Check)** di repositori ini. Setiap subbab berisi:
> *yang diminta format*, *konteks dari sistem*, *draf isi*, dan *catatan*.
>
> **Sumber.** `md/laporan/latar-belakang.md`, `md/laporan/permasalahan.md`, `md/laporan/tujuan.md`,
> `md/rangkuman.md`, `md/fitur/*.md`, serta kode (`routes/web.php`, `app/Http/Controllers/*`, `database/migrations/*`).

Pertanyaan inti BAB I:

| Bagian | Pertanyaan yang harus dijawab |
| --- | --- |
| 1.1 Deskripsi & Latar Belakang | Sistem ini dibuat karena masalah apa? |
| 1.2 Tujuan & Ruang Lingkup | Sistem ingin mencapai apa dan batasnya sampai mana? |
| 1.2.1 Tujuan Sistem | Apa yang ingin dicapai dari sistem? |
| 1.2.2 Ruang Lingkup | Fitur/proses apa saja yang dikerjakan dan dibatasi? |
| 1.3 Pengguna/Aktor | Siapa yang menggunakan atau berinteraksi dengan sistem? |

Rubrik terkait (UTS): *Identifikasi masalah & tujuan* (10%) dan *Ruang lingkup & aktor* (10%).

---

## 1.1 Deskripsi dan Latar Belakang Sistem

### Yang diminta format

Isi minimal:

1. Gambaran umum objek/organisasi studi kasus.
2. Proses yang sedang berjalan.
3. Permasalahan pada proses tersebut.
4. Dampak permasalahan.
5. Alasan sistem perlu dikembangkan.
6. Gambaran singkat solusi.

### Konteks dari sistem ini

| Poin minimal | Isi untuk Digital Form Bandara |
| --- | --- |
| Objek studi kasus | Unit keamanan bandara (Bali) yang mengoperasikan alat screening: **X-Ray, ETD, HHMD, WTMD** |
| Proses berjalan | Petugas memeriksa setiap alat tiap hari berdasarkan poin uji, menulis/mencentang hasil di **formulir kertas**, kertas diarsipkan, kadang direkap manual |
| Permasalahan | (1) salah catat dan form tidak lengkap; (2) format rekap tidak seragam; (3) kondisi & riwayat per alat sulit dicari; (4) pemeriksaan terlewat tidak meninggalkan jejak; (5) laporan ke admin lambat; (6) arsip bisa hilang dan nama pemeriksa tidak jelas |
| Dampak | Alat tidak layak berpeluang tetap beroperasi, pemeriksaan penumpang terhambat, perawatan bersifat reaktif |
| Alasan pengembangan | Pencatatan harus terpusat, seragam, tertelusuri, dan terpantau langsung |
| Gambaran solusi | Aplikasi web: petugas **scan QR** alat lewat HP dan mengisi **checklist digital**; sistem membuat **daftar tugas harian otomatis**, memperbarui **status alat**, membuat **PDF hasil** dan mengunggahnya ke **Google Drive**; admin mengelola master data dan memantau lewat **dasbor** dan **riwayat** |

### Draf isi

Draf lengkap sudah tersedia di [`md/laporan/latar-belakang.md`](../laporan/latar-belakang.md) (7 paragraf, P1–P7).
Yang perlu ditambahkan agar sesuai versi sistem terbaru:

- Sebutkan bahwa hasil pemeriksaan kini juga **didokumentasikan sebagai PDF** dan disimpan ke **Google Drive**
(menggantikan arsip kertas). Ini menguatkan poin "arsip hilang".
- Sebutkan bahwa petugas dapat melihat **riwayat pemeriksaannya sendiri** (beranda petugas).

Contoh kalimat ringkas (gaya contoh di format):

> Proses pemeriksaan harian peralatan keamanan bandara (X-Ray, ETD, HHMD, dan WTMD) masih dicatat secara manual
> menggunakan formulir kertas. Kondisi tersebut menyebabkan kesalahan pencatatan, format rekap yang tidak seragam,
> pemeriksaan yang terlewat tidak terpantau, serta laporan kondisi alat sulit diperoleh dengan cepat. Oleh karena itu,
> dikembangkan Sistem Informasi Monitoring Peralatan Keamanan Penerbangan berbasis web yang memungkinkan petugas
> mencatat pemeriksaan melalui pemindaian kode QR dan checklist digital, serta membantu admin memantau kondisi
> seluruh alat secara terpusat.

### Catatan

- Klaim tentang SOP/regulasi bandara belum terverifikasi. Gunakan frasa "berdasarkan hasil diskusi dengan petugas".
- Bila ada data kuantitatif (jumlah alat, durasi pemeriksaan per alat), tambahkan. Itu memperkuat skor rubrik "konteks jelas".

---

## 1.2 Tujuan dan Ruang Lingkup Sistem

Subbab induk ini cukup berisi satu paragraf pengantar: tujuan = hasil yang diharapkan, ruang lingkup = batas
pekerjaan agar pengembangan terarah.

### 1.2.1 Tujuan Sistem

#### Yang diminta format

- Ditulis berbentuk **poin**, memakai kata kerja jelas (mengelola, menyediakan, mempermudah, membantu, meningkatkan, mengurangi).
- Isi minimal: tujuan utama, tujuan fungsi-fungsi utama, hasil/manfaat yang diharapkan.
- Harus menjawab permasalahan di 1.1 (satu masalah → satu tujuan).

#### Konteks dari sistem ini

Pemetaan masalah → tujuan → fitur (diturunkan dari `md/laporan/tujuan.md`, disesuaikan dengan kode terbaru):

| No | Masalah | Tujuan | Fitur yang mewujudkan |
| --- | --- | --- | --- |
| 1 | Pencatatan manual rawan salah & tidak lengkap | Mempermudah pencatatan pemeriksaan secara digital dan tervalidasi | Scan QR & checklist wajib diisi semua (KF-08), QR alat (KF-04) |
| 2 | Format data tidak seragam | Menyeragamkan format pemeriksaan per jenis alat | Kategori alat (KF-03), template form & tugas (KF-05), pasang form ke alat (KF-06), pilih bagian X-Ray (KF-08) |
| 3 | Info kondisi alat lambat | Menyediakan status & riwayat setiap alat secara langsung | Kelola alat (KF-04), status otomatis (KF-08), riwayat (KF-10, KF-11) |
| 4 | Pemeriksaan terlewat tidak terpantau | Membantu memantau pemeriksaan yang belum dikerjakan dan temuan kerusakan | Tugas harian otomatis `tertunda` (KF-07), status `perlu_perbaikan` (KF-08), dasbor (KF-12) |
| 5 | Laporan admin lambat | Menyediakan ringkasan kondisi alat dalam satu tampilan | Dasbor 7/30 hari (KF-12) |
| 6 | Arsip hilang, pemeriksa tidak jelas | Menjaga keutuhan dan ketertelusuran data pemeriksaan | Login per akun (KF-01), nonaktif bukan hapus (KF-02), riwayat hanya-baca (KF-10, KF-11), **PDF + Google Drive** (KF-09) |

#### Draf isi

Tujuan pengembangan Sistem Informasi Monitoring Peralatan Keamanan Penerbangan adalah:

1. **Mempermudah** petugas mencatat hasil pemeriksaan harian secara digital melalui pemindaian kode QR dan checklist pada perangkat seluler, sehingga form yang diisi selalu sesuai alat dan tidak ada poin uji yang terlewat.
2. **Menyeragamkan** format pemeriksaan untuk setiap jenis alat melalui template form yang dapat diubah admin tanpa mencetak ulang formulir.
3. **Menyediakan** informasi status kelayakan dan riwayat pemeriksaan setiap alat secara langsung berdasarkan hasil pemeriksaan terakhir.
4. **Membantu** admin mengetahui pemeriksaan yang belum dikerjakan setiap hari dan alat yang memiliki temuan kerusakan.
5. **Menyajikan** ringkasan kondisi seluruh peralatan dan progres pemeriksaan dalam satu dasbor.
6. **Menjaga** keutuhan dan ketertelusuran data pemeriksaan, termasuk identitas petugas, waktu pemeriksaan, dan dokumen PDF hasil pemeriksaan yang tersimpan di Google Drive.

Manfaat (opsional, bisa satu paragraf):

- Petugas: pemeriksaan lebih cepat, tidak perlu menulis tangan, bisa melihat riwayat pemeriksaannya sendiri.
- Admin: kondisi alat dan progres harian terpantau, prosedur uji cukup diubah lewat template.
- Bandara/wisatawan: alat tidak layak lebih cepat diketahui sehingga pelayanan pemeriksaan penumpang lancar.

### 1.2.2 Ruang Lingkup Sistem

#### Yang diminta format

Isi minimal: fitur/proses yang ditangani, data yang dikelola, pengguna yang dilayani, batasan sistem, dan fitur yang
**tidak** termasuk. **Jangan memasukkan fitur yang tidak dibuat.** Ruang lingkup harus konsisten dengan KF, Use Case,
Activity, Sequence, Class Diagram, database, dan UI.

#### Konteks dari sistem ini (berdasarkan kode)

**Proses yang ditangani**

| Sisi / aktor | Proses | KF | Rute/kode |
| --- | --- | --- | --- |
| Admin, Petugas | Login, logout | KF-01 | `LoginController` |
| Admin | Kelola pengguna (tambah, ubah, nonaktifkan, reset kata sandi, cari) | KF-02 | `admin/pengguna`, `PenggunaController` |
| Admin | Kelola kategori alat (tambah, ubah, hapus dengan pemindahan) | KF-03 | `admin/kategori-alat`, `KategoriAlatController` |
| Admin | Kelola alat (tambah, lihat detail, ubah, hapus, cari, filter kategori & status) dan unduh QR alat (JPG) | KF-04 | `admin/alat`, `AlatController`, komponen `qr-code` |
| Admin | Kelola template form (+ gambar panduan) dan tugas/poin uji | KF-05 | `admin/form`, `admin/form/{id}/tugas`, `TemplateFormController`, `TugasController` |
| Admin | Pasang dan lepas form pada alat (harus sekategori) | KF-06 | `admin/alat/{alat}/form`, `FormAlatController` |
| Penjadwal Sistem | Buat riwayat `tertunda` untuk setiap form terpasang setiap 00.00 WITA | KF-07 | `riwayat-pengecekan:generate`, `GenerateRiwayatPengecekanHarian` |
| Petugas | Scan QR alat, pilih bagian X-Ray (atas-bawah / samping), isi checklist + catatan, simpan, status alat diperbarui | KF-08 | `petugas/scan`, `petugas/cek/{kode}`, `petugas/form/{formAlat}`, `PetugasController` |
| Google Drive (dipicu dari KF-08) | Buat PDF hasil, simpan di server, unggah ke Google Drive | KF-09 | `PetugasController::simpanForm`, `GoogleDriveService` |
| Petugas | Beranda: riwayat pemeriksaan milik sendiri (hari ini / semua) | KF-10 | `petugas/beranda`, `PetugasController::beranda` |
| Admin | Lihat riwayat pengecekan (cari, filter kategori & status, detail) | KF-11 | `admin/riwayat`, `RiwayatPengecekanController` |
| Admin | Lihat dasbor (status alat, form per hari 7/30 hari, progres hari ini, pengguna aktif) | KF-12 | `admin/dasbor`, `DasborController` |

**Data yang dikelola**: kategori alat, alat, template form, tugas (poin uji), form alat (pemasangan), pengguna, riwayat pengecekan, file gambar panduan, file PDF hasil.

**Pengguna yang dilayani**: Admin dan Petugas (lihat 1.3).

**Batasan sistem**

- Hanya pemeriksaan **harian** alat screening keamanan (X-Ray, ETD, HHMD, WTMD), bukan seluruh fasilitas bandara.
- Hasil per poin uji hanya dua pilihan: **Terpenuhi** (`bagus`) atau **Tidak** (`kurang_bagus`).
- Status alat ditentukan otomatis dari hasil pemeriksaan (`bagus` / `perlu_perbaikan`), tidak diisi manual.
- Berbasis web; halaman petugas dirancang untuk HP dan butuh kamera serta koneksi internet (HTTPS untuk kamera).
- Akun dibuat oleh admin, tidak ada pendaftaran mandiri.

**Tidak termasuk**

- Pengelolaan perbaikan/maintenance, suku cadang, atau pengadaan alat.
- Notifikasi (email/WhatsApp) ke admin.
- Ekspor rekap periode (CSV/Excel) dan filter rentang tanggal di halaman admin.
- Penghapusan akun pengguna serta pengubahan/penghapusan riwayat dari UI (riwayat bersifat bukti).
- Unggah foto bukti per pemeriksaan.
- Penandaan otomatis status `terlewati` (ada di skema, belum ada prosesnya).

#### Draf isi

> Ruang lingkup Sistem Informasi Monitoring Peralatan Keamanan Penerbangan meliputi autentikasi pengguna, pengelolaan
> data pengguna, kategori alat, alat beserta kode QR-nya, template form dan poin uji, pemasangan form pada alat,
> pembuatan daftar pemeriksaan harian secara otomatis, pemindaian kode QR dan pengisian checklist pemeriksaan oleh
> petugas, pembaruan status kelayakan alat, pembuatan dokumen PDF hasil pemeriksaan yang disimpan ke Google Drive,
> serta penyajian riwayat pemeriksaan dan dasbor ringkasan bagi admin. Sistem tidak mencakup pengelolaan perbaikan
> atau pengadaan alat, pengiriman notifikasi, maupun ekspor rekap periode.

### Catatan

- **Konsistensi**: setiap proses di tabel di atas harus muncul sebagai KF di BAB II dan use case di BAB IV.
Jika sebuah fitur dihapus dari lingkup, hapus juga dari KF, use case, dan diagram lain.
- Hal yang ada di kode tetapi **belum berfungsi** (input ID manual saat kamera gagal, status `terlewati`) jangan
dimasukkan sebagai fitur. Taruh di batasan atau saran (BAB VIII).

---

## 1.3 Identifikasi Pengguna/Aktor Sistem

### Yang diminta format

Tabel `No | Pengguna/Aktor | Deskripsi | Aktivitas Utama`, lalu penjelasan singkat hubungan tiap aktor dengan sistem.
Harus **konsisten dengan aktor di Use Case Diagram (BAB IV)**.

### Konteks dari sistem ini

Peran pengguna di database: kolom `pengguna.peran` = `admin` | `petugas`. Ada juga dua pihak non-manusia yang
berinteraksi dengan sistem: penjadwal (job harian) dan Google Drive. **Keempat aktor ini dipakai dengan nama yang sama
di seluruh laporan**: kolom Aktor di BAB II (2.1), Use Case Diagram dan Use Case Description (BAB IV 4.2–4.3), swimlane
flowmap dan activity diagram (4.1, 4.4), serta lifeline sequence diagram (4.5).

### Draf isi

| No | Pengguna/Aktor | Jenis | Deskripsi | Aktivitas Utama | KF |
| --- | --- | --- | --- | --- | --- |
| 1 | Admin | Aktor utama (manusia) | Pengelola sistem dan pemantau kondisi peralatan | Mengelola pengguna, kategori alat, alat, QR, template form & tugas, pemasangan form; melihat riwayat dan dasbor | KF-01 – KF-06, KF-11, KF-12 |
| 2 | Petugas | Aktor utama (manusia) | Petugas keamanan yang melakukan pemeriksaan harian alat di lapangan menggunakan HP | Login, memindai QR alat, memilih bagian X-Ray, mengisi checklist dan catatan, melihat riwayat pemeriksaan sendiri | KF-01, KF-08, KF-10 |
| 3 | Penjadwal Sistem | Aktor waktu (pemicu otomatis) | Proses otomatis Laravel Scheduler | Membuat daftar pemeriksaan harian berstatus `tertunda` setiap 00.00 WITA | KF-07 |
| 4 | Google Drive | Aktor sekunder (sistem eksternal) | Layanan penyimpanan dokumen | Menerima unggahan PDF hasil pemeriksaan yang dikirim sistem setelah petugas menyimpan checklist | KF-09 |

Penjelasan singkat:

- **Admin** berinteraksi melalui panel web (desktop). Admin menyiapkan semua data yang dibutuhkan petugas (alat, QR, form) dan memantau hasil.
- **Petugas** berinteraksi melalui HP. Petugas tidak mengelola master data; ia hanya mencatat hasil pemeriksaan, dan identitasnya tercatat otomatis dari akun.
- **Penjadwal Sistem** tidak punya antarmuka; ia memicu pembuatan tugas harian sehingga pemeriksaan yang belum dikerjakan terlihat.
- **Google Drive** adalah sistem eksternal penerima arsip PDF. Ia tidak memulai interaksi sendiri: sistem mengunggah
PDF ke Google Drive (KF-09) setiap kali petugas menyimpan checklist (KF-08).

### Catatan

- Keempat aktor sudah dipakai konsisten di BAB II dan BAB IV. Bila dosen hanya meminta aktor manusia, hapus aktor
3 dan 4 **dari semua tempat sekaligus** (1.3, kolom Aktor 2.1, Use Case Diagram 4.2, swimlane 4.1/4.4, lifeline 4.5), jangan hanya
dari satu bab.
