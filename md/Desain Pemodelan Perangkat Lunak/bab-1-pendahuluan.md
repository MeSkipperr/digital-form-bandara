# BAB I PENDAHULUAN

## 1.1 Deskripsi dan Latar Belakang Sistem

Unit keamanan bandara mengoperasikan peralatan screening keamanan, yaitu X-Ray, ETD (Explosive Trace Detector), HHMD (Hand Held Metal Detector), dan WTMD (Walk Through Metal Detector). Berdasarkan hasil diskusi dengan petugas, setiap alat diperiksa setiap hari berdasarkan sejumlah poin uji. Hasil pemeriksaan ditulis atau dicentang pada formulir kertas, kemudian kertas diarsipkan dan sesekali direkap secara manual.

Cara kerja tersebut menimbulkan beberapa permasalahan: (1) pencatatan rawan salah dan formulir tidak terisi lengkap; (2) format rekap tidak seragam; (3) kondisi dan riwayat setiap alat sulit dicari; (4) pemeriksaan yang terlewat tidak meninggalkan jejak; (5) laporan kondisi alat kepada admin lambat diperoleh; dan (6) arsip kertas dapat hilang serta nama pemeriksa tidak selalu jelas.

Dampaknya, alat yang tidak layak berpeluang tetap beroperasi, pemeriksaan penumpang dapat terhambat, dan perawatan bersifat reaktif karena kerusakan baru diketahui setelah terjadi gangguan. Karena itu pencatatan pemeriksaan perlu dilakukan secara terpusat, seragam, dapat ditelusuri, dan dapat dipantau secara langsung.

Sebagai solusi, dikembangkan Sistem Informasi Monitoring Peralatan Keamanan Penerbangan berbasis web. Petugas memindai kode QR alat melalui HP dan mengisi checklist digital yang sesuai dengan jenis alat. Sistem membuat daftar pemeriksaan harian secara otomatis, memperbarui status kelayakan alat dari hasil pemeriksaan, membuat dokumen PDF hasil pemeriksaan dan mengunggahnya ke Google Drive. Admin mengelola data master (pengguna, kategori, alat, template form, dan poin uji) serta memantau kondisi peralatan melalui dasbor dan riwayat pemeriksaan; petugas dapat melihat riwayat pemeriksaannya sendiri.

## 1.2 Tujuan dan Ruang Lingkup Sistem

Tujuan sistem menyatakan hasil yang diharapkan dari pengembangan, sedangkan ruang lingkup menyatakan batas pekerjaan agar pengembangan terarah dan konsisten dengan kebutuhan pada BAB II.

### 1.2.1 Tujuan Sistem

Tujuan pengembangan Sistem Informasi Monitoring Peralatan Keamanan Penerbangan adalah sebagai berikut.

1. Mempermudah petugas mencatat hasil pemeriksaan harian secara digital melalui pemindaian kode QR dan checklist pada perangkat seluler, sehingga form yang diisi selalu sesuai alat dan tidak ada poin uji yang terlewat.
2. Menyeragamkan format pemeriksaan untuk setiap jenis alat melalui template form yang dapat diubah admin tanpa mencetak ulang formulir.
3. Menyediakan informasi status kelayakan dan riwayat pemeriksaan setiap alat secara langsung berdasarkan hasil pemeriksaan terakhir.
4. Membantu admin mengetahui pemeriksaan yang belum dikerjakan setiap hari dan alat yang memiliki temuan kerusakan.
5. Menyajikan ringkasan kondisi seluruh peralatan dan progres pemeriksaan dalam satu dasbor.
6. Menjaga keutuhan dan ketertelusuran data pemeriksaan, termasuk identitas petugas, waktu pemeriksaan, dan dokumen PDF hasil pemeriksaan yang tersimpan di Google Drive.

Manfaat yang diharapkan: bagi petugas, pemeriksaan menjadi lebih cepat karena tidak perlu menulis tangan dan petugas dapat melihat riwayat pemeriksaannya sendiri; bagi admin, kondisi alat dan progres harian terpantau dan prosedur uji cukup diubah melalui template form; bagi bandara dan pengguna jasa, alat yang tidak layak lebih cepat diketahui sehingga pelayanan pemeriksaan penumpang tetap lancar.

### 1.2.2 Ruang Lingkup Sistem

Ruang lingkup sistem meliputi autentikasi pengguna, pengelolaan data pengguna, kategori alat, alat beserta kode QR-nya, template form dan poin uji, pemasangan form pada alat, pembuatan daftar pemeriksaan harian secara otomatis, pemindaian kode QR dan pengisian checklist pemeriksaan oleh petugas, pembaruan status kelayakan alat, pembuatan dokumen PDF hasil pemeriksaan yang disimpan ke Google Drive, serta penyajian riwayat pemeriksaan dan dasbor ringkasan bagi admin. Proses yang ditangani ditunjukkan pada Tabel 1.1.

**Tabel 1.1 Proses yang Ditangani Sistem**

