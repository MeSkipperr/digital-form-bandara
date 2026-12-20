# BAB I PENDAHULUAN

## 1.1 Deskripsi dan Latar Belakang Sistem

Unit keamanan bandara mengoperasikan peralatan keamanan penerbangan yang harus dijaga kelayakannya. Berdasarkan hasil diskusi dengan petugas, setiap alat diperiksa setiap hari berdasarkan sejumlah poin uji. Hasil pemeriksaan ditulis atau dicentang pada formulir kertas, kemudian kertas diarsipkan dan sesekali direkap secara manual.

Cara kerja tersebut menimbulkan beberapa permasalahan: (1) pencatatan rawan salah dan formulir tidak terisi lengkap, (2) format rekap tidak seragam, (3) kondisi dan riwayat setiap alat sulit dicari, (4) pemeriksaan yang terlewat tidak meninggalkan jejak, (5) laporan kondisi alat kepada admin lambat diperoleh, dan (6) arsip kertas dapat hilang serta nama pemeriksa tidak selalu jelas.

Dampaknya, alat yang tidak layak berpeluang tetap beroperasi, pemeriksaan penumpang dapat terhambat, dan perawatan bersifat reaktif karena kerusakan baru diketahui setelah terjadi gangguan. Karena itu pencatatan pemeriksaan perlu dilakukan secara terpusat, seragam, dapat ditelusuri, dan dapat dipantau secara langsung.

Sebagai solusi, dikembangkan Sistem Informasi Monitoring Peralatan Keamanan Penerbangan berbasis web. Petugas memindai kode QR alat melalui HP dan mengisi checklist digital yang sesuai dengan jenis alat. Sistem membuat daftar pemeriksaan harian secara otomatis dan menandai pemeriksaan hari sebelumnya yang tidak dikerjakan sebagai terlewati, memperbarui status kelayakan alat dari hasil pemeriksaan, membuat dokumen PDF hasil pemeriksaan dan mengunggahnya ke Google Drive. Admin mengelola data master (pengguna, kategori, alat, template form, dan poin uji) serta memantau kondisi peralatan melalui dasbor dan riwayat pemeriksaan. Petugas dapat melihat riwayat pemeriksaannya sendiri.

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

Manfaat yang diharapkan: bagi petugas, pemeriksaan menjadi lebih cepat karena tidak perlu menulis tangan dan petugas dapat melihat riwayat pemeriksaannya sendiri. Bagi admin, kondisi alat dan progres harian terpantau dan prosedur uji cukup diubah melalui template form. Bagi bandara dan pengguna jasa, alat yang tidak layak lebih cepat diketahui sehingga pelayanan pemeriksaan penumpang tetap lancar.

### 1.2.2 Ruang Lingkup Sistem

Ruang lingkup sistem mencakup proses pemeriksaan harian peralatan keamanan penerbangan, mulai dari penyiapan data oleh admin sampai pengarsipan hasil pemeriksaan. Admin dan petugas masuk ke sistem dengan username dan kata sandi. Admin mengelola akun pengguna, kategori alat, data alat beserta kode QR-nya, template form beserta poin uji dan gambar panduan, serta pemasangan form pada alat yang sekategori.

Setiap pukul 00.00 WITA, sistem menandai pemeriksaan hari sebelumnya yang tidak dikerjakan sebagai terlewati, lalu membuat daftar pemeriksaan baru berstatus tertunda untuk setiap form yang terpasang pada alat. Petugas memindai kode QR alat melalui kamera HP, memilih bagian bila alat memiliki lebih dari satu form terjadwal pada hari itu, kemudian mengisi checklist dan catatan. Setelah checklist tersimpan, sistem memperbarui status kelayakan alat, membuat dokumen PDF hasil pemeriksaan, menyimpannya di server, dan mengunggahnya ke Google Drive. Admin memantau kondisi alat melalui dasbor dan riwayat pemeriksaan, sedangkan petugas melihat riwayat pemeriksaannya sendiri.

