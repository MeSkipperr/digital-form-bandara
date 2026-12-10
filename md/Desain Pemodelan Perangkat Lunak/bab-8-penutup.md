# BAB VIII — Penutup (Analisis Konteks)

> Format menyebut BAB VI–VIII dibuat **sederhana**; fokus mata kuliah ada di analisis, pemodelan, dan perancangan.
> Rubrik terkait (Tugas): Kualitas dokumentasi 5% (keseluruhan laporan).

## 8.1 Kesimpulan

### Yang diminta format
Sistem yang dirancang, masalah yang diselesaikan, hasil utama perancangan, kesiapan untuk tahap pengembangan.

### Draf isi
> Berdasarkan hasil analisis dan perancangan, telah dihasilkan rancangan Sistem Informasi Monitoring Peralatan
> Keamanan Penerbangan berbasis web untuk menggantikan pencatatan pemeriksaan harian alat X-Ray, ETD, HHMD, dan WTMD
> yang sebelumnya menggunakan formulir kertas. Rancangan meliputi dua belas kebutuhan fungsional dan tiga belas
> kebutuhan nonfungsional, pemodelan proses dan sistem (flowmap, serta use case, activity, sequence, dan class diagram yang saling terhubung untuk setiap kebutuhan fungsional),
> rancangan basis data tujuh tabel, arsitektur monolitik MVC berbasis Laravel, serta rancangan antarmuka untuk admin
> dan petugas. Sistem memungkinkan petugas mencatat pemeriksaan melalui pemindaian kode QR dan checklist digital,
> membuat daftar pemeriksaan harian secara otomatis, memperbarui status kelayakan alat, mengarsipkan hasil dalam
> bentuk PDF di Google Drive, dan menyajikan riwayat serta dasbor bagi admin. Rancangan tersebut telah diwujudkan
> dalam aplikasi dan dapat menjadi dasar penyempurnaan pada tahap berikutnya.

Angka (12 KF, 13 KNF, 7 tabel, 12 use case, 12 activity, 12 sequence) sudah sesuai BAB II, IV, dan V; sesuaikan lagi bila ada perubahan.

## 8.2 Saran/Pengembangan Selanjutnya

### Yang diminta format
Gambaran tahap setelah perancangan: `Implementasi → Pengujian → Evaluasi → Pengembangan/Penyempurnaan`.

### Draf isi (diambil dari celah nyata di kode)
1. Membatasi akses halaman admin dengan middleware autentikasi dan pemeriksaan peran.
2. Menandai pemeriksaan hari sebelumnya yang tidak dikerjakan sebagai `terlewati` dan mengirim notifikasi ke admin.
3. Menyimpan jawaban per poin uji ke basis data agar butir yang sering gagal dapat dianalisis.
4. Menambahkan filter rentang tanggal dan ekspor laporan (PDF/Excel) di halaman riwayat admin.
5. Menambahkan unggah foto bukti per pemeriksaan.
6. Menyelaraskan zona waktu aplikasi ke WITA dan membuat pembuatan daftar harian idempoten.
7. Menyediakan input ID alat manual bila kamera tidak dapat digunakan.
8. Menambah pengujian otomatis untuk alur petugas (login, scan, simpan checklist) dan KF-09 (PDF & Google Drive).
9. Menyesuaikan pesan sukses agar mencerminkan hasil unggah Google Drive yang sebenarnya.
