# BAB II ANALISIS KEBUTUHAN PERANGKAT LUNAK

Kebutuhan perangkat lunak diturunkan dari masalah, tujuan, ruang lingkup, dan aktor pada BAB I. Kebutuhan fungsional menjelaskan apa yang harus dapat dilakukan sistem, sedangkan kebutuhan nonfungsional menjelaskan kualitas dan kondisi yang harus dipenuhi sistem. Kebutuhan ini menjadi dasar seluruh model pada BAB IV dan pengujian pada BAB VI.

## 2.1 Kebutuhan Fungsional

Kebutuhan fungsional sistem terdiri atas dua belas fungsi (KF-01 sampai KF-12) yang diturunkan dari proses dan aktor pada BAB I, seperti ditunjukkan pada Tabel 2.1. Aktor pada kolom Aktor sama dengan aktor pada subbab 1.3.

**Tabel 2.1 Kebutuhan Fungsional**

| ID | Kebutuhan Fungsional | Aktor | Deskripsi |
| --- | --- | --- | --- |
| KF-01 | Login & Logout | Admin, Petugas | Sistem mengautentikasi pengguna aktif dengan username dan kata sandi, mengarahkan ke dasbor admin atau beranda petugas sesuai peran, dan mengakhiri sesi saat logout |
| KF-02 | Mengelola Pengguna | Admin | Sistem dapat menambah, mengubah (termasuk reset kata sandi), menonaktifkan/mengaktifkan, mencari, dan menampilkan akun pengguna. Akun tidak dapat dihapus |
| KF-03 | Mengelola Kategori Alat | Admin | Sistem dapat menambah, mengubah, dan menghapus kategori alat; kategori yang masih dipakai harus dipindahkan ke kategori lain sebelum dihapus |
| KF-04 | Mengelola Alat & Mengunduh QR | Admin | Sistem dapat menambah, menampilkan detail, mengubah, menghapus, mencari, dan memfilter alat berdasarkan kategori dan status, serta menyediakan kode QR berisi ID alat untuk diunduh (JPG) dan dicetak |
| KF-05 | Mengelola Template Form & Poin Uji | Admin | Sistem dapat menambah, mengubah, dan menghapus template form per kategori beserta gambar panduan, serta poin uji (tugas) di dalam setiap template |
| KF-06 | Memasang Form ke Alat | Admin | Sistem dapat memasang satu atau lebih template form yang sekategori ke alat dan melepasnya kapan saja; riwayat terisi tetap tersimpan |
| KF-07 | Membuat Daftar Pemeriksaan Harian | Penjadwal Sistem | Setiap 00.00 WITA sistem membuat riwayat berstatus tertunda untuk setiap form yang terpasang pada alat |
| KF-08 | Melakukan Pemeriksaan Alat | Petugas | Petugas memindai QR alat, mengisi setiap poin uji (Terpenuhi/Tidak) dan catatan; sistem menyimpan hasil dan memperbarui status alat. Setelah tersimpan, sistem menjalankan KF-09 |
| KF-09 | Mengarsipkan Hasil Pemeriksaan (PDF & Google Drive) | Google Drive (sekunder); dipicu dari KF-08 oleh Petugas | Setelah checklist tersimpan, sistem membuat dokumen PDF hasil pemeriksaan, menyimpannya di server, dan mengunggahnya ke folder Google Drive. Kegagalan unggah dicatat ke log dan tidak membatalkan data pemeriksaan |
| KF-10 | Melihat Riwayat Pemeriksaan Pribadi | Petugas | Sistem menampilkan riwayat pemeriksaan milik petugas yang login, dengan filter Hari Ini / 30 Hari Terakhir |
| KF-11 | Melihat Riwayat Pengecekan | Admin | Sistem menampilkan seluruh riwayat dengan pencarian, filter kategori dan status, serta detail |
| KF-12 | Melihat Dasbor | Admin | Sistem menampilkan ringkasan status alat, jumlah form per hari (7/30 hari), progres pemeriksaan hari ini, dan pengguna aktif |

