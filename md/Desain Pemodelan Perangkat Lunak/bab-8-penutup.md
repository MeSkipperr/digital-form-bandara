# BAB VIII PENUTUP

## 8.1 Kesimpulan

Berdasarkan hasil analisis dan perancangan, telah dihasilkan Sistem Informasi Monitoring Peralatan Keamanan Penerbangan berbasis web untuk menggantikan pencatatan pemeriksaan harian alat X-Ray, ETD, HHMD, dan WTMD yang sebelumnya menggunakan formulir kertas. Rancangan meliputi dua belas kebutuhan fungsional dan enam belas kebutuhan nonfungsional, pemodelan proses dan sistem (flowmap serta use case, activity, sequence, dan class diagram yang saling terhubung untuk setiap kebutuhan fungsional), rancangan basis data tujuh tabel, arsitektur monolitik MVC berbasis Laravel, serta rancangan antarmuka untuk admin dan petugas. Sistem memungkinkan petugas mencatat pemeriksaan melalui pemindaian kode QR dan checklist digital, membuat daftar pemeriksaan harian secara otomatis, memperbarui status kelayakan alat, mengarsipkan hasil dalam bentuk PDF di Google Drive, serta menyajikan riwayat dan dasbor bagi admin. Rancangan tersebut telah diwujudkan dalam aplikasi untuk seluruh kebutuhan fungsional, sedangkan butir keamanan lanjutan masih berupa rencana dan menjadi dasar penyempurnaan pada tahap berikutnya.

## 8.2 Saran/Pengembangan Selanjutnya

Setelah tahap perancangan, pengembangan sistem dilanjutkan dengan alur Implementasi, Pengujian, Evaluasi, dan Penyempurnaan. Pengembangan yang disarankan pada tahap berikutnya adalah sebagai berikut.

1. Membatasi akses rute berdasarkan peran (KNF-03): rute admin hanya untuk peran admin dan rute petugas hanya untuk peran petugas, melalui middleware autentikasi dan pemeriksaan peran.
2. Membatasi percobaan login maksimal 5 kali per alamat IP per menit untuk mencegah tebak kata sandi (KNF-04).
3. Menyamarkan ID alat dan ID form pada URL halaman petugas dengan hash atau encode agar tidak dapat ditebak (KNF-05).
4. Mencegah pengiriman ganda checklist di sisi server, misalnya dengan token sekali pakai per pengisian dan pembatasan laju pada rute simpan, sehingga satu pengisian hanya menghasilkan satu riwayat dan satu PDF (KNF-06 bagian c).
5. Menandai pemeriksaan hari sebelumnya yang tidak dikerjakan sebagai terlewati dan mengirim notifikasi kepada admin.
6. Menyimpan jawaban setiap poin uji ke basis data agar butir yang sering tidak terpenuhi dapat dianalisis.
7. Menambahkan filter rentang tanggal dan ekspor laporan (PDF/Excel) pada halaman riwayat admin.
8. Menambahkan unggah foto bukti pada setiap pemeriksaan.
9. Menyelaraskan zona waktu aplikasi ke WITA dan membuat pembuatan daftar pemeriksaan harian bersifat idempoten.
10. Menyediakan input ID alat secara manual bila kamera tidak dapat digunakan.
11. Menambah pengujian otomatis untuk alur petugas (login, pemindaian QR, penyimpanan checklist) dan untuk pengarsipan PDF ke Google Drive, serta mengukur waktu buka form pemeriksaan (KNF-11).
12. Menyesuaikan pesan sukses setelah penyimpanan checklist agar mencerminkan hasil unggah ke Google Drive yang sebenarnya.

# DAFTAR PUSTAKA

Fowler, M. (2004). UML Distilled: A Brief Guide to the Standard Object Modeling Language (3rd ed.). Addison-Wesley.

Laravel. Laravel Documentation. https://laravel.com/docs

Pressman, R. S., & Maxim, B. R. (2020). Software Engineering: A Practitioner's Approach (9th ed.). McGraw-Hill Education.

Rosa, A. S., & Shalahuddin, M. (2018). Rekayasa Perangkat Lunak Terstruktur dan Berorientasi Objek. Informatika.

Sommerville, I. (2016). Software Engineering (10th ed.). Pearson Education.

Google. Google Drive API Documentation. https://developers.google.com/drive/api

# LAMPIRAN

Lampiran 1. Tangkapan layar (screenshot) aplikasi untuk halaman admin dan petugas. [isi: sisipkan screenshot]

Lampiran 2. Tautan repositori kode sumber: [isi: tautan repositori]

Lampiran 3. Tautan prototype Figma (design system, halaman admin, dan halaman petugas): [isi: tautan Figma]

Lampiran 4. Hasil pengujian otomatis (php artisan test): 104 test lulus dengan 422 assertion.

Lampiran 5. Dokumentasi diskusi dengan petugas bandara: [isi: foto atau catatan diskusi]
