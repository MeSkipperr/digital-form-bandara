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
| Class Diagram | `app/Models/*`, `app/Services/GoogleDriveService.php` |
| Activity & Sequence | `app/Http/Controllers/*`, `app/Console/Commands/GenerateRiwayatPengecekanHarian.php` |
| Navigasi & rancangan halaman | `routes/web.php`, `resources/views/admin/*`, `resources/views/petugas/*` |

## 7.2 Evaluasi Konsistensi Sistem

### Yang diminta format
Cukup menjelaskan bahwa setelah dikembangkan, hasil implementasi diperiksa kesesuaiannya dengan rancangan dan
kebutuhan. Tidak perlu tabel traceability mendalam.

### Draf isi
> Setelah sistem dikembangkan, dilakukan evaluasi untuk memastikan fungsi, proses, data, dan antarmuka yang
> diimplementasikan sesuai dengan kebutuhan dan rancangan. Evaluasi dilakukan dengan mencocokkan setiap kebutuhan
> fungsional dengan halaman dan proses pada sistem, mencocokkan Class Diagram dan ERD dengan struktur basis data,
> serta mencocokkan rancangan antarmuka dengan tampilan aplikasi.

Temuan evaluasi yang **jujur** dapat disebut (dan dibawa ke saran):
- Halaman admin belum dibatasi middleware autentikasi dan peran (KNF-02).
- Zona waktu aplikasi masih UTC, sedangkan penjadwal memakai WITA.
- Status `terlewati` sudah disiapkan di basis data tetapi belum diproses.
- Jawaban per poin uji belum tersimpan di basis data (hanya di PDF).
