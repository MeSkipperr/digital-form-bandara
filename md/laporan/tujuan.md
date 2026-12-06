# Tujuan Penelitian dan Rancangan Solusi

Dokumen ini menurunkan tujuan penelitian dari `md/laporan/latar-belakang.md`, `md/laporan/permasalahan.md`, dan `md/laporan/rumusan-masalah.md`. Nomor poin di keempat dokumen sama, sehingga setiap tujuan menjawab satu permasalahan dan satu rumusan masalah. Aktor yang terlibat hanya **petugas** (melakukan pemeriksaan harian) dan **admin** (mengelola data dan memantau hasil).

Setiap poin berisi:

- **Tujuan**: kalimat tujuan yang dapat dipakai di laporan.
- **Rancangan solusi**: gagasan solusi yang menjawab permasalahan.
- **Implementasi di sistem**: bagaimana solusi diwujudkan pada aplikasi Digital Form Bandara, dengan rujukan nomor fitur di `md/fitur/`.
- **Indikator ketercapaian**: ukuran yang dapat diuji untuk menyatakan tujuan tercapai.
- **Pengembangan berikutnya**: bagian yang belum ada di sistem dan perlu ditambahkan agar tujuan terpenuhi sepenuhnya.

---

## Tujuan Umum

Membangun Sistem Informasi Monitoring Peralatan Keamanan Penerbangan di Bandara berbasis website yang membantu pencatatan, penelusuran, dan pemantauan hasil pemeriksaan harian peralatan keamanan (X-Ray, ETD, HHMD, WTMD) secara terpusat, sehingga kesiapan fasilitas keamanan bandara dan kelancaran pelayanan kepada penumpang dan wisatawan dapat terdukung.

Alur baru secara singkat:

```text
Admin mendaftarkan alat + mencetak QR → admin menyusun template form per kategori → admin memasang form ke alat
→ tiap 00.00 WITA sistem membuat tugas harian berstatus tertunda
→ petugas memindai QR → mengisi checklist di HP → hasil tersimpan + status alat diperbarui
→ admin memantau lewat dasbor dan riwayat pemeriksaan
```

Keterkaitan permasalahan, tujuan, dan fitur:

```text
1 Pencatatan manual        → T1 Pencatatan digital tervalidasi      → fitur 03, 05, 07
2 Data tidak seragam       → T2 Format data seragam per kategori    → fitur 04, 08, 09, 10
3 Info kondisi alat lambat → T3 Status dan riwayat alat langsung    → fitur 05, 06, 12
4 Pemeriksaan terlewat     → T4 Tugas harian otomatis + status alat → fitur 05, 11, 13
5 Laporan admin lambat     → T5 Dasbor ringkasan kondisi alat       → fitur 13
6 Arsip hilang             → T6 Data utuh dan tertelusuri           → fitur 01, 02, 12
```

---

## Tujuan Khusus

1. Merancang pencatatan hasil pemeriksaan harian secara digital melalui perangkat seluler yang mencegah salah identitas alat dan pengisian tidak lengkap.

      Menjawab: Permasalahan 1, RM 1, latar belakang P3.

      Rancangan solusi: formulir kertas diganti checklist digital. Identitas alat tidak lagi ditulis tangan, tetapi dibaca dari kode QR yang ditempel di alat. Sistem menolak penyimpanan bila ada poin uji yang belum dijawab.

      Implementasi di sistem:

      - Setiap alat memiliki kode QR berisi ID alat yang dapat diunduh dan dicetak admin (fitur 07).
      - Petugas memindai QR dengan kamera HP, lalu sistem langsung membuka form milik alat tersebut (fitur 03).
      - Setiap poin uji memiliki dua pilihan, **Terpenuhi** atau **Tidak**, dan semua poin wajib dijawab sebelum disimpan (fitur 05).

      Indikator ketercapaian: form yang terbuka selalu sesuai alat yang dipindai, tidak ada data pemeriksaan tersimpan dengan poin uji kosong, dan waktu pengisian satu form lebih singkat dibanding formulir kertas (diukur saat pengujian).

