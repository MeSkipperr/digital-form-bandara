# Permasalahan pada Sistem dan Alur Lama

Dokumen ini merangkum permasalahan pada alur pemeriksaan harian alat screening keamanan bandara (X-Ray, ETD, HHMD, WTMD) sebelum ada aplikasi Digital Form Bandara. Aktor yang terlibat hanya **petugas** (melakukan pemeriksaan) dan **admin** (mengelola data dan memantau hasil).

Sumber: hasil diskusi dengan petugas bandara (`md/rangkuman.md` bagian 1.2 dan 2), diselaraskan dengan `md/laporan/latar-belakang.md` (P1–P6 = paragraf ke-1 sampai ke-6) dan `md/laporan/rumusan-masalah.md` (RM). Sebagian rincian masih berupa analisis dan perlu dikonfirmasi lewat wawancara atau observasi.

Alur lama secara singkat:

```text
Petugas membawa form kertas → memeriksa alat → mencentang / menulis tangan hasil
→ kertas diarsipkan → (kadang) direkap manual → saat dibutuhkan, tumpukan kertas dibuka kembali
```

Keterkaitan permasalahan:

```text
1 Pencatatan manual → 2 Data tidak terstruktur → 3 Info kondisi alat lambat
                                               → 4 Pemeriksaan terlewat, alat tidak layak tetap beroperasi
                                               → 5 Laporan untuk admin lambat
1 Pencatatan manual → 6 Arsip hilang dan sulit ditelusuri
```

---

1. Pencatatan hasil pemeriksaan harian masih manual menggunakan formulir kertas, sehingga rawan salah catat dan terisi tidak lengkap.

      Petugas menulis tangan hasil pemeriksaan di lembar kertas. Nama atau nomor alat bisa salah ditulis, poin uji bisa salah dicentang, form bisa terisi untuk alat yang keliru, dan form yang terisi sebagian tidak ada yang menegur.

      Yang perlu dibahas: berapa alat dan form yang diperiksa tiap hari, berapa lama satu pemeriksaan, dan kesalahan pencatatan apa yang paling sering terjadi.

      Solusi yang ditawarkan: petugas memindai QR berisi ID alat sehingga form yang terbuka pasti milik alat yang benar (fitur 03 dan 07). Checklist diisi lewat HP dengan dua pilihan per poin (Terpenuhi / Tidak) dan semua poin wajib dijawab sebelum disimpan (fitur 05).

      Rujukan: P3, RM 1.

2. Hasil pemeriksaan belum terstruktur dan formatnya tidak seragam, sehingga sulit direkap, ditelusuri, dan dibandingkan antarperiode.

      Rekap disusun manual dari lembar kertas dengan format yang bisa berbeda antarpetugas. Bila prosedur uji berubah, semua form harus dicetak ulang, dan tanpa panduan visual petugas bisa menafsirkan poin uji secara berbeda.

      Yang perlu dibahas: siapa yang menyusun rekap dan seberapa sering, format apa yang dibutuhkan admin, butir uji wajib untuk setiap jenis alat, dan seberapa sering prosedur uji berubah.

      Solusi yang ditawarkan: admin mengelola template form per kategori alat beserta gambar panduannya, sehingga format seragam dan perubahan prosedur tidak perlu cetak ulang (fitur 08 dan 09). Untuk X-Ray yang punya dua sudut uji, petugas memilih bagian dan melihat tanda "Selesai" (fitur 04). Pengembangan berikutnya: filter tanggal dan ekspor laporan agar perbandingan antarperiode bisa dibuat otomatis.

      Rujukan: P3, RM 2.