| Aktor | Proses | KF |
| --- | --- | --- |
| Admin, Petugas | Login dan logout | KF-01 |
| Admin | Kelola pengguna (tambah, ubah, nonaktifkan, reset kata sandi, cari) | KF-02 |
| Admin | Kelola kategori alat (tambah, ubah, hapus dengan pemindahan) | KF-03 |
| Admin | Kelola alat (tambah, lihat detail, ubah, hapus, cari, filter kategori dan status) dan unduh QR alat (JPG) | KF-04 |
| Admin | Kelola template form (beserta gambar panduan) dan tugas/poin uji | KF-05 |
| Admin | Memasang dan melepas form pada alat (harus sekategori) | KF-06 |
| Penjadwal Sistem | Membuat riwayat tertunda untuk setiap form terpasang setiap 00.00 WITA | KF-07 |
| Petugas | Memindai QR alat, memilih bagian X-Ray (atas-bawah/samping), mengisi checklist dan catatan, menyimpan, dan memperbarui status alat | KF-08 |
| Google Drive (dipicu dari KF-08) | Membuat PDF hasil, menyimpannya di server, dan mengunggahnya ke Google Drive | KF-09 |
| Petugas | Beranda: riwayat pemeriksaan milik sendiri (hari ini / semua dalam 30 hari terakhir) | KF-10 |
| Admin | Melihat riwayat pengecekan (cari, filter kategori dan status, detail) | KF-11 |
| Admin | Melihat dasbor (status alat, form per hari 7/30 hari, progres hari ini, pengguna aktif) | KF-12 |

Data yang dikelola meliputi kategori alat, alat, template form, tugas (poin uji), form alat (pemasangan form pada alat), pengguna, riwayat pengecekan, file gambar panduan, dan file PDF hasil pemeriksaan. Pengguna yang dilayani adalah Admin dan Petugas (subbab 1.3).

Batasan sistem: (1) hanya pemeriksaan harian alat screening keamanan (X-Ray, ETD, HHMD, WTMD), bukan seluruh fasilitas bandara; (2) hasil setiap poin uji hanya dua pilihan, yaitu Terpenuhi atau Tidak; (3) status alat ditentukan otomatis dari hasil pemeriksaan (bagus atau perlu_perbaikan) dan tidak diisi manual; (4) sistem berbasis web, halaman petugas dirancang untuk HP dan membutuhkan kamera serta koneksi internet (HTTPS untuk kamera); (5) akun dibuat oleh admin dan tidak ada pendaftaran mandiri; (6) mekanisme keamanan lanjutan, yaitu pembatasan akses rute berdasarkan peran (KNF-03), pembatasan percobaan login (KNF-04), penyamaran ID pada URL (KNF-05), dan pencegahan pengiriman ganda checklist di sisi server (KNF-06 bagian c), baru berupa rancangan dan belum diimplementasikan (lihat subbab 2.2).

Sistem tidak mencakup pengelolaan perbaikan/maintenance, suku cadang, atau pengadaan alat; pengiriman notifikasi (email/WhatsApp) kepada admin; ekspor rekap periode (CSV/Excel) maupun filter rentang tanggal pada halaman admin; penghapusan akun pengguna serta pengubahan atau penghapusan riwayat dari antarmuka (riwayat bersifat bukti); unggah foto bukti per pemeriksaan; dan penandaan otomatis pemeriksaan yang terlewat sebagai status terlewati.

## 1.3 Identifikasi Pengguna/Aktor Sistem

Sistem melibatkan dua aktor manusia dan dua aktor non-manusia sebagaimana ditunjukkan pada Tabel 1.2, lalu dijelaskan hubungan tiap aktor dengan sistem.

**Tabel 1.2 Pengguna/Aktor Sistem**

| No | Pengguna/Aktor | Deskripsi | Aktivitas Utama |
| --- | --- | --- | --- |
| 1 | Admin | Aktor utama (manusia): pengelola sistem dan pemantau kondisi peralatan | Mengelola pengguna, kategori alat, alat, QR, template form dan tugas, serta pemasangan form; melihat riwayat dan dasbor |
| 2 | Petugas | Aktor utama (manusia): petugas keamanan yang melakukan pemeriksaan harian alat di lapangan menggunakan HP | Login, memindai QR alat, memilih bagian X-Ray, mengisi checklist dan catatan, melihat riwayat pemeriksaan sendiri |
| 3 | Penjadwal Sistem (aktor waktu) | Proses otomatis Laravel Scheduler yang berjalan tanpa antarmuka | Membuat daftar pemeriksaan harian berstatus tertunda setiap 00.00 WITA |
| 4 | Google Drive (aktor sekunder / sistem eksternal) | Layanan penyimpanan dokumen (sistem eksternal) | Menerima unggahan PDF hasil pemeriksaan yang dikirim sistem setelah petugas menyimpan checklist |

Admin berinteraksi melalui panel web pada komputer. Admin menyiapkan semua data yang dibutuhkan petugas (alat, QR, form) dan memantau hasil pemeriksaan. Petugas berinteraksi melalui HP; petugas tidak mengelola data master, hanya mencatat hasil pemeriksaan, dan identitasnya tercatat otomatis dari akun. Penjadwal Sistem tidak memiliki antarmuka; ia memicu pembuatan daftar pemeriksaan harian sehingga pemeriksaan yang belum dikerjakan terlihat. Google Drive adalah sistem eksternal penerima arsip PDF; ia tidak memulai interaksi sendiri, melainkan menerima unggahan dari sistem setiap kali petugas menyimpan checklist. Keempat aktor ini dipakai dengan nama yang sama pada kebutuhan fungsional (BAB II), use case diagram (BAB IV), swimlane flowmap dan activity diagram, serta lifeline sequence diagram.
