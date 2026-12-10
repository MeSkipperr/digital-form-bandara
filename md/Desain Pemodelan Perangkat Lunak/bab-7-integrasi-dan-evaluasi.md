# BAB VII — Integrasi dan Evaluasi Hasil Sistem (Analisis Konteks)

> Format menyebut BAB VI–VIII dibuat **sederhana**; fokus mata kuliah ada di analisis, pemodelan, dan perancangan.
> Rubrik terkait (Tugas): Integrasi dan konsistensi 10%.

## 7.1 Integrasi Hasil Perancangan

### Yang diminta format
Jelaskan bahwa hasil analisis dan perancangan menjadi dasar implementasi; database, arsitektur, dan antarmuka
diintegrasikan menjadi satu sistem.

### Draf isi
> Hasil analisis kebutuhan dan pemodelan pada BAB II dan BAB IV menjadi dasar implementasi sistem. Rancangan basis
> data pada BAB V diwujudkan sebagai *migration* Laravel untuk tujuh tabel, Class Diagram diwujudkan sebagai *model*
> Eloquent (`Pengguna`, `KategoriAlat`, `Alat`, `TemplateForm`, `Tugas`, `FormAlat`, `RiwayatPengecekan`), alur pada
> Activity dan Sequence Diagram diwujudkan dalam *controller*, dan rancangan antarmuka diwujudkan sebagai halaman
> Blade untuk admin dan petugas. Komponen tersebut diintegrasikan dengan layanan pendukung, yaitu penjadwal harian,
> pembuat PDF, dan Google Drive, sehingga membentuk satu sistem yang dapat digunakan.

Pemetaan singkat rancangan → implementasi (opsional):
| Rancangan | Implementasi |
| --- | --- |
| ERD / rancangan basis data | `database/migrations/*` |
| Class Diagram entitas (Gambar 4.28) | `app/Models/*` |
| Class Diagram kontrol & layanan (Gambar 4.29) | `app/Http/Controllers/*`, `app/Console/Commands/GenerateRiwayatPengecekanHarian.php`, `app/Services/GoogleDriveService.php` |
| Class Diagram validasi (Gambar 4.30) | `app/Http/Requests/*` |
| Activity & Sequence | method pada `app/Http/Controllers/*` dan `GenerateRiwayatPengecekanHarian::handle` |
| Navigasi & rancangan halaman | `routes/web.php`, `resources/views/admin/*`, `resources/views/petugas/*` |

Pemetaan per KF (satu rantai dari kebutuhan sampai kode dan pengujian):

| KF | Rute | Controller / class | View | Pengujian |
| --- | --- | --- | --- | --- |
| KF-01 | `/`, `login.post`, `logout` | `LoginController` | `auth/login` | Manual |
| KF-02 | `admin/pengguna` | `PenggunaController` | `admin/pengguna/*` | `PenggunaControllerTest` |
| KF-03 | `admin/kategori-alat` | `KategoriAlatController` | modal di `admin/alat/*` dan `admin/form/*` | `KategoriAlatControllerTest` |
| KF-04 | `admin/alat`, `admin/alat/{alat}` | `AlatController`, komponen `qr-code` | `admin/alat/index`, `admin/alat/show` | `AlatControllerTest`, `QrCodeComponentTest` |
| KF-05 | `admin/form`, `admin/form/{templateForm}/tugas` | `TemplateFormController`, `TugasController` | `admin/form/*` | `TemplateFormControllerTest`, `TugasControllerTest` |
| KF-06 | `admin/alat/{alat}/form` | `FormAlatController` | `admin/alat/form`, `admin/alat/task` | `FormAlatControllerTest` |
| KF-07 | `riwayat-pengecekan:generate` (`routes/console.php`) | `GenerateRiwayatPengecekanHarian` | — (hasil tampil di KF-10 s.d. KF-12) | `GenerateRiwayatPengecekanHarianTest` |
| KF-08 | `petugas/scan`, `petugas/cek/{kode_alat}`, `petugas/form/{formAlat}` | `PetugasController` | `petugas/scan`, `petugas/pilih-bagian`, `petugas/form-pengecekan` | Manual |
| KF-09 | (bagian dari `petugas.simpan`) | `PetugasController::simpanForm`, `GoogleDriveService` | `petugas/pdf-hasil-pengecekan` | Manual |
| KF-10 | `petugas/beranda` | `PetugasController::beranda` | `petugas/beranda` | Manual |
| KF-11 | `admin/riwayat` | `RiwayatPengecekanController` | `admin/riwayat/index` | `RiwayatPengecekanControllerTest` |
| KF-12 | `admin/dasbor` | `DasborController` | `admin/dasbor` | `DasborControllerTest` |

## 7.2 Evaluasi Konsistensi Sistem

### Yang diminta format
Cukup menjelaskan bahwa setelah dikembangkan, hasil implementasi diperiksa kesesuaiannya dengan rancangan dan
kebutuhan. Tidak perlu tabel traceability mendalam.

### Draf isi
> Setelah sistem dikembangkan, dilakukan evaluasi untuk memastikan fungsi, proses, data, dan antarmuka yang
> diimplementasikan sesuai dengan kebutuhan dan rancangan. Evaluasi dilakukan dengan mencocokkan setiap kebutuhan
> fungsional dengan halaman dan proses pada sistem, mencocokkan Class Diagram dan ERD dengan struktur basis data,
> serta mencocokkan rancangan antarmuka dengan tampilan aplikasi. Aktor (Admin, Petugas, Penjadwal Sistem, Google Drive)
> dan nomor KF-01 sampai KF-12 dipakai sama di kebutuhan, use case, activity, sequence, class, halaman, dan pengujian.

Temuan evaluasi yang **jujur** dapat disebut (dan dibawa ke saran):
- Halaman admin belum dibatasi middleware autentikasi dan peran (KNF-02).
- Zona waktu aplikasi masih UTC, sedangkan penjadwal memakai WITA.
- Status `terlewati` sudah disiapkan di basis data tetapi belum diproses.
- Jawaban per poin uji belum tersimpan di basis data (hanya di PDF).
- Pesan sukses setelah simpan checklist selalu menyebut "PDF terunggah ke Drive" walaupun unggah gagal (KF-09, KNF-06).
- Validasi login dan checklist petugas ditulis langsung di controller, tidak memakai `FormRequest` seperti modul admin
  (Gambar 4.30 hanya memuat `FormRequest` modul admin).