2. Merancang struktur data hasil pemeriksaan yang seragam untuk setiap jenis alat dan dapat diubah admin tanpa mencetak ulang formulir.

      Menjawab: Permasalahan 2, RM 2, latar belakang P3.

      Rancangan solusi: isi checklist disimpan sebagai template per kategori alat. Perubahan prosedur uji cukup dilakukan dengan mengubah template, dan seluruh hasil pemeriksaan memakai struktur data yang sama sehingga dapat direkap dan dibandingkan.

      Implementasi di sistem:

      - Admin mengelola kategori alat (X-Ray, ETD, HHMD, WTMD) (fitur 08).
      - Admin menyusun template form beserta gambar panduan dan daftar poin uji (tugas) di dalamnya (fitur 09).
      - Admin memasang template form ke setiap alat sesuai jenisnya (fitur 10).
      - Untuk X-Ray yang memiliki dua sudut uji, petugas memilih bagian (atas-bawah atau samping) dan melihat tanda "Selesai" per bagian (fitur 04).

      Indikator ketercapaian: setiap alat dalam satu kategori diperiksa dengan poin uji yang sama, perubahan poin uji oleh admin langsung berlaku pada pemeriksaan berikutnya tanpa mengubah program.

      Pengembangan berikutnya: filter rentang tanggal dan ekspor laporan agar perbandingan antarperiode dapat dibuat otomatis.

3. Menyediakan informasi kondisi, status kelayakan, dan riwayat pemeriksaan setiap alat secara langsung berdasarkan hasil pemeriksaan yang tersimpan.

      Menjawab: Permasalahan 3, RM 3, latar belakang P4.

      Rancangan solusi: setiap alat dicatat dalam master data dengan ID unik. Status kelayakan alat tidak diisi manual, tetapi dihitung otomatis dari hasil pemeriksaan terakhir. Seluruh hasil pemeriksaan dapat dicari per alat.

      Implementasi di sistem:

      - Master data alat dengan ID unik, lokasi, kategori, pencarian, dan filter (fitur 06).
      - Status alat diperbarui otomatis menjadi `bagus` atau `perlu_perbaikan` setelah petugas menyimpan checklist (fitur 05).
      - Riwayat pemeriksaan dapat dicari dan difilter per alat, lengkap dengan detail jawaban dan temuan (fitur 12).

      Indikator ketercapaian: status alat berubah sesaat setelah pemeriksaan disimpan, dan riwayat pemeriksaan satu alat dapat ditampilkan tanpa membuka arsip kertas.

4. Menyediakan mekanisme yang menunjukkan pemeriksaan harian yang belum dikerjakan dan menyampaikan temuan kerusakan kepada admin secara langsung.

      Menjawab: Permasalahan 4, RM 4, latar belakang P2 dan P4.

      Rancangan solusi: sistem menyiapkan daftar pemeriksaan wajib setiap hari, sehingga pemeriksaan yang belum dikerjakan meninggalkan jejak. Temuan kerusakan langsung mengubah status alat dan tampil di dasbor admin tanpa menunggu rekap.

      Implementasi di sistem:

      - Setiap pukul 00.00 WITA sistem membuat satu tugas pemeriksaan berstatus `tertunda` untuk setiap form yang terpasang di alat (fitur 11).
      - Tugas berubah menjadi selesai saat petugas menyimpan checklist (fitur 05).
      - Satu jawaban **Tidak** langsung mengubah status alat menjadi `perlu_perbaikan` (fitur 05) dan tampil di dasbor admin bersama progres pemeriksaan hari ini (fitur 13).

      Indikator ketercapaian: jumlah pemeriksaan tertunda hari ini dapat dilihat admin kapan saja, dan alat dengan temuan kerusakan muncul di dasbor tanpa input tambahan.

      Pengembangan berikutnya: menandai tugas hari sebelumnya yang tidak dikerjakan sebagai `terlewati` dan mengirim notifikasi ke admin.

5. Menyajikan laporan ringkas kondisi keseluruhan peralatan kepada admin dalam satu tampilan untuk mendukung perencanaan pemeliharaan yang tidak reaktif.

      Menjawab: Permasalahan 5, RM 5, latar belakang P5.

      Rancangan solusi: data yang sudah terstruktur (T2), status per alat (T3), dan status tugas harian (T4) diringkas otomatis menjadi dasbor, sehingga admin tidak perlu menyusun laporan dari kertas.

      Implementasi di sistem:

      - Dasbor admin berisi ringkasan jumlah alat per status (`bagus` dan `perlu_perbaikan`), jumlah form per hari, progres pemeriksaan hari ini, tren harian, dan pengguna aktif (fitur 13).

      Indikator ketercapaian: admin dapat mengetahui jumlah alat yang perlu perbaikan dan progres pemeriksaan hari ini dari satu halaman tanpa rekap manual.

      Pengembangan berikutnya: tren temuan per alat, persentase kepatuhan pemeriksaan, daftar alat yang sering bermasalah, dan ekspor laporan harian atau bulanan.

