# BAB VII INTEGRASI DAN EVALUASI HASIL SISTEM

## 7.1 Integrasi Hasil Perancangan

Hasil analisis kebutuhan dan pemodelan pada BAB II dan BAB IV menjadi dasar implementasi sistem. Rancangan basis data pada BAB V diwujudkan sebagai migration Laravel untuk tujuh tabel, Class Diagram diwujudkan sebagai model Eloquent (Pengguna, KategoriAlat, Alat, TemplateForm, Tugas, FormAlat, RiwayatPengecekan), alur pada Activity dan Sequence Diagram diwujudkan dalam controller, dan rancangan antarmuka diwujudkan sebagai halaman Blade untuk admin dan petugas. Komponen tersebut diintegrasikan dengan layanan pendukung, yaitu penjadwal harian, pembuat PDF, dan Google Drive, sehingga membentuk satu sistem yang dapat digunakan. Pemetaan rancangan ke implementasi ditunjukkan pada Tabel 7.1.

**Tabel 7.1 Pemetaan Rancangan ke Implementasi**

| Rancangan | Implementasi |
| --- | --- |
| ERD dan rancangan basis data | database/migrations/* |
| Class Diagram model data (Gambar 4.28) | app/Models/* |
| Class Diagram akses dan pengguna (Gambar 4.29) | app/Http/Controllers/Auth/LoginController.php, app/Http/Controllers/Admin/PenggunaController.php, Store/UpdatePenggunaRequest |
| Class Diagram kategori, alat, dan pemasangan form (Gambar 4.30) | app/Http/Controllers/Admin/KategoriAlatController.php, AlatController.php, FormAlatController.php, dan FormRequest terkait pada app/Http/Requests/* |
| Class Diagram template form dan poin uji (Gambar 4.31) | app/Http/Controllers/Admin/TemplateFormController.php, TugasController.php, dan FormRequest terkait pada app/Http/Requests/* |
| Class Diagram pemeriksaan dan pengarsipan (Gambar 4.32) | app/Http/Controllers/PetugasController.php, app/Console/Commands/GenerateRiwayatPengecekanHarian.php, app/Services/GoogleDriveService.php |
| Class Diagram riwayat dan dasbor (Gambar 4.33) | app/Http/Controllers/Admin/RiwayatPengecekanController.php, DasborController.php, dan PetugasController::beranda |
| Activity dan Sequence Diagram | Method pada app/Http/Controllers/* dan GenerateRiwayatPengecekanHarian::handle |
| Navigasi dan rancangan halaman | routes/web.php, resources/views/admin/*, resources/views/petugas/* |

Selain pemetaan menurut jenis rancangan, setiap kebutuhan fungsional dapat ditelusuri sampai ke rute, controller, view, dan pengujiannya seperti ditunjukkan pada Tabel 7.2.

**Tabel 7.2 Pemetaan Kebutuhan Fungsional ke Implementasi dan Pengujian**

| KF | Rute | Controller / Class | View | Pengujian |
| --- | --- | --- | --- | --- |
| KF-01 | /, login.post, logout | LoginController | auth/login | Manual |
| KF-02 | admin/pengguna | PenggunaController | admin/pengguna/* | PenggunaControllerTest |
| KF-03 | admin/kategori-alat | KategoriAlatController | Modal pada admin/alat/* dan admin/form/* | KategoriAlatControllerTest |
| KF-04 | admin/alat, admin/alat/{alat} | AlatController, komponen qr-code | admin/alat/index, admin/alat/show | AlatControllerTest, QrCodeComponentTest |
| KF-05 | admin/form, admin/form/{templateForm}/tugas | TemplateFormController, TugasController | admin/form/* | TemplateFormControllerTest, TugasControllerTest |
| KF-06 | admin/alat/{alat}/form | FormAlatController | admin/alat/form, admin/alat/task | FormAlatControllerTest |
| KF-07 | riwayat-pengecekan:generate (routes/console.php) | GenerateRiwayatPengecekanHarian | Tidak ada (hasil tampil pada KF-10 sampai KF-12) | GenerateRiwayatPengecekanHarianTest |
| KF-08 | petugas/scan, petugas/cek/{kode_alat}, petugas/form/{formAlat} | PetugasController | petugas/scan, petugas/pilih-bagian, petugas/form-pengecekan | Manual |
| KF-09 | Bagian dari petugas.simpan | PetugasController::simpanForm, GoogleDriveService | petugas/pdf-hasil-pengecekan | Manual |
| KF-10 | petugas/beranda | PetugasController::beranda | petugas/beranda | Manual |
| KF-11 | admin/riwayat | RiwayatPengecekanController | admin/riwayat/index | RiwayatPengecekanControllerTest |
| KF-12 | admin/dasbor | DasborController | admin/dasbor | DasborControllerTest |

## 7.2 Evaluasi Konsistensi Sistem

Setelah sistem dikembangkan, dilakukan evaluasi untuk memastikan fungsi, proses, data, dan antarmuka yang diimplementasikan sesuai dengan kebutuhan dan rancangan. Evaluasi dilakukan dengan mencocokkan setiap kebutuhan fungsional dengan halaman dan proses pada sistem, mencocokkan Class Diagram dan ERD dengan struktur basis data, serta mencocokkan rancangan antarmuka dengan tampilan aplikasi. Aktor (Admin, Petugas, Penjadwal Sistem, Google Drive) dan nomor KF-01 sampai KF-12 dipakai sama pada kebutuhan, use case, activity, sequence, class, halaman, dan pengujian.

Hasil evaluasi menunjukkan setiap kebutuhan fungsional telah memiliki rute atau perintah penjadwal, controller, dan keluaran yang sesuai dengan rancangan. Pemeriksaan terhadap kebutuhan nonfungsional menunjukkan bahwa butir keamanan lanjutan belum diimplementasikan dan target waktu buka form belum diukur. Catatan penyempurnaan yang ditemukan selama evaluasi adalah sebagai berikut.

1. Halaman admin belum dibatasi middleware autentikasi dan peran, dan halaman petugas belum memeriksa peran (KNF-03).
2. Belum ada pembatasan percobaan login maksimal 5 kali per alamat IP per menit sehingga kata sandi dapat ditebak berulang (KNF-04).
3. URL halaman petugas masih memuat ID alat asli dan ID form yang berurutan sehingga mudah ditebak (KNF-05).
4. Pencegahan pengiriman ganda checklist baru di sisi klien (tombol dinonaktifkan); request yang dikirim ulang tetap membuat riwayat dan PDF kedua (KNF-06 bagian c). Penolakan tugas sisipan dan kewajiban mengisi semua poin sudah berjalan.
5. Target waktu buka form 3 detik pada koneksi 4G belum pernah diukur (KNF-11).
6. Zona waktu aplikasi masih UTC, sedangkan penjadwal berjalan pada zona waktu WITA.
7. Status terlewati sudah disiapkan pada basis data tetapi belum diproses oleh sistem.
8. Jawaban setiap poin uji belum disimpan di basis data (hanya status gabungan dan catatan); rincian jawaban tercantum pada dokumen PDF.
9. Pesan sukses setelah penyimpanan checklist selalu menyebut PDF terunggah ke Drive walaupun unggahan gagal (KF-09, KNF-09).
10. Validasi login dan checklist petugas ditulis langsung di controller, tidak memakai FormRequest seperti pada modul admin.
