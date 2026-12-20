# BAB VII INTEGRASI DAN EVALUASI HASIL SISTEM

## 7.1 Integrasi Hasil Perancangan

Hasil analisis kebutuhan dan pemodelan pada BAB II dan BAB IV digunakan sebagai dasar dalam proses implementasi sistem. Rancangan basis data pada BAB V diwujudkan sebagai tujuh tabel, Class Diagram diwujudkan sebagai model data (Pengguna, KategoriAlat, Alat, TemplateForm, Tugas, FormAlat, RiwayatPengecekan), alur pada Activity Diagram dan Sequence Diagram diwujudkan dalam controller, dan rancangan antarmuka diwujudkan sebagai halaman admin dan petugas sesuai arsitektur monolitik MVC Laravel. Komponen tersebut kemudian diintegrasikan dengan penjadwal harian, pembuat dokumen PDF, dan Google Drive sehingga membentuk sebuah sistem yang dapat digunakan.

## 7.2 Evaluasi Konsistensi Sistem

Setelah sistem dikembangkan, dilakukan evaluasi untuk memastikan bahwa fungsi, proses, data, dan antarmuka yang diimplementasikan telah sesuai dengan kebutuhan dan rancangan sistem yang telah dibuat. Evaluasi dilakukan dengan mencocokkan kebutuhan fungsional dengan halaman dan proses pada sistem, mencocokkan Class Diagram dan ERD dengan struktur basis data, serta mencocokkan rancangan antarmuka dengan tampilan aplikasi. Aktor (Admin, Petugas, Penjadwal Sistem, dan Google Drive) serta nomor KF-01 sampai KF-12 digunakan secara sama pada kebutuhan, pemodelan, rancangan, dan implementasi. Kebutuhan nonfungsional keamanan KNF-03, KNF-04, KNF-05, dan KNF-06 bagian (c) juga sudah sesuai dengan kode: middleware CekPeran membatasi rute berdasarkan peran, rute login dibatasi throttle:5,1, ID pada URL petugas berupa token terenkripsi, dan pengiriman ganda checklist dalam 15 detik tidak disimpan ulang. Bagian yang masih perlu disempurnakan dari hasil evaluasi ini menjadi bahan pengembangan selanjutnya pada BAB VIII.
