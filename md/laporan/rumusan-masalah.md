# Rumusan Masalah

Dokumen ini menurunkan rumusan masalah dari `md/laporan/latar-belakang.md` dan diselaraskan dengan `md/laporan/permasalahan.md`. Nomor poin di kedua dokumen sama. Aktor yang terlibat hanya **petugas** dan **admin**. Istilah yang dipakai adalah **pemeriksaan harian**.

Setiap poin berisi:

- **Pernyataan masalah**: judul poin.
- **Pertanyaan penelitian**: bentuk pertanyaan yang bisa dijawab melalui penelitian (observasi, wawancara, perancangan, atau pengujian).
- **Keterkaitan**: hubungan dengan poin lain.
- **Dukungan di latar belakang**: kalimat yang sudah mendukung (P1–P6 = paragraf ke-1 sampai ke-6).
- **⚠ Belum cukup kuat**: bagian latar belakang yang lemah, kosong, atau tidak sesuai dengan pertanyaan.
- **Saran penguatan dan solusi**: apa yang perlu ditambahkan ke latar belakang dan solusi yang ditawarkan sistem.

Alur keterkaitan:

```text
1 Pencatatan manual → 2 Data tidak terstruktur → 3 Info kondisi alat lambat
                                               → 4 Pemeriksaan terlewat, alat tidak layak tetap beroperasi
                                               → 5 Laporan untuk admin lambat
1 Pencatatan manual → 6 Arsip hilang dan sulit ditelusuri
```

Poin 1 adalah akar masalah. Poin 2 dan 3 adalah akibat pada data. Poin 4 dan 5 adalah dampak pada operasional dan perencanaan. Poin 6 adalah dampak pada penyimpanan dan pertanggungjawaban data.

---

1. Pencatatan hasil pemeriksaan harian masih manual menggunakan formulir kertas, sehingga rawan salah catat dan terisi tidak lengkap.

      Pertanyaan penelitian: Bagaimana proses pencatatan hasil pemeriksaan harian peralatan keamanan penerbangan yang berjalan saat ini, kesalahan apa yang sering terjadi, dan bagaimana sistem dapat mencegahnya?

      Keterkaitan: akar dari semua poin lain. Cara pencatatan menentukan bentuk data yang bisa direkap (poin 2), dicari (poin 3), dan disimpan (poin 6).

      Dukungan di latar belakang: P3 "proses pencatatan kondisi peralatan ... dapat menghadapi kendala apabila masih dilakukan secara manual atau menggunakan dokumen yang terpisah".

      ⚠ Belum cukup kuat: kalimat P3 bersifat pengandaian ("apabila"). Latar belakang tidak pernah menyatakan bahwa bandara objek penelitian memang masih memakai formulir kertas. Nama bandara, jenis alat (X-Ray, ETD, HHMD, WTMD), jumlah alat, dan jumlah form per hari tidak disebutkan. Kesalahan pencatatan (salah alat, salah centang, form tidak lengkap) juga tidak disebut. Tidak ada rujukan ke hasil wawancara atau observasi.

      Saran penguatan dan solusi: tambahkan paragraf kondisi nyata di lapangan, misalnya "Berdasarkan wawancara dengan petugas di Bandara ..., pemeriksaan harian terhadap ... unit alat masih dicatat pada formulir kertas". Sertakan jumlah alat, frekuensi pemeriksaan, dan contoh kesalahan pencatatan. Solusi sistem: scan QR berisi ID alat dan checklist digital yang semua poinnya wajib dijawab.

2. Hasil pemeriksaan belum terstruktur dan formatnya tidak seragam, sehingga sulit direkap, ditelusuri, dan dibandingkan antarperiode.

      Pertanyaan penelitian: Bagaimana merancang struktur data hasil pemeriksaan yang seragam untuk setiap jenis alat, dan dapat diubah admin tanpa mengubah program, sehingga hasilnya dapat ditelusuri dan dibandingkan antarperiode?

      Keterkaitan: akibat langsung dari poin 1. Data yang tidak seragam membuat poin 3 dan 5 sulit dipenuhi.

      Dukungan di latar belakang: P3 hanya menyebut "dokumen yang terpisah". P4 menyebut penyimpanan "secara terpusat".

      ⚠ Belum cukup kuat: masalah rekap tidak seragam sama sekali tidak dibahas. Tidak dijelaskan siapa yang membuat rekap, seberapa sering, dan seperti apa formatnya. Kebutuhan perbandingan antarperiode dan perubahan prosedur uji juga tidak muncul.

      Saran penguatan dan solusi: tambahkan contoh proses rekap saat ini, misalnya rekap bulanan disusun ulang dari lembar kertas dengan format berbeda antarpetugas. Solusi sistem: template form per kategori alat beserta gambar panduan yang dikelola admin. Filter tanggal dan ekspor laporan perlu ditambahkan agar perbandingan antarperiode benar-benar terjawab.

