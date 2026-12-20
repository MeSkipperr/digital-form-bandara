# BAB VI PENGUJIAN SISTEM

## 6.1 Gambaran Pengujian Sistem

Setelah Sistem Informasi Monitoring Peralatan Keamanan Penerbangan selesai dikembangkan, dilakukan proses pengujian untuk memastikan fungsi-fungsi utama sistem dapat berjalan sesuai dengan kebutuhan fungsional yang telah ditentukan pada BAB II. Pengujian dilakukan terhadap fungsi utama sistem, yaitu login dan logout, pengelolaan data master oleh admin, pembuatan daftar pemeriksaan harian oleh Penjadwal Sistem, pemeriksaan alat oleh petugas mulai dari pemindaian kode QR hingga pengisian checklist, pengarsipan dokumen PDF hasil pemeriksaan ke Google Drive, serta penyajian riwayat dan dasbor. Pengujian dilakukan secara otomatis menggunakan feature test PHPUnit (110 test lulus dengan 439 assertion) dan secara langsung dengan mencoba alur petugas pada aplikasi. Hasil pengujian digunakan untuk mengetahui apakah terdapat kesalahan pada sistem dan menjadi dasar untuk melakukan perbaikan.