Rincian input, proses, dan output setiap kebutuhan fungsional ditunjukkan pada Tabel 2.2.

**Tabel 2.2 Rincian Input, Proses, dan Output Kebutuhan Fungsional**

| ID | Input | Proses | Output |
| --- | --- | --- | --- |
| KF-01 | Username (id), kata sandi, ingat saya; klik logout | Login: cari pengguna aktif, cocokkan kata sandi (HMAC-SHA256 dan bcrypt), buat sesi. Logout: hapus sesi, regenerasi token | Dasbor admin atau beranda petugas, pesan galat seragam, atau halaman login setelah logout |
| KF-02 | Username, nama, peran, kata sandi, status aktif, kata kunci cari | Validasi (username alpha_dash maksimal 20 karakter dan unik; kata sandi minimal 8 karakter), hash kata sandi, simpan | Daftar pengguna terbarui |
| KF-03 | Nama kategori; kategori tujuan saat hapus | Validasi dan simpan; saat hapus, pindahkan alat dan template ke kategori tujuan dalam satu transaksi | Daftar kategori terbarui |
| KF-04 | ID alat, kategori, model, lokasi, deskripsi; kata kunci dan filter; pilihan alat untuk QR | Validasi, simpan dengan status awal bagus; hapus dengan melepas form terpasang tanpa menghapus riwayat terisi; bangkitkan QR dari ID alat (lokal, bacon/bacon-qr-code) | Daftar/detail alat, file JPG QR |
| KF-05 | Nama form, kategori, gambar panduan; nama poin uji | Validasi, simpan gambar ke storage publik; simpan poin uji di bawah template | Daftar template form dan daftar tugas pada template |
| KF-06 | Alat, satu atau lebih template form | Periksa kategori sama dan belum terpasang; saat melepas, hapus riwayat tertunda dan pertahankan riwayat terisi | Daftar form pada alat |
| KF-07 | Waktu (00.00 WITA) | Ambil semua form_alat terpasang per 500 baris, sisipkan riwayat tertunda, catat log | Baris riwayat_pengecekan berstatus tertunda |
| KF-08 | Gambar QR dari kamera; jawaban setiap poin uji (wajib semua); catatan (maksimal 1000 karakter, wajib bila ada poin "Tidak") | 1) Scan: ekstrak ID alat (ID polos atau segmen terakhir URL), validasi format, cek alat terdaftar, lalu enkripsi ID alat menjadi token pada URL. 2) Buka form: dekripsi token, cari alat dan form terpasang, lalu buka form (ID form berupa token terenkripsi). 3) Isi tugas: validasi; status hasil kurang_bagus bila ada satu "Tidak"; perbarui riwayat tertunda terbaru atau buat baru; perbarui status alat dalam satu transaksi. 4) Jalankan KF-09 | Riwayat tersimpan, status alat terbarui, pesan sukses; atau pesan alat tidak ditemukan/belum punya form |
| KF-09 | Riwayat yang baru tersimpan, data alat, template, poin uji, jawaban, catatan, petugas | Render Blade menjadi PDF (DomPDF, A4), simpan ke storage/app/public/laporan-pdf, unggah ke folder Google Drive lewat GoogleDriveService; kegagalan unggah dicatat ke log | File PDF di server dan di Google Drive |
| KF-10 | Filter (Hari Ini / 30 Hari Terakhir) | Ambil riwayat dengan id_pengguna sama dengan pengguna yang login dan status bukan tertunda; filter Hari Ini memakai tanggal hari ini, filter 30 Hari Terakhir mengambil riwayat sejak 30 hari ke belakang | Daftar riwayat dan detail catatan |
| KF-11 | Kata kunci, kategori, status, halaman | Query dan pagination | Tabel riwayat dan modal detail |
| KF-12 | Periode (7/30 hari) | Hitung agregat status alat, riwayat per tanggal, riwayat hari ini, dan pengguna aktif | Grafik donat, grafik garis, kartu ringkasan |