Data yang dikelola sistem meliputi kategori alat, alat, template form, poin uji, pemasangan form pada alat, pengguna, riwayat pemeriksaan, berkas gambar panduan, dan berkas PDF hasil pemeriksaan.

Sistem memiliki beberapa batasan. Pemeriksaan yang ditangani hanya pemeriksaan harian alat keamanan penerbangan, bukan seluruh fasilitas bandara. Setiap poin uji hanya dijawab dengan dua pilihan, yaitu Terpenuhi atau Tidak. Status alat ditentukan otomatis dari hasil pemeriksaan dan tidak dapat diisi secara manual. Sistem berbasis web, dan halaman petugas dirancang untuk HP yang memiliki kamera dan koneksi internet. Kamera hanya dapat dipakai melalui akses HTTPS. Akun pengguna dibuat oleh admin, sehingga tidak tersedia pendaftaran mandiri.

Sistem tidak mencakup pengelolaan perbaikan alat, suku cadang, maupun pengadaan alat. Sistem juga tidak mengirim notifikasi kepada admin, tidak menyediakan ekspor rekap periode, dan tidak menyediakan filter rentang tanggal pada halaman admin. Akun pengguna tidak dapat dihapus, dan riwayat pemeriksaan tidak dapat diubah atau dihapus melalui antarmuka karena riwayat tersebut menjadi bukti pemeriksaan. Unggah foto bukti pada setiap pemeriksaan juga tidak tersedia.

## 1.3 Identifikasi Pengguna/Aktor Sistem

Sistem melibatkan dua aktor manusia dan dua aktor non-manusia sebagaimana ditunjukkan pada Tabel 1.1, lalu dijelaskan hubungan tiap aktor dengan sistem.

**Tabel 1.1 Pengguna/Aktor Sistem**

| No | Pengguna/Aktor | Deskripsi | Aktivitas Utama |
| --- | --- | --- | --- |
| 1 | Admin | Aktor utama (manusia): pengelola sistem dan pemantau kondisi peralatan | Mengelola pengguna, kategori alat, alat, QR, template form dan tugas, serta pemasangan form. Melihat riwayat dan dasbor |
| 2 | Petugas | Aktor utama (manusia): petugas keamanan yang melakukan pemeriksaan harian alat di lapangan menggunakan HP | Login, memindai QR alat, memilih bagian bila alat punya lebih dari satu form hari ini, mengisi checklist dan catatan, melihat riwayat pemeriksaan sendiri |
| 3 | Penjadwal Sistem (aktor waktu) | Proses otomatis Laravel Scheduler yang berjalan tanpa antarmuka | Menandai riwayat tertunda hari sebelumnya sebagai terlewati dan membuat daftar pemeriksaan harian berstatus tertunda setiap 00.00 WITA |
| 4 | Google Drive (aktor sekunder / sistem eksternal) | Layanan penyimpanan dokumen (sistem eksternal) | Menerima unggahan PDF hasil pemeriksaan yang dikirim sistem setelah petugas menyimpan checklist |

Admin berinteraksi melalui panel web pada komputer. Admin menyiapkan semua data yang dibutuhkan petugas (alat, QR, form) dan memantau hasil pemeriksaan. Petugas berinteraksi melalui HP. Petugas tidak mengelola data master, hanya mencatat hasil pemeriksaan, dan identitasnya tercatat otomatis dari akun. Penjadwal Sistem tidak memiliki antarmuka. Ia memicu pembuatan daftar pemeriksaan harian dan menandai pemeriksaan hari sebelumnya yang tidak dikerjakan sebagai terlewati, sehingga pemeriksaan yang belum dikerjakan terlihat. Google Drive adalah sistem eksternal penerima arsip PDF. Ia tidak memulai interaksi sendiri, melainkan menerima unggahan dari sistem setiap kali petugas menyimpan checklist. Keempat aktor ini dipakai dengan nama yang sama pada kebutuhan fungsional (BAB II), use case diagram (BAB IV), swimlane flowmap dan activity diagram, serta lifeline sequence diagram.
