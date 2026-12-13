# BAB III METODOLOGI PENGEMBANGAN PERANGKAT LUNAK

Bab ini menjelaskan metodologi pengembangan perangkat lunak (SDLC) yang dipilih beserta penerapannya pada proyek Sistem Informasi Monitoring Peralatan Keamanan Penerbangan.

## 3.1 Pemilihan Metodologi/SDLC

Software Development Life Cycle (SDLC) adalah kerangka tahapan yang mengatur bagaimana perangkat lunak direncanakan, dirancang, dibangun, diuji, dan dirawat. Pemilihan metodologi menentukan urutan kerja dan cara tim menanggapi perubahan kebutuhan.

Metodologi yang digunakan dalam pengembangan sistem ini adalah metode Prototype (evolutionary prototyping). Pada metode ini prototype dibuat lebih awal, dievaluasi bersama pengguna, diperbaiki, dan dikembangkan hingga menjadi sistem jadi. Tahapannya adalah Identifikasi Kebutuhan, Perancangan Prototype, Evaluasi Pengguna, Perbaikan, Implementasi, dan Pengujian, dengan siklus kembali ke evaluasi bila terdapat revisi.

[Gambar 3.1 Tahapan Metode Prototype — sisipkan gambar]

```text
Identifikasi Kebutuhan → Perancangan Prototype (Figma) → Evaluasi Pengguna → Perbaikan
→ Implementasi (Laravel) → Pengujian → (kembali ke evaluasi bila ada revisi)
```

Metode ini dipilih karena karakteristik proyek berikut.

1. Kebutuhan belum pasti. Kebutuhan diperoleh dari diskusi dengan petugas bandara dan belum terdokumentasi secara resmi. Rincian seperti isi checklist tiap jenis alat dan pembagian pemeriksaan X-Ray menjadi dua bagian baru jelas setelah petugas melihat tampilan, sehingga prototype memungkinkan kebutuhan diperjelas melalui umpan balik.
2. Antarmuka menentukan keberhasilan. Petugas mengisi form melalui HP di lapangan, sehingga kemudahan pemindaian dan pengisian hanya dapat dinilai dengan mencoba tampilan. Rancangan di Figma menjadi prototype awal.
3. Pengembangan bertahap dan direvisi berulang. Riwayat commit menunjukkan siklus bangun, evaluasi, dan perbaikan, misalnya fitur sesi pengguna dihapus karena dinilai tidak perlu, status X-Ray diubah menjadi gabungan dua bagian, dan pengarsipan PDF ke Google Drive ditambahkan belakangan.
4. Prototype berevolusi menjadi sistem jadi. Prototype tidak dibuang melainkan dikembangkan menjadi aplikasi Laravel yang terus disempurnakan, sehingga evolutionary prototyping sesuai dengan proyek ini.

Dengan kebutuhan yang masih berkembang, tim kecil yang dibagi per peran aplikasi (cabang pengembangan admin dan petugas), waktu pengerjaan satu semester, serta pengguna yang dapat dimintai masukan, metode Prototype lebih sesuai dibandingkan model Waterfall yang menuntut kebutuhan lengkap sejak awal.

## 3.2 Penerapan SDLC pada Proyek

Penerapan metode Prototype pada proyek ditunjukkan pada Tabel 3.1 beserta keterkaitan setiap tahap dengan bab pada laporan.

**Tabel 3.1 Penerapan Metode Prototype pada Proyek**

| Tahapan | Aktivitas Proyek | Output | Terkait Bab |
| --- | --- | --- | --- |
| Identifikasi Kebutuhan | Diskusi dengan petugas bandara tentang alur form kertas; identifikasi masalah, aktor, jenis alat (X-Ray, ETD, HHMD, WTMD), dan poin uji | Daftar masalah, aktor, kebutuhan fungsional dan nonfungsional | BAB I, BAB II |
| Perancangan Prototype | Membuat design system dan rancangan halaman admin dan petugas di Figma; merancang flowmap, use case, activity, sequence, class diagram (satu rantai per KF), dan ERD | Prototype Figma, diagram, rancangan basis data | BAB IV, BAB V |
| Evaluasi Pengguna | Menunjukkan prototype kepada petugas/admin dan meninjau alur scan sampai pengisian form | Catatan masukan (mis. X-Ray perlu dua bagian, catatan bebas, riwayat petugas) | BAB V |
| Perbaikan | Merevisi rancangan berdasarkan masukan | Prototype revisi | BAB V |
| Implementasi | Membangun sistem dengan Laravel 13, Blade, dan Tailwind CSS 4; modul admin dan petugas dikerjakan paralel di cabang terpisah; integrasi DomPDF dan Google Drive | Aplikasi web yang dapat dijalankan | BAB V, BAB VII |
| Pengujian | Feature test PHPUnit untuk modul admin dan job harian; uji fungsional (black box) alur petugas | Hasil pengujian | BAB VI |

Pada tahap identifikasi kebutuhan, kelompok berdiskusi dengan petugas bandara mengenai proses pemeriksaan harian yang masih menggunakan formulir kertas. Hasilnya berupa enam permasalahan utama, dua peran pengguna (admin dan petugas), serta dua aktor sistem (Penjadwal Sistem dan Google Drive), yang menjadi dasar penyusunan 12 kebutuhan fungsional dan 16 kebutuhan nonfungsional pada BAB II.

Pada tahap perancangan prototype, kelompok menyusun design system dan rancangan halaman admin dan petugas di Figma, kemudian memodelkan proses dan sistem pada BAB IV serta merancang basis data dan arsitektur pada BAB V.

Tahap evaluasi pengguna dan perbaikan dilakukan dengan menunjukkan prototype kepada petugas dan admin, lalu merevisi rancangan sesuai masukan, misalnya pemeriksaan X-Ray dibagi menjadi dua bagian, catatan bebas pada checklist, dan riwayat pemeriksaan pada halaman petugas. [isi: nama atau peran pemberi masukan dan waktu evaluasi]

Tahap implementasi membangun sistem dengan Laravel 13, Blade, dan Tailwind CSS 4, dengan modul admin dan petugas dikerjakan paralel pada cabang terpisah serta integrasi DomPDF dan Google Drive. Tahap pengujian menggunakan feature test PHPUnit (99 test lulus) dan uji fungsional alur petugas, dengan hasil pada BAB VI. Bukti penerapan berupa tangkapan layar frame Figma dan riwayat commit dilampirkan pada Lampiran.