Setiap kebutuhan fungsional dapat ditelusuri melalui rantai KF, Use Case, Activity Diagram, Sequence Diagram, dan Class dengan nomor yang sama (rincian pada Tabel 4.15 di BAB IV). Contoh: KF-08 Melakukan Pemeriksaan Alat → UC-08 → AD-08 (Gambar 4.11) → SD-08 (Gambar 4.23) → PetugasController, Alat, KategoriAlat, FormAlat, TemplateForm, Tugas, RiwayatPengecekan, dan Pengguna.

KF-08 dan KF-09 dipisahkan karena penerimanya berbeda: KF-08 dilakukan oleh petugas, sedangkan KF-09 melibatkan aktor sekunder Google Drive. Pada use case diagram, UC-08 meng-include UC-09 sehingga bagi petugas tetap berupa satu alur (scan, isi tugas, arsip PDF). Memindai QR (UC-08a) adalah langkah dari KF-08, bukan kebutuhan tersendiri. KF-07 dilakukan oleh aktor Penjadwal Sistem (aktor waktu) karena berjalan otomatis melalui Laravel Scheduler tanpa tindakan pengguna.

## 2.2 Kebutuhan Nonfungsional

Kebutuhan nonfungsional dirumuskan secara spesifik dan dapat diperiksa, dikelompokkan menurut kategori keamanan, reliability, performance, usability, compatibility, maintainability, dan lingkungan perangkat keras/lunak. Setiap kebutuhan dilengkapi cara pemeriksaan agar dapat diuji, seperti ditunjukkan pada Tabel 2.3. Butir KNF-03, KNF-04, KNF-05, dan KNF-06 bagian (c) merupakan rancangan keamanan yang belum diimplementasikan, dan KNF-11 belum diukur; kondisi ini dievaluasi pada subbab 7.2.

**Tabel 2.3 Kebutuhan Nonfungsional**