3. Petugas sulit memperoleh informasi kondisi, status kelayakan, dan riwayat pemeriksaan setiap alat secara cepat.

      Pertanyaan penelitian: Bagaimana sistem dapat menyajikan status kelayakan dan riwayat pemeriksaan setiap alat secara langsung berdasarkan hasil pemeriksaan yang tersimpan?

      Keterkaitan: bergantung pada data yang terstruktur (poin 2). Menjadi dasar pencegahan alat tidak layak beroperasi (poin 4) dan bahan laporan admin (poin 5).

      Dukungan di latar belakang: P3 "menyulitkan petugas dalam memperoleh informasi secara cepat dan akurat ... serta mengetahui peralatan yang membutuhkan pemeriksaan atau perbaikan", juga "riwayat kerusakan". P4 "memantau kondisi dan status peralatan".

      ⚠ Belum cukup kuat: ini poin yang paling didukung, tetapi kata "cepat" tidak diukur dan istilah "kelayakan" tidak didefinisikan. P4 menjanjikan "laporan kerusakan" dan "riwayat perawatan", sedangkan sistem mencatat riwayat **pemeriksaan harian** dan temuan dari checklist. Bila istilah tidak diselaraskan, penguji bisa menilai sistem tidak menjawab rumusan masalah.

      Saran penguatan dan solusi: tambahkan definisi kelayakan alat dan sumber kriterianya (SOP atau regulasi keamanan penerbangan, perlu dicari dan dikutip). Ubah "laporan kerusakan" dan "riwayat perawatan" di P4 menjadi "temuan kerusakan" dan "riwayat pemeriksaan". Solusi sistem: master data alat, status `bagus` atau `perlu_perbaikan` yang diperbarui otomatis, dan riwayat pemeriksaan per alat dengan pencarian dan filter.

4. Pemeriksaan yang terlewat tidak terpantau, sehingga alat yang tidak layak berpeluang tetap beroperasi dan menghambat pelayanan penumpang.

      Pertanyaan penelitian: Bagaimana sistem dapat menunjukkan pemeriksaan harian yang belum dikerjakan dan memastikan temuan kerusakan langsung mengubah status alat sehingga diketahui admin?

      Keterkaitan: dampak gabungan dari poin 1 dan 3. Poin ini menghubungkan masalah pencatatan dengan keamanan penerbangan dan pelayanan penumpang. Data pemeriksaan yang tertunda juga menjadi indikator di laporan admin (poin 5).

      Dukungan di latar belakang: P2 "Apabila peralatan mengalami kerusakan atau tidak dapat berfungsi dengan baik, proses pemeriksaan berpotensi mengalami keterlambatan". P3 "jadwal pemeliharaan".

      ⚠ Belum cukup kuat: P2 menjelaskan dampak alat rusak, tetapi tidak menjelaskan bagaimana pencatatan manual membuat alat rusak tidak terdeteksi. Rantai sebab "pemeriksaan terlewat atau temuan tidak tersampaikan → alat tetap dipakai" belum ditulis. P3 membahas jadwal **pemeliharaan**, bukan jadwal **pemeriksaan harian**. Frekuensi wajib pemeriksaan dan bukti pemeriksaan pernah terlewat tidak ada.

      Saran penguatan dan solusi: tuliskan rantai sebab-akibat tersebut secara eksplisit, frekuensi pemeriksaan yang berlaku, dan bila ada, contoh kejadian dari wawancara (tanpa menyebut nama). Ganti "jadwal pemeliharaan" di P3 dan P6 menjadi "jadwal pemeriksaan harian". Solusi sistem: tugas harian berstatus `tertunda` dibuat otomatis tiap pukul 00.00 WITA, dan satu jawaban "Tidak" langsung mengubah status alat menjadi `perlu_perbaikan`. Penandaan `terlewati` untuk tugas hari lalu perlu dilengkapi.

