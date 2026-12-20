# 13 — Dasbor

> Halaman awal admin yang merangkum kondisi alat, progres pengecekan hari ini, tren harian, dan pengguna aktif.

## Cerita

**Cerita pengguna:** Sebagai **admin atau supervisor**, saya ingin sekali buka halaman langsung tahu seberapa banyak
alat yang bermasalah dan seberapa jauh pengecekan hari ini berjalan, agar saya bisa bertindak sebelum masalah membesar.

**Skenario:** Pukul 10.00, supervisor membuka dasbor. Grafik donat kiri atas memperlihatkan 94 alat *Baik* dan 6 alat
*Perlu Perbaikan*. Kartu "Form Hari Ini" menunjukkan sebagian besar form sudah diisi dengan beberapa *Kurang Bagus*. Grafik
garis memperlihatkan jumlah form yang diisi tiap hari dalam seminggu, dan hari ini terlihat lebih rendah dari
biasanya. Ia menekan tautan **Riwayat ›** untuk melihat siapa yang belum mengisi.

## Mengapa fitur ini diperlukan

- **Gambaran cepat tanpa membuka tabel.** Supervisor tidak perlu memeriksa 100 alat atau ratusan riwayat satu per satu.
- **Membantu prioritas.** Jumlah alat *Perlu Perbaikan* dan temuan *Kurang Bagus* menunjukkan apa yang perlu ditangani dulu.
- **Memantau disiplin pengecekan.** Tren form terisi per hari memperlihatkan hari yang sepi atau menurun.
- **Titik masuk ke fitur lain.** Setiap kartu punya tautan ke Alat, Riwayat, atau Pengguna.

## Isi dasbor

| Kartu | Isi | Perhitungan |
| --- | --- | --- |
| **Perbandingan Status Alat** | Grafik donat *Baik* dan *Perlu Perbaikan*, total alat di tengah | Jumlah `alat` dikelompokkan per `status` |
| **Jumlah Form yang Diisi Setiap Hari** | Grafik garis 7 atau 30 hari, dipilih lewat dropdown `?periode=7\|30` | Jumlah riwayat berstatus `bagus` atau `kurang_bagus` per tanggal `dicek_pada`. Hari tertinggi disorot |
| **Form Hari Ini** | Grafik donat *Tertunda*, *Bagus*, *Kurang Bagus* | `Tertunda` = **semua** baris `tertunda`. `Bagus` dan `Kurang Bagus` = pengecekan yang dilakukan hari ini |
| **Pengguna Aktif** | Maksimal 5 akun aktif, urut nama | Akun dengan `aktif = true` |

Tampilan grafik: label sumbu untuk 7 hari berupa nama hari, untuk 30 hari berupa tanggal. Batas sumbu y kelipatan 10 (minimal 10), dan di atas 50 kelipatan 50. Tooltip muncul saat kursor atau tombol panah memilih titik.

## Kode terkait

| File | Peran |
| --- | --- |
| `app/Http/Controllers/Admin/DasborController.php` | Menghitung seluruh data kartu |
| `resources/views/admin/dasbor.blade.php` | Susunan kartu |
| `resources/views/components/donut-chart.blade.php`, `line-chart.blade.php`, `chart-legend.blade.php` | Komponen grafik |
| `resources/js/app.js` | Interaksi hover, tooltip, dan sorotan grafik |
| `tests/Feature/DasborControllerTest.php` | 7 test |

## Catatan dan celah

- **"Tertunda" bersifat kumulatif.** Karena baris `tertunda` hari lalu tidak pernah ditutup (fitur 11), angkanya bertambah setiap hari dan bukan lagi mencerminkan "belum diisi hari ini". Kode sendiri mengakui bahwa baris tertunda tidak bertanggal.
- **"Hari ini" mengikuti hari UTC.** Hari baru dimulai pukul 08.00 WITA, sedangkan job harian berjalan pukul 00.00 WITA.
- **"Pengguna Aktif" berarti akun aktif,** bukan yang sedang masuk. Daftar dibatasi 5 orang.
- **Tidak ada persentase kepatuhan,** misalnya "berapa persen form hari ini sudah diisi", dan tidak ada daftar alat yang belum diperiksa.
- Grafik per hari menghitung tanggal di PHP setelah mengambil semua `dicek_pada` dalam rentang. Ini cukup untuk skala sekarang (sekitar 130 form per hari), tetapi bisa diganti agregasi database jika data membesar.
- Dasbor admin belum dilindungi middleware (lihat fitur 01).