6. Menjaga keutuhan dan ketertelusuran data pemeriksaan, termasuk kejelasan petugas yang memeriksa dan waktu pemeriksaan.

      Menjawab: Permasalahan 6, RM 6, latar belakang P5.

      Rancangan solusi: arsip kertas diganti penyimpanan di database. Identitas pemeriksa diambil dari akun yang sedang masuk, bukan dari nama atau paraf yang ditulis tangan. Riwayat tidak dapat diubah dan tidak ikut hilang ketika data master dihapus.

      Implementasi di sistem:

      - Setiap pengguna masuk dengan akun sendiri (username dan kata sandi) dan diarahkan sesuai perannya (fitur 01).
      - Admin mengelola akun petugas dan admin. Akun tidak dihapus, hanya dinonaktifkan (fitur 02).
      - Nama petugas dan waktu pemeriksaan tercatat otomatis saat checklist disimpan (fitur 05).
      - Riwayat pemeriksaan bersifat hanya-baca dan tetap utuh walaupun alat, form, atau akun petugas dihapus atau dinonaktifkan (fitur 12).

      Indikator ketercapaian: setiap data pemeriksaan memiliki nama petugas dan waktu yang terisi, dan riwayat tetap dapat ditampilkan setelah alat atau akun terkait dihapus atau dinonaktifkan.

      Pengembangan berikutnya: bukti foto per pemeriksaan dan pembatasan halaman admin hanya untuk akun berperan admin.

---

## Ringkasan Tujuan, Solusi, dan Fitur

| No | Permasalahan | Tujuan | Solusi utama di sistem | Fitur | Pengembangan berikutnya |
| --- | --- | --- | --- | --- | --- |
| 1 | Pencatatan manual rawan salah dan tidak lengkap | Pencatatan digital tervalidasi | Scan QR alat, checklist wajib diisi semua | 03, 05, 07 | — |
| 2 | Data tidak terstruktur dan tidak seragam | Format data seragam per kategori | Template form per kategori + gambar panduan, pilih bagian X-Ray | 04, 08, 09, 10 | Filter tanggal, ekspor laporan |
| 3 | Info kondisi dan riwayat alat lambat | Status dan riwayat alat tersedia langsung | Master alat, status otomatis `bagus` / `perlu_perbaikan`, riwayat per alat | 05, 06, 12 | — |
| 4 | Pemeriksaan terlewat tidak terpantau | Pemeriksaan tertunda dan temuan kerusakan terlihat | Tugas harian `tertunda` tiap 00.00 WITA, jawaban "Tidak" mengubah status alat | 05, 11, 13 | Status `terlewati`, notifikasi admin |
| 5 | Laporan untuk admin lambat | Laporan ringkas dalam satu tampilan | Dasbor ringkasan status alat dan progres harian | 13 | Tren per alat, kepatuhan, ekspor |
| 6 | Arsip hilang dan pemeriksa tidak jelas | Data utuh dan tertelusuri | Akun per petugas, pencatatan otomatis, riwayat hanya-baca | 01, 02, 05, 12 | Bukti foto, pembatasan akses admin |

## Manfaat

- **Bagi petugas**: pemeriksaan lebih cepat dan tidak perlu menulis tangan, form yang dibuka pasti milik alat yang benar, serta daftar pemeriksaan yang harus dikerjakan hari ini jelas.
- **Bagi admin**: kondisi seluruh alat, temuan kerusakan, dan progres pemeriksaan dapat dipantau langsung dari dasbor, serta perubahan prosedur uji cukup dilakukan lewat template.
- **Bagi bandara dan wisatawan**: alat yang tidak layak lebih cepat diketahui sehingga risiko gangguan pemeriksaan penumpang berkurang dan pelayanan tetap lancar.

## Catatan

- Indikator ketercapaian di atas perlu diselaraskan dengan metode pengujian yang dipilih (misalnya black box untuk fungsi, dan usability atau perbandingan waktu pengisian untuk efisiensi).
- Kriteria "layak" dan "tidak layak" saat ini mengikuti aturan sistem: satu jawaban **Tidak** berarti `perlu_perbaikan`. Kriteria ini sebaiknya dikonfirmasi dengan SOP atau regulasi keamanan penerbangan yang berlaku.
- Poin "Pengembangan berikutnya" dapat dimasukkan ke batasan masalah atau saran, bila tidak dikerjakan dalam penelitian ini.