| ID | Kategori | Kebutuhan Nonfungsional | KF terkait | Cara Pemeriksaan |
| --- | --- | --- | --- | --- |
| KNF-01 | Keamanan | Hanya pengguna dengan akun aktif yang dapat login; kata sandi disimpan dalam bentuk hash (HMAC-SHA256 dilanjutkan bcrypt), tidak pernah sebagai teks asli. | KF-01, KF-02 | Login dengan akun nonaktif harus ditolak; kolom kata_sandi_hash berisi hash, bukan teks asli. |
| KNF-02 | Keamanan | Pesan galat login tidak membedakan username salah, kata sandi salah, atau akun nonaktif. | KF-01 | Uji tiga skenario (username salah, kata sandi salah, akun nonaktif); pesan galat harus sama. |
| KNF-03 | Keamanan | Sistem membatasi akses rute berdasarkan peran: rute admin/* hanya untuk pengguna login berperan admin dan rute petugas/* hanya untuk pengguna login berperan petugas; akses tanpa login diarahkan ke halaman login dan akses lintas peran ditolak (HTTP 403). | KF-01 sampai KF-12 | Buka URL admin tanpa login dan sebagai petugas, serta URL petugas sebagai admin; semuanya harus ditolak. |
| KNF-04 | Keamanan | Percobaan login dibatasi maksimal 5 kali per alamat IP per menit; percobaan berikutnya ditolak dengan pesan untuk menunggu sebelum mencoba lagi, untuk mencegah tebak kata sandi (brute force). | KF-01 | Kirim 6 login salah dalam 1 menit dari IP yang sama; percobaan ke-6 harus ditolak. |
| KNF-05 | Keamanan | ID alat dan ID form pada URL halaman petugas disamarkan dengan hash atau encode sehingga tidak dapat ditebak atau diurutkan; nilai hash tetap dipetakan ke alat dan form yang benar di server. | KF-08 | Buka halaman form: URL tidak memuat ID asli; ubah satu karakter hash harus menghasilkan 404. |
| KNF-06 | Keamanan, Reliability | Pengiriman checklist divalidasi: (a) hanya poin uji milik template yang diterima, tugas tambahan yang disisipkan lewat inspect element diabaikan; (b) semua poin wajib diisi; (c) satu pengisian tidak tersimpan ganda bila tombol Simpan ditekan berulang atau form dikirim ulang (double submit). | KF-08 | Sisipkan jawaban[999] lewat inspect element, hapus satu jawaban, lalu tekan Simpan berulang kali; hanya satu riwayat yang terbentuk. |
| KNF-07 | Reliability | Penyimpanan hasil pemeriksaan dan pembaruan status alat terjadi dalam satu transaksi; bila gagal, tidak ada data yang tersimpan setengah. | KF-08 | Tinjau DB::transaction pada penyimpanan checklist; paksa galat di tengah proses dan pastikan tidak ada data setengah tersimpan. |
| KNF-08 | Reliability | Riwayat pemeriksaan yang sudah terisi tidak ikut terhapus ketika alat atau form dihapus, form dilepas dari alat, atau pengguna dihapus/dinonaktifkan. | KF-04, KF-05, KF-06, KF-11 | Hapus alat atau lepas form dari alat; riwayat pemeriksaan tetap tampil dengan tanda "-". |
| KNF-09 | Reliability | Kegagalan unggah ke Google Drive tidak menggagalkan penyimpanan pemeriksaan; salinan PDF tetap tersimpan di server dan galat dicatat ke log. | KF-09 | Matikan kredensial Google Drive lalu simpan checklist; data tetap tersimpan dan galat tercatat di log. |
| KNF-10 | Performance | Daftar data ditampilkan per halaman (pagination) dan pembuatan daftar pemeriksaan harian diproses bertahap (500 baris per batch). | KF-02, KF-04, KF-05, KF-07, KF-11 | Tinjau penggunaan pagination dan chunkById 500 baris; uji dengan data besar. |
| KNF-11 | Performance | Halaman form pemeriksaan terbuka dalam 3 detik setelah QR terbaca pada koneksi 4G (target yang diukur saat pengujian). | KF-08 | Ukur waktu dari QR terbaca sampai halaman form tampil. |
| KNF-12 | Usability | Halaman petugas dirancang untuk layar HP; setiap poin uji cukup dijawab dengan satu ketukan (Terpenuhi/Tidak) dan disertai gambar panduan. | KF-08, KF-10 | Uji pada HP: setiap poin uji dijawab dengan satu ketukan dan gambar panduan tampil. |
| KNF-13 | Usability | Sistem menampilkan pesan validasi yang jelas dalam Bahasa Indonesia, misalnya "Semua poin pengecekan wajib diisi." | KF-01 sampai KF-08 | Kirim form kosong; pesan validasi berbahasa Indonesia tampil. |
| KNF-14 | Compatibility | Sistem berjalan pada browser modern (Chrome, Edge, Firefox, Safari) di desktop dan Android/iOS; pemindaian QR membutuhkan izin kamera dan HTTPS. | KF-08 | Uji pada Chrome, Edge, Firefox, dan Safari di desktop serta Android/iOS. |
| KNF-15 | Maintainability | Isi checklist (form dan poin uji) dikelola sebagai data sehingga perubahan prosedur tidak memerlukan perubahan kode. | KF-05, KF-06 | Ubah poin uji; perubahan langsung tampil di form petugas tanpa mengubah kode. |
| KNF-16 | Lingkungan (HW/SW) | Server: PHP 8.3 atau lebih baru, Laravel 13, Composer, Node.js (build Vite), database SQLite/MySQL, Laravel Scheduler aktif (cron), dan kredensial Google Drive API. Klien: HP berkamera dengan koneksi internet. | KF-07, KF-08, KF-09 | Cocokkan dengan daftar instalasi server dan perangkat klien. |