5. Admin kesulitan memperoleh laporan cepat mengenai kondisi keseluruhan peralatan, sehingga perencanaan pemeliharaan dan penggantian alat bersifat reaktif.

      Pertanyaan penelitian: Informasi ringkas apa yang dibutuhkan admin untuk memantau kondisi seluruh peralatan, dan bagaimana menyajikannya dalam satu tampilan?

      Keterkaitan: hasil akhir dari poin 2, 3, dan 4. Data yang terstruktur, status per alat, dan status tugas harian diringkas menjadi laporan.

      Dukungan di latar belakang: P4 "membantu petugas dalam melakukan pengawasan dan menentukan tindakan yang diperlukan". P6 "pemantauan kondisi peralatan secara terintegrasi".

      ⚠ Belum cukup kuat: latar belakang hanya menyebut "petugas", tidak membedakan petugas yang memeriksa dan admin yang mengelola data serta memantau hasil. Tidak ada pernyataan bahwa perawatan saat ini bersifat reaktif, dan tidak disebut laporan apa yang biasanya dibutuhkan.

      Saran penguatan dan solusi: tambahkan pembagian peran petugas dan admin, jenis laporan yang dibutuhkan admin (harian, bulanan), dan kendala menyusunnya saat ini. Solusi sistem: dasbor admin berisi ringkasan status alat, jumlah form per hari, dan progres pemeriksaan hari ini. Tren per alat, persentase kepatuhan, dan ekspor laporan masih perlu ditambahkan.

6. Arsip kertas berisiko hilang, rusak, dan sulit ditelusuri, serta tidak menjamin kejelasan siapa yang melakukan pemeriksaan.

      Pertanyaan penelitian: Bagaimana sistem menjaga keutuhan dan ketertelusuran data pemeriksaan, termasuk siapa petugas yang memeriksa dan kapan?

      Keterkaitan: turunan dari poin 1. Data yang utuh dan tertelusuri menjadi dasar kepercayaan pada laporan admin (poin 5).

      Dukungan di latar belakang: P3 "informasi secara cepat dan akurat". P4 "menyimpan ... secara terpusat".

      ⚠ Belum cukup kuat: risiko kehilangan arsip, kebutuhan ruang penyimpanan kertas, kejelasan petugas pemeriksa, dan sifat sensitif data keamanan tidak dibahas. Tidak ada rujukan ke kewajiban penyimpanan data pemeriksaan dari regulasi keamanan penerbangan.

      Saran penguatan dan solusi: tambahkan berapa lama data pemeriksaan harus disimpan dan rujukan regulasi atau SOP yang berlaku (perlu dicari dan dikutip). Bila ada, sertakan perkiraan jumlah lembar kertas per tahun (jumlah alat × jumlah form × hari). Solusi sistem: data tersimpan di database, setiap petugas memakai akun sendiri sehingga nama dan waktu pemeriksaan tercatat otomatis, dan riwayat bersifat hanya-baca serta tetap utuh walaupun alat atau akun petugas dihapus atau dinonaktifkan. Halaman admin perlu dibatasi hanya untuk akun admin agar klaim keamanan data benar-benar terpenuhi.

---

## Kelemahan Umum Latar Belakang

Kelemahan berikut berlaku untuk lebih dari satu poin di atas.

| No | Kelemahan | Poin yang terdampak | Saran |
| --- | --- | --- | --- |
| A | Objek penelitian tidak disebut (nama bandara, jenis dan jumlah alat) | Semua | Tambahkan satu paragraf objek penelitian |
| B | Tidak ada data lapangan. Semua masalah ditulis sebagai kemungkinan ("dapat", "apabila", "berpotensi") | 1, 3, 4 | Ganti dengan temuan wawancara atau observasi |
| C | Tidak ada rujukan pustaka atau regulasi | 3, 4, 6 | Kutip regulasi keamanan penerbangan dan penelitian sejenis |
| D | Istilah berbeda dengan sistem: "jadwal pemeliharaan", "riwayat perawatan", "laporan kerusakan" vs "pemeriksaan harian" | 3, 4 | Ganti istilah di P3, P4, dan P6 menjadi pemeriksaan harian dan temuan kerusakan |
| E | Porsi pariwisata (P1, P5) besar, tetapi tidak ada rumusan masalah yang bisa mengukurnya | Semua | Ringkas P1 dan P5, cukup sebagai konteks pembuka. Jangan jadikan rumusan masalah |
| F | Peran petugas dan admin tidak dibedakan, semua disebut "petugas" | 5, 6 | Tambahkan pembagian peran: petugas memeriksa, admin mengelola data dan memantau hasil |
| G | "Efektif dan efisien" (P6) tidak punya ukuran | Semua | Tentukan ukuran pengujian, misalnya waktu pengisian form, kelengkapan data, atau skor usability |