3. Admin sulit memperoleh informasi kondisi, status kelayakan, dan riwayat pemeriksaan setiap alat secara cepat.

      Tidak ada catatan terpusat per alat. Untuk mengetahui kapan alat terakhir diperiksa dan apa hasilnya, petugas harus membuka tumpukan kertas, sehingga kondisi dan kebutuhan perbaikan tiap perangkat tidak terlihat utuh.

      Yang perlu dibahas: data apa yang perlu dilihat per alat (lokasi, status terakhir, riwayat temuan), serta kriteria alat dinyatakan layak atau tidak layak.

      Solusi yang ditawarkan: master data alat dengan ID unik (fitur 06). Status alat diperbarui otomatis dari hasil pemeriksaan (`bagus` atau `perlu_perbaikan`). Riwayat pemeriksaan dapat dicari dan difilter per alat (fitur 12).

      Rujukan: P3, P4, RM 3.

4. Pemeriksaan yang terlewat tidak terpantau, sehingga alat yang tidak layak berpeluang tetap beroperasi dan menghambat pelayanan penumpang.

      Alat yang tidak diperiksa pada hari itu tidak meninggalkan jejak apa pun. Temuan kerusakan hanya tertulis di kertas sehingga tidak langsung diketahui admin. Akibatnya alat yang bermasalah bisa tetap dipakai, dan bila alat gagal saat operasional, pemeriksaan penumpang dan barang bawaan ikut terlambat.

      Yang perlu dibahas: frekuensi wajib pemeriksaan (harian atau per shift), dan tindakan admin saat petugas menemukan kerusakan.

      Solusi yang ditawarkan: sistem membuat tugas pemeriksaan harian berstatus `tertunda` untuk setiap form yang terpasang di alat, tiap pukul 00.00 WITA, sehingga pemeriksaan yang belum dikerjakan terlihat (fitur 11). Satu jawaban "Tidak" langsung mengubah status alat menjadi `perlu_perbaikan` dan tampil di dasbor admin. Pengembangan berikutnya: menandai tugas hari lalu yang tidak dikerjakan sebagai `terlewati` dan notifikasi ke admin.

      Rujukan: P2, P3, RM 4.

5. Admin kesulitan memperoleh laporan cepat mengenai kondisi keseluruhan peralatan, sehingga perencanaan pemeliharaan dan penggantian alat bersifat reaktif.

      Laporan kondisi alat harus disusun manual dari kertas. Admin tidak bisa melihat gambaran keseluruhan dengan cepat, sehingga perbaikan dan penggantian alat baru dilakukan setelah kerusakan terjadi.

      Yang perlu dibahas: laporan apa yang dibutuhkan admin (harian, bulanan) dan indikator yang penting, misalnya persentase alat dalam kondisi bagus, kepatuhan pemeriksaan, dan alat yang sering bermasalah.

      Solusi yang ditawarkan: dasbor admin berisi ringkasan status alat, jumlah form per hari, dan progres pemeriksaan hari ini (fitur 13). Pengembangan berikutnya: tren per alat, persentase kepatuhan, dan ekspor laporan.

      Rujukan: P4, P6, RM 5.

6. Arsip kertas berisiko hilang, rusak, dan sulit ditelusuri, serta tidak menjamin kejelasan siapa yang melakukan pemeriksaan.

      Lembar pemeriksaan menumpuk dan memakan tempat, bisa hilang, basah, atau sobek. Begitu hilang, bukti bahwa alat pernah diperiksa ikut hilang. Nama atau paraf petugas juga bisa kosong, ditulis orang lain, atau tidak terbaca, sehingga admin sulit memastikan siapa yang memeriksa dan kapan.

      Yang perlu dibahas: berapa lama data pemeriksaan harus disimpan, dan apakah perlu bukti tambahan seperti foto alat saat diperiksa.

      Solusi yang ditawarkan: data tersimpan di database tanpa lembar kertas. Setiap petugas memakai akun sendiri sehingga nama dan waktu pemeriksaan tercatat otomatis (fitur 01 dan 02). Riwayat bersifat hanya-baca dan tetap utuh walaupun alat, form, atau akun petugas dihapus atau dinonaktifkan (fitur 12). Pengembangan berikutnya: bukti foto per pemeriksaan dan pembatasan halaman admin hanya untuk akun admin.

      Rujukan: P3, RM 6.
